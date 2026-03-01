<?php

use App\Models\Expense;
use App\Models\Flatshare;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\FlatshareController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
    })->name('welcome');
    
    Route::get('/dashboard', function () {
        $user = auth()->user();

        $colocations = Flatshare::query()
            ->where('owner_id', $user->id)
            ->orWhereHas('members', function ($query) use ($user) {
                $query->where('users.id', $user->id)->whereNull('memberships.left_at');
            })
            ->with([
                'owner:id,name',
                'members' => function ($query) {
                    $query->whereNull('memberships.left_at')->select('users.id', 'users.name');
                },
            ])
            ->withCount([
                'members' => function ($query) {
                    $query->whereNull('memberships.left_at');
                },
            ])
            ->withSum('expenses', 'amount')
            ->latest('flatshares.created_at')
            ->get();

        $colocations->each(function ($colocation) {
            $displayMembers = collect($colocation->members->all());

            if ($colocation->owner && ! $displayMembers->contains('id', $colocation->owner->id)) {
                $displayMembers->prepend($colocation->owner);
            }

            $displayMembers = $displayMembers->unique('id')->values();

            $colocation->setRelation('displayMembers', $displayMembers);
            $colocation->display_members_count = $displayMembers->count();
        });

        $activeColocation = $colocations->firstWhere('status', 'active') ?? $colocations->first();
        $hasActiveOwnedFlatshare = Flatshare::query()
            ->where('owner_id', $user->id)
            ->where('status', 'active')
            ->exists();

        $expenses = Expense::with(['category:id,name', 'payer:id,name', 'flatshare:id,name'])
            ->where(function ($query) use ($user) {
                $query->whereHas('flatshare', function ($flatshareQuery) use ($user) {
                    $flatshareQuery->where('owner_id', $user->id);
                })->orWhereHas('flatshare.members', function ($membersQuery) use ($user) {
                    $membersQuery->where('users.id', $user->id)->whereNull('memberships.left_at');
                });
            })
            ->latest()
            ->take(10)
            ->get();

        return view('dashboard', compact('colocations', 'activeColocation', 'expenses', 'hasActiveOwnedFlatshare'));
        })->middleware(['auth', 'not_banned'])->name('dashboard');
        
        Route::middleware(['auth', 'not_banned'])->group(function () {
            Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
            Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
            Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
            
            
            Route::get('/flatshare/{flatshare}', [FlatshareController::class ,'show'])->name('flatshare.show');
            Route::post('/flatshare', [FlatshareController::class ,'store'])->name('flatshare.store');
            Route::post('/flatshare/{flatshare}/cancel', [FlatshareController::class, 'cancel'])->name('flatshare.cancel');
            Route::post('/flatshare/{flatshare}/expenses', [FlatshareController::class, 'storeExpense'])->name('flatshare.expenses.store');
            Route::post('/flatshare/{flatshare}/payments', [FlatshareController::class, 'storePayment'])->name('flatshare.payments.store');
            Route::post('/flatshare/{flatshare}/invite', [InvitationController::class, 'store'])->name('flatshare.invite');
            Route::delete('/flatshare/{flatshare}/expenses/{expense}', [FlatshareController::class, 'destroyExpense'])->name('flatshare.expenses.destroy');
            Route::post('/flatshare/{flatshare}/leave', [FlatshareController::class, 'leave'])->name('flatshare.leave');
            Route::post('/flatshare/{flatshare}/members/{user}/remove', [FlatshareController::class, 'removeMember'])->name('flatshare.members.remove');


            Route::get('invite/{token}', [InvitationController::class, 'accept'])->name('invitation.accept');
            
            Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
                Route::get('/', [AdminController::class, 'index'])->name('index');
                Route::post('/users/{user}/ban', [AdminController::class, 'ban'])->name('users.ban');
                Route::post('/users/{user}/unban', [AdminController::class, 'unban'])->name('users.unban');
            });
        });
            

require __DIR__.'/auth.php';
