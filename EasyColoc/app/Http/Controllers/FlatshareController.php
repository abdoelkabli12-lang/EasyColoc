<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Expense;
use App\Models\Flatshare;
use App\Models\Membership;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FlatshareController extends Controller
{


    public function show(Request $request, Flatshare $flatshare)
    {
        $userId = (int) auth()->id();
        if (! $this->userCanAccessFlatshare($flatshare, $userId)) {
            abort(403, 'unauthorized');
        }

        $this->loadFlatshareData($flatshare);

        if ($flatshare->categories->isEmpty()) {
            Category::create([
                'name' => 'General',
                'flatshare_id' => $flatshare->id,
            ]);
            $flatshare->load('categories');
        }

        $displayMembers = $this->buildDisplayMembers($flatshare);
        $billedMemberIds = $displayMembers
            ->where('id', '!=', $flatshare->owner_id)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();
        $debtMatrix = $this->calculateDebtMatrix($flatshare, $displayMembers, $billedMemberIds);
        $myDebtData = $this->buildUserDebtViewData($debtMatrix, $displayMembers, $userId);
        $totalOutstandingDebt = 0.0;
        foreach ($debtMatrix as $row) {
            foreach ($row as $amount) {
                $totalOutstandingDebt += (float) $amount;
            }
        }
        $outstandingPerMember = count($billedMemberIds) > 0
            ? round($totalOutstandingDebt / count($billedMemberIds), 2)
            : 0.0;

        $splitPerMember = $flatshare->splitAmountPerMember();
        $totalExpenses = $flatshare->totalExpensesAmount();
        $count = $flatshare->activeMembers()->count();

        $selectedMonth = $request->query('month', 'all');

        $flatshare->load([
            'owner',
            'members' => function ($query) {
                $query->whereNull('memberships.left_at');
            },

            'expenses' => function ($query) use ($selectedMonth) {
                $query->with(['payer', 'category'])->latest();


                if ($selectedMonth !== 'all' && preg_match('/^\d{4}-\d{2}$/', $selectedMonth)) {
                    [$year, $month] = explode('-', $selectedMonth);
                    $query->whereYear('date', (int) $year)->whereMonth('date', (int) $month);
                }
            },

            'categories',
            'payments' => function ($query) {
                $query->where('status', 'paid');
            },
        ]);

        return view('flatshare.show', [
            'flatshare' => $flatshare,
            'displayMembers' => $displayMembers,
            'splitPerMember' => $splitPerMember,
            'totalExpenses' => $totalExpenses,
            'count' => $count,
            'myDebts' => $myDebtData['myDebts'],
            'myCredits' => $myDebtData['myCredits'],
            'myTotalDebt' => $myDebtData['myTotalDebt'],
            'myTotalCredit' => $myDebtData['myTotalCredit'],
            'totalOutstandingDebt' => round($totalOutstandingDebt, 2),
            'outstandingPerMember' => $outstandingPerMember,
            'selectedMonth' => $selectedMonth,
        ]);
    }

    public function store(Request $request)
    {
        $user = Auth::user();


        if ($user->hasActiveOwnedFlatshare()) {
            return back()->with('error', 'Cancel your current active flatshare before creating a new one.');
        }

        //validation
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        //creating the flatshare
        $flatshare = Flatshare::create([
            'name' => $validated['name'],
            'owner_id' => $user->id
        ]);

        Membership::create([
            'user_id' => $user->id,
            'flatshare_id' => $flatshare->id,
            'role' => 'owner',
            'joined_at' => now()
        ]);

        Category::create([
            'name' => 'General',
            'flatshare_id' => $flatshare->id,
        ]);

        return redirect()->route('flatshare.show', $flatshare)->with('success', 'flatshare created successfully');
    }

    public function storeExpense(Request $request, Flatshare $flatshare)
    {
        $userId = (int) auth()->id();
        if (! $this->userCanAccessFlatshare($flatshare, $userId)) {
            abort(403, 'unauthorized');
        }
        if ($flatshare->status !== 'active') {
            return back()->with('error', 'You cannot add expenses to a cancelled flatshare.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'paid_by' => 'required|integer|exists:users,id',
            'category_id' => 'nullable|integer|exists:categories,id|required_without:new_category',
            'new_category' => 'nullable|string|max:100|required_without:category_id',
        ]);

        $isPayerAllowed = $flatshare->members()
            ->where('users.id', $validated['paid_by'])
            ->whereNull('memberships.left_at')
            ->exists() || (int) $flatshare->owner_id === (int) $validated['paid_by'];

        if (! $isPayerAllowed) {
            return back()->withErrors(['paid_by' => 'Selected payer is not in this flatshare.'])->withInput();
        }

        $categoryId = null;
        if (! empty($validated['new_category'])) {
            $newCategoryName = trim($validated['new_category']);
            $existingCategory = $flatshare->categories()
                ->whereRaw('LOWER(name) = ?', [mb_strtolower($newCategoryName)])
                ->first();

            if ($existingCategory) {
                $categoryId = (int) $existingCategory->id;
            } else {
                $category = Category::create([
                    'name' => $newCategoryName,
                    'flatshare_id' => $flatshare->id,
                ]);
                $categoryId = (int) $category->id;
            }
        } else {
            $isCategoryAllowed = $flatshare->categories()->where('id', $validated['category_id'])->exists();
            if (! $isCategoryAllowed) {
                return back()->withErrors(['category_id' => 'Selected category is invalid for this flatshare.'])->withInput();
            }
            $categoryId = (int) $validated['category_id'];
        }

        Expense::create([
            'title' => $validated['title'],
            'amount' => $validated['amount'],
            'date' => $validated['date'],
            'category_id' => $categoryId,
            'flatshare_id' => $flatshare->id,
            'paid_by' => $validated['paid_by'],
        ]);

        return redirect()->route('flatshare.show', $flatshare)->with('success', 'Expense added successfully.');
    }


    public function destroyExpense(Request $request, Flatshare $flatshare, Expense $expense) 
    {
        $userId = (int) auth()->id();

        if(! $this->userCanAccessFlatshare($flatshare, $userId)) {
            abort(403, 'unauthorized');
        }

        if ($flatshare->status !== 'active') {
            return back()->with('error', 'You cannot delet expenses from a cancelled flatshare');
        }

        if ((int) $expense->flatshare_id !== (int) $flatshare->id) {
            abort(403);
        }

        $isOwner = (int) $flatshare->owner_id === $userId;
        $isPayer = (int) $expense->paid_by === $userId;

        if (! $isOwner && ! $isPayer) {
            abort(403, 'unauthorized');
        }

        $expense->delete();

        return redirect()->route('flatshare.show', $flatshare)
        ->with('success', 'Expense deleted successfully.');
    }

    public function storePayment(Request $request, Flatshare $flatshare)
    {
        $userId = (int) auth()->id();
        if (! $this->userCanAccessFlatshare($flatshare, $userId)) {
            abort(403, 'unauthorized');
        }
        if ($flatshare->status !== 'active') {
            return back()->with('error', 'You cannot record payments in a cancelled flatshare.');
        }

        $validated = $request->validate([
            'receiver_id' => 'required|integer|exists:users,id',
            'amount' => 'required|numeric|min:0.01',
            'notes' => 'nullable|string|max:255',
        ]);

        $this->loadFlatshareData($flatshare);
        $displayMembers = $this->buildDisplayMembers($flatshare);
        $isReceiverInFlatshare = $displayMembers->contains('id', (int) $validated['receiver_id']);
        if (! $isReceiverInFlatshare) {
            return back()->withErrors(['receiver_id' => 'Selected user is not in this flatshare.'])->withInput();
        }

        if ((int) $validated['receiver_id'] === $userId) {
            return back()->withErrors(['receiver_id' => 'You cannot pay yourself.'])->withInput();
        }

        $billedMemberIds = $displayMembers
            ->where('id', '!=', $flatshare->owner_id)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();
        $debtMatrix = $this->calculateDebtMatrix($flatshare, $displayMembers, $billedMemberIds);
        $amountOwedToReceiver = (float) ($debtMatrix[$userId][(int) $validated['receiver_id']] ?? 0);

        if ($amountOwedToReceiver <= 0) {
            return back()->withErrors(['receiver_id' => 'You do not owe money to this user.'])->withInput();
        }

        if ((float) $validated['amount'] > round($amountOwedToReceiver, 2)) {
            return back()->withErrors([
                'amount' => 'Amount is higher than your debt to this user ($' . number_format($amountOwedToReceiver, 2) . ').',
            ])->withInput();
        }

        Payment::create([
            'payer_id' => $userId,
            'receiver_id' => (int) $validated['receiver_id'],
            'amount' => $validated['amount'],
            'flatshare_id' => $flatshare->id,
            'status' => 'paid',
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('flatshare.show', $flatshare)->with('success', 'Payment recorded successfully.');
    }

    public function cancel(Request $request, Flatshare $flatshare)
    {
        $userId = (int) auth()->id();
        if ((int) $flatshare->owner_id !== $userId) {
            abort(403, 'unauthorized');
        }

        if ($flatshare->status === 'cancelled') {
            return back()->with('success', 'Flatshare is already cancelled.');
        }

        $debtContext = $this->buildDebtContext($flatshare);
        $ownerDebtTotal = $this->getUserTotalDebt($debtContext['debtMatrix'], $userId);
        $this->applyReputationByDebt($userId, $ownerDebtTotal);

        $flatshare->status = 'cancelled';
        $flatshare->save();

        return redirect()->route('dashboard')->with('success', 'Flatshare cancelled. It is now listed as canceled in your colocations.');
    }

    private function userCanAccessFlatshare(Flatshare $flatshare, int $userId): bool
    {
        $isOwner = (int) $flatshare->owner_id === $userId;
        $isActiveMember = $flatshare->members()
            ->where('users.id', $userId)
            ->whereNull('memberships.left_at')
            ->exists();

        return $isOwner || $isActiveMember;
    }

    private function loadFlatshareData(Flatshare $flatshare): void
    {
        $flatshare->load([
            'owner',
            'members' => function ($query) {
                $query->whereNull('memberships.left_at');
            },
            'expenses' => function ($query) {
                $query->with(['payer', 'category'])->latest();
            },
            'categories',
            'payments' => function ($query) {
                $query->where('status', 'paid');
            },
        ]);
    }

    private function buildDisplayMembers(Flatshare $flatshare)
    {
        $displayMembers = collect($flatshare->members->all());
        if ($flatshare->owner && ! $displayMembers->contains('id', $flatshare->owner->id)) {
            $displayMembers->prepend($flatshare->owner);
        }

        return $displayMembers->unique('id')->values();
    }

    private function calculateDebtMatrix(Flatshare $flatshare, $displayMembers, array $billedMemberIds): array
    {
        $memberIds = $displayMembers->pluck('id')->map(fn ($id) => (int) $id)->all();
        $debt = [];

        foreach ($memberIds as $fromId) {
            foreach ($memberIds as $toId) {
                if ($fromId !== $toId) {
                    $debt[$fromId][$toId] = 0.0;
                }
            }
        }

        $billedCount = count($billedMemberIds);
        if ($billedCount > 0) {
            foreach ($flatshare->expenses as $expense) {
                $receiverId = (int) $expense->paid_by;
                $share = round((float) $expense->amount / $billedCount, 2);

                foreach ($billedMemberIds as $debtorId) {
                    if ($debtorId === $receiverId) {
                        continue;
                    }

                    if (! isset($debt[$debtorId][$receiverId])) {
                        continue;
                    }

                    $debt[$debtorId][$receiverId] += $share;
                }
            }
        }

        foreach ($flatshare->payments as $payment) {
            $payerId = (int) $payment->payer_id;
            $receiverId = (int) $payment->receiver_id;
            if (! isset($debt[$payerId][$receiverId])) {
                continue;
            }
            $debt[$payerId][$receiverId] -= (float) $payment->amount;
        }

        $totalMembers = count($memberIds);
        for ($i = 0; $i < $totalMembers; $i++) {
            for ($j = $i + 1; $j < $totalMembers; $j++) {
                $a = $memberIds[$i];
                $b = $memberIds[$j];
                $aToB = (float) ($debt[$a][$b] ?? 0);
                $bToA = (float) ($debt[$b][$a] ?? 0);
                $net = $aToB - $bToA;

                if (abs($net) < 0.01) {
                    $debt[$a][$b] = 0.0;
                    $debt[$b][$a] = 0.0;
                } elseif ($net > 0) {
                    $debt[$a][$b] = round($net, 2);
                    $debt[$b][$a] = 0.0;
                } else {
                    $debt[$a][$b] = 0.0;
                    $debt[$b][$a] = round(abs($net), 2);
                }
            }
        }

        return $debt;
    }

    private function buildUserDebtViewData(array $debtMatrix, $displayMembers, int $userId): array
    {
        $membersById = $displayMembers->keyBy('id');
        $myDebts = [];
        $myCredits = [];
        $myTotalDebt = 0.0;
        $myTotalCredit = 0.0;

        foreach ($membersById as $otherId => $member) {
            $otherId = (int) $otherId;
            if ($otherId === $userId) {
                continue;
            }
            if (! $member) {
                continue;
            }

            $amountIOwe = (float) ($debtMatrix[$userId][$otherId] ?? 0);
            if ($amountIOwe > 0) {
                $amountIOwe = round($amountIOwe, 2);
                $myDebts[] = ['user' => $member, 'amount' => $amountIOwe];
                $myTotalDebt += $amountIOwe;
            }

            $amountOwedToMe = (float) ($debtMatrix[$otherId][$userId] ?? 0);
            if ($amountOwedToMe > 0) {
                $amountOwedToMe = round($amountOwedToMe, 2);
                $myCredits[] = ['user' => $member, 'amount' => $amountOwedToMe];
                $myTotalCredit += $amountOwedToMe;
            }
        }

        return [
            'myDebts' => $myDebts,
            'myCredits' => $myCredits,
            'myTotalDebt' => round($myTotalDebt, 2),
            'myTotalCredit' => round($myTotalCredit, 2),
        ];
    }

    public function leave(Request $request, Flatshare $flatshare)
    {
        $userId = (int) auth()->id();
        if (! $this->userCanAccessFlatshare($flatshare, $userId)) {
            abort(403, 'unauthorized');
        }

        if ($flatshare->status !== 'active') {
            return back()->with('error', 'You cannot leave a cancelled flatshare.');
        }

        if ((int) $flatshare->owner_id === $userId) {
            return back()->with('error', 'Owner cannot leave. Cancel the colocation instead.');
        }

        $membership = Membership::query()
            ->where('flatshare_id', $flatshare->id)
            ->where('user_id', $userId)
            ->whereNull('left_at')
            ->first();

        if (! $membership) {
            return back()->with('error', 'You are not an active member of this flatshare.');
        }

        $debtContext = $this->buildDebtContext($flatshare);
        $leaverDebtTotal = $this->getUserTotalDebt($debtContext['debtMatrix'], $userId);
        $delta = $this->applyReputationByDebt($userId, $leaverDebtTotal);

        $membership->left_at = now();
        $membership->save();

        $reputationMessage = $delta > 0
            ? 'Reputation +1 (you left with no debt).'
            : 'Reputation -1 (you left before paying your debt).';

        return redirect()->route('dashboard')->with('success', 'You left the colocation. ' . $reputationMessage);
    }

    public function removeMember(Request $request, Flatshare $flatshare, User $user)
    {
        $ownerId = (int) auth()->id();
        if ((int) $flatshare->owner_id !== $ownerId) {
            abort(403, 'unauthorized');
        }

        if ($flatshare->status !== 'active') {
            return back()->with('error', 'You cannot remove members from a cancelled flatshare.');
        }

        if ((int) $user->id === (int) $flatshare->owner_id) {
            return back()->with('error', 'Owner cannot be removed.');
        }

        $membership = Membership::query()
            ->where('flatshare_id', $flatshare->id)
            ->where('user_id', $user->id)
            ->whereNull('left_at')
            ->first();

        if (! $membership) {
            return back()->with('error', 'This user is not an active member.');
        }

        $debtContext = $this->buildDebtContext($flatshare);
        $memberDebtMap = $this->getUserDebtByCreditor($debtContext['debtMatrix'], (int) $user->id);
        $memberDebtTotal = array_sum($memberDebtMap);
        $this->applyReputationByDebt((int) $user->id, $memberDebtTotal);

        // Internal adjustment rule:
        // If owner removes a member with debt, owner takes that debt.
        foreach ($memberDebtMap as $creditorId => $amount) {
            $creditorId = (int) $creditorId;
            if ($creditorId === $ownerId || $amount <= 0) {
                continue;
            }

            Payment::create([
                'payer_id' => $creditorId,
                'receiver_id' => $ownerId,
                'amount' => round((float) $amount, 2),
                'flatshare_id' => $flatshare->id,
                'status' => 'paid',
                'notes' => 'Internal adjustment: owner absorbed removed member debt.',
            ]);
        }

        $membership->left_at = now();
        $membership->save();

        return back()->with('success', 'Member removed from colocation.');
    }

    private function buildDebtContext(Flatshare $flatshare): array
    {
        $this->loadFlatshareData($flatshare);
        $displayMembers = $this->buildDisplayMembers($flatshare);
        $billedMemberIds = $displayMembers
            ->where('id', '!=', $flatshare->owner_id)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();

        $debtMatrix = $this->calculateDebtMatrix($flatshare, $displayMembers, $billedMemberIds);

        return [
            'displayMembers' => $displayMembers,
            'debtMatrix' => $debtMatrix,
        ];
    }

    private function getUserTotalDebt(array $debtMatrix, int $userId): float
    {
        $total = 0.0;
        foreach (($debtMatrix[$userId] ?? []) as $amount) {
            if ((float) $amount > 0) {
                $total += (float) $amount;
            }
        }

        return round($total, 2);
    }

    private function getUserDebtByCreditor(array $debtMatrix, int $userId): array
    {
        $debtByCreditor = [];
        foreach (($debtMatrix[$userId] ?? []) as $creditorId => $amount) {
            $amount = (float) $amount;
            if ($amount > 0) {
                $debtByCreditor[(int) $creditorId] = round($amount, 2);
            }
        }

        return $debtByCreditor;
    }

    private function applyReputationByDebt(int $userId, float $totalDebt): int
    {
        $delta = $totalDebt > 0 ? -1 : 1;
        User::query()->whereKey($userId)->increment('reputation', $delta);
        return $delta;
    }
}
