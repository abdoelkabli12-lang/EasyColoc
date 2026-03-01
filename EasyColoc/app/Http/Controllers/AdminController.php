<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Flatshare;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(Request $request): View
    {
        $stats = [
            'users_total' => User::query()->count(),
            'users_banned' => User::query()->where('is_banned', true)->count(),
            'flatshares_total' => Flatshare::query()->count(),
            'flatshares_active' => Flatshare::query()->where('status', 'active')->count(),
            'flatshares_cancelled' => Flatshare::query()->where('status', 'cancelled')->count(),
            'expenses_total' => Expense::query()->count(),
            'expenses_amount_total' => (float) Expense::query()->sum('amount'),
        ];

        $users = User::query()
            ->select('id', 'name', 'email', 'role', 'reputation', 'is_banned', 'created_at')
            ->latest()
            ->paginate(20);

        return view('admin.index', compact('stats', 'users'));
    }

    public function ban(Request $request, User $user): RedirectResponse
    {
        if ((int) $user->id === (int) auth()->id()) {
            return back()->with('error', 'You cannot ban your own account.');
        }

        $user->is_banned = true;
        $user->save();

        return back()->with('success', 'User has been banned.');
    }

    public function unban(Request $request, User $user): RedirectResponse
    {
        $user->is_banned = false;
        $user->save();

        return back()->with('success', 'User has been unbanned.');
    }
}
