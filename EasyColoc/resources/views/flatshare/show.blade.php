<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $flatshare->name }} - EasyColoc</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                        }
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-gray-50 min-h-screen">
    <div class="flex min-h-screen">
        <aside class="w-64 bg-white border-r border-gray-200 flex flex-col fixed h-full">
            <div class="p-6 flex items-center gap-2">
                <div class="w-8 h-8 bg-primary-600 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
                <span class="text-xl font-bold text-primary-600">EasyColoc</span>
            </div>

            <nav class="flex-1 px-3 py-4">
                <ul class="space-y-1">
                    <li>
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                            </svg>
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium bg-primary-50 text-primary-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            Colocations
                        </a>
                    </li>
                    @if(strtolower((string) auth()->user()->role) === 'admin')
                    <li>
                        <a href="{{ route('admin.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                            Admin
                        </a>
                    </li>
                    @endif
                    <li>
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            Profile
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <main class="flex-1 ml-64 flex flex-col">
            <header class="bg-white border-b border-gray-200 px-8 py-4 flex items-center justify-between sticky top-0 z-10">
                <div class="flex items-center gap-6">
                    <div class="flex items-center gap-2">
                        <h1 class="text-lg font-semibold text-gray-900 uppercase tracking-wide">
                            {{ $flatshare->name }}
                        </h1>
                        @if($flatshare->status === 'cancelled')
                        <span class="px-2 py-0.5 rounded-md text-xs font-medium bg-red-100 text-red-700">Canceled</span>
                        @endif
                    </div>
                    <a href="{{ route('dashboard') }}" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                        Back to Dashboard
                    </a>
                    @if ((int) $flatshare->owner_id === (int) auth()->id() && $flatshare->status === 'active')
                    <form action="{{ route('flatshare.cancel', $flatshare) }}" method="POST" onsubmit="return confirm('Cancel this colocation? It will remain visible as canceled.');">
                        @csrf
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                            Cancel Colocation
                        </button>
                    </form>
                    @endif
                </div>

                <div class="flex items-center gap-4">
                    <div class="text-right">
                        <p class="text-xs text-gray-500 tracking-wide">{{ auth()->user()->role }}</p>
                        <p class="text-xs text-emerald-500 font-medium">Online</p>
                    </div>
                    @if(auth()->user()->profile_photo_url)
                        <img src="{{ auth()->user()->profile_photo_url }}" alt="Profile photo" class="w-10 h-10 rounded-full object-cover border border-gray-200">
                    @else
                        <div class="w-10 h-10 bg-gray-900 rounded-full flex items-center justify-center">
                            <span class="text-white text-sm font-medium">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        </div>
                    @endif
                </div>
            </header>

            <div class="flex-1 p-8">
                <div class="max-w-6xl mx-auto">
                    @if (session('success'))
                    <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                        {{ session('success') }}
                    </div>
                    @endif

                    @if (session('error'))
                    <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ session('error') }}
                    </div>
                    @endif

                    @if ($errors->any())
                    <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ $errors->first() }}
                    </div>
                    @endif

                    @if($flatshare->status === 'cancelled')
                    <div class="mb-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-700">
                        This colocation is canceled. You can view history, but you cannot add new expenses, payments, or invitations.
                    </div>
                    @endif

                    <!-- Stats Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857"></path>
                                </svg>
                            </div>
                            <p class="text-sm text-gray-500 mb-1">Members</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $flatshare->members->count() }}</p>
                        </div>

                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <div class="w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4"></path>
                                </svg>
                            </div>
                            <p class="text-sm text-gray-500 mb-1">Total Expenses</p>
                            <p class="text-3xl font-bold text-gray-900">${{ number_format($flatshare->expenses->sum('amount'), 2) }}</p>
                        </div>
                    </div>

                    <div class="mb-8 bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-sm font-semibold text-gray-900 uppercase tracking-wide">Expense Split</h2>
                            <span class="text-xs text-gray-500">After payments (owner excluded)</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div class="rounded-lg bg-gray-50 p-4">
                                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Total expenses</p>
                                <p class="text-2xl font-bold text-gray-900">${{ number_format($totalExpenses, 2) }}</p>
                            </div>
                            <div class="rounded-lg bg-gray-50 p-4">
                                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Outstanding debt</p>
                                <p class="text-2xl font-bold text-gray-900">${{ number_format($totalOutstandingDebt, 2) }}</p>
                            </div>
                            <div class="rounded-lg bg-primary-50 p-4 border border-primary-100">
                                <p class="text-xs font-medium text-primary-700 uppercase tracking-wide mb-1">Outstanding/member</p>
                                <p class="text-2xl font-bold text-primary-700">${{ number_format($outstandingPerMember, 2) }}</p>
                            </div>
                        </div>
                        <div class="mt-3 text-xs text-gray-500">
                            Members billed: {{ $count }} | Base split/member: ${{ number_format($splitPerMember, 2) }}
                        </div>
                    </div>

                    <div class="mb-8 bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-sm font-semibold text-gray-900 uppercase tracking-wide">Your Balance</h2>
                            <span class="text-xs text-gray-500">Auto-updated after each expense/payment</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                            <div class="rounded-lg bg-red-50 p-4 border border-red-100">
                                <p class="text-xs font-medium text-red-700 uppercase tracking-wide mb-1">You owe</p>
                                <p class="text-2xl font-bold text-red-700">${{ number_format($myTotalDebt, 2) }}</p>
                            </div>
                            <div class="rounded-lg bg-emerald-50 p-4 border border-emerald-100">
                                <p class="text-xs font-medium text-emerald-700 uppercase tracking-wide mb-1">Owed to you</p>
                                <p class="text-2xl font-bold text-emerald-700">${{ number_format($myTotalCredit, 2) }}</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">You need to pay</p>
                                <div class="space-y-2">
                                    @forelse($myDebts as $debt)
                                    <div class="flex items-center justify-between rounded-lg bg-gray-50 px-4 py-3">
                                        <span class="text-sm text-gray-800">{{ $debt['user']?->name ?? 'Unknown user' }}</span>
                                        <span class="text-sm font-semibold text-gray-900">${{ number_format($debt['amount'], 2) }}</span>
                                    </div>
                                    @empty
                                    <p class="text-sm text-gray-400">You don't owe anyone right now.</p>
                                    @endforelse
                                </div>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">People who need to pay you</p>
                                <div class="space-y-2">
                                    @forelse($myCredits as $credit)
                                    <div class="flex items-center justify-between rounded-lg bg-gray-50 px-4 py-3">
                                        <span class="text-sm text-gray-800">{{ $credit['user']?->name ?? 'Unknown user' }}</span>
                                        <span class="text-sm font-semibold text-gray-900">${{ number_format($credit['amount'], 2) }}</span>
                                    </div>
                                    @empty
                                    <p class="text-sm text-gray-400">No one owes you right now.</p>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="mb-6 flex items-center gap-3">
                        @if($flatshare->status === 'active')
                        <button onclick="openExpenseModal()" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-xl text-sm font-medium flex items-center gap-2 transition-colors shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Add Expense
                        </button>

                        <button onclick="openPayExpenseModal()"
                            {{ $myTotalDebt <= 0 ? 'disabled' : '' }}
                            class="bg-emerald-600 hover:bg-emerald-700 disabled:bg-emerald-300 disabled:cursor-not-allowed text-white px-6 py-3 rounded-xl text-sm font-medium flex items-center gap-2 transition-colors shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            Pay expense
                        </button>

                        @if((int) auth()->id() !== (int) $flatshare->owner_id)
                        <div class="flex flex-col gap-1">
                            <form method="POST" action="{{ route('flatshare.leave', $flatshare) }}" onsubmit="return confirm('Leave this colocation?');">
                                @csrf
                                <button type="submit" class="bg-gray-700 hover:bg-gray-800 text-white px-6 py-3 rounded-xl text-sm font-medium transition-colors shadow-sm">
                                    Leave Colocation
                                </button>
                            </form>
                            <p class="text-xs text-gray-500">If you leave with debt: reputation -1. If fully paid: reputation +1.</p>
                        </div>
                        @endif
                        @endif
                    </div>

                    <div class="flex flex-col lg:flex-row gap-6">
                        <!-- Recent Expenses -->
                        <div class="flex-1 bg-white rounded-xl shadow-sm overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                                <h2 class="text-lg font-semibold text-gray-900">Recent Expenses</h2>
                                <form method="GET" class="flex items-center gap-2">
                                    <select name="month" onchange="this.form.submit()" class="text-sm border rounded px-2 py-1">
                                        <option value="all" {{ $selectedMonth === 'all' ? 'selected' : '' }}>All months</option>
                                        <option value="{{ now()->format('Y-m') }}" {{ $selectedMonth === now()->format('Y-m') ? 'selected' : '' }}>
                                            {{ now()->format('F Y') }}
                                        </option>
                                        <option value="{{ now()->subMonth()->format('Y-m') }}" {{ $selectedMonth === now()->subMonth()->format('Y-m') ? 'selected' : '' }}>
                                            {{ now()->subMonth()->format('F Y') }}
                                        </option>
                                    </select>
                                </form>

                                <span class="text-sm text-primary-600 font-medium">{{ $flatshare->expenses->count() }} total</span>
                            </div>
                            <div class="p-6">
                                @if($flatshare->expenses->count() > 0)
                                <div class="grid grid-cols-6 gap-4 mb-4 px-4">
                                    <span class="text-xs font-medium text-gray-400 uppercase tracking-wide">Title</span>
                                    <span class="text-xs font-medium text-gray-400 uppercase tracking-wide">Category</span>
                                    <span class="text-xs font-medium text-gray-400 uppercase tracking-wide">Date</span>
                                    <span class="text-xs font-medium text-gray-400 uppercase tracking-wide">Amount</span>
                                    <span class="text-xs font-medium text-gray-400 uppercase tracking-wide">Paid by</span>
                                    <span class="text-xs font-medium text-gray-400 uppercase tracking-wide">Action</span>
                                </div>
                                <div class="space-y-2">
                                    @foreach($flatshare->expenses->sortByDesc('created_at')->take(10) as $expense)
                                    <div class="grid grid-cols-6 gap-4 px-4 py-3 bg-gray-50 rounded-lg items-center">

                                        <p class="font-medium text-gray-900">{{ $expense->title }}</p>
                                        <p class="text-gray-700">{{ $expense->category?->name ?? '-' }}</p>
                                        <p class="text-gray-700">{{ $expense->date ?? '-' }}</p>
                                        <p class="font-medium text-gray-900">${{ number_format($expense->amount, 2) }}</p>
                                        <p class="font-medium text-gray-900">{{ $expense->payer?->name ?? '-' }}</p>
                                        @if($flatshare->status === 'active' && ((int) auth()->id() === (int) $flatshare->owner_id || (int) auth()->id() === (int) $expense->paid_by))
                                        <form method="POST" action="{{ route('flatshare.expenses.destroy', [$flatshare, $expense]) }}" onsubmit="return confirm('Delete this expense?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-700 text-sm font-medium">Delete</button>
                                        </form>
                                        @else
                                        <span class="text-gray-400 text-sm">-</span>
                                        @endif
                                    </div>
                                    @endforeach
                                </div>
                                @else
                                <div class="grid grid-cols-6 gap-4 mb-4 px-4">
                                    <span class="text-xs font-medium text-gray-400 uppercase tracking-wide">Title</span>
                                    <span class="text-xs font-medium text-gray-400 uppercase tracking-wide">Category</span>
                                    <span class="text-xs font-medium text-gray-400 uppercase tracking-wide">Date</span>
                                    <span class="text-xs font-medium text-gray-400 uppercase tracking-wide">Amount</span>
                                    <span class="text-xs font-medium text-gray-400 uppercase tracking-wide">Paid by</span>
                                    <span class="text-xs font-medium text-gray-400 uppercase tracking-wide">Action</span>
                                </div>
                                <p class="text-gray-400 text-sm py-8 text-center">No recent expenses</p>
                                @endif
                            </div>
                        </div>

                        <!-- Members Sidebar -->
                        <div class="w-full lg:w-80 bg-gray-900 rounded-xl shadow-sm overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-800 flex items-center justify-between">
                                <h2 class="text-sm font-semibold text-white">Roommate Members</h2>
                                <span class="px-2 py-1 bg-gray-700 text-gray-300 text-xs rounded-md">{{ $displayMembers->count() }}</span>
                            </div>
                            <div class="p-6 space-y-3">
                                @forelse($displayMembers as $member)
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-white text-sm font-medium">{{ $member->name }}</p>
                                        <p class="text-gray-400 text-xs">{{ $member->email }}</p>
                                        <p class="text-gray-500 text-[11px]">Reputation: {{ $member->reputation ?? 0 }}</p>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-[11px] px-2 py-1 rounded-md bg-gray-800 text-gray-300 uppercase">{{ $member->pivot?->role ?? 'owner' }}</span>
                                        @if((int) auth()->id() === (int) $flatshare->owner_id && (int) $member->id !== (int) $flatshare->owner_id && $flatshare->status === 'active')
                                        <form method="POST" action="{{ route('flatshare.members.remove', [$flatshare, $member]) }}" onsubmit="return confirm('Remove this member from the colocation?');">
                                            @csrf
                                            <button type="submit" class="text-[11px] px-2 py-1 rounded-md bg-red-600 text-white hover:bg-red-700 transition-colors">
                                                Remove
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </div>
                                @empty
                                <p class="text-gray-400 text-sm">No active members.</p>
                                @endforelse
                            </div>

                            <!-- Invite Member Button -->
                            @if ((int) $flatshare->owner_id === (int) auth()->id() && $flatshare->status === 'active')
                            <div class="px-6 pb-6">
                                <button onclick="openInviteModal()" class="w-full flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-gray-800 hover:bg-gray-700 text-gray-300 text-sm font-medium transition-colors border border-gray-700">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                    Invite a member
                                </button>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Add Expense Modal -->
    <div id="expenseModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-50">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg mx-4 overflow-hidden transform transition-all">
            <!-- Modal Header -->
            <div class="px-6 py-5 border-b border-gray-100">
                <h2 class="text-xl font-bold text-gray-900">New Expense</h2>
            </div>

            <!-- Modal Body -->
            <div class="p-6">
                <form id="expenseForm" action="{{ route('flatshare.expenses.store', $flatshare) }}" method="POST">
                    @csrf

                    <!-- Title -->
                    <div class="mb-5">
                        <label for="title" class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-2">Title</label>
                        <input type="text" id="title" name="title" required
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none transition-all text-gray-900 placeholder-gray-400"
                            placeholder="e.g., Grocery shopping">
                    </div>

                    <!-- Amount and Date Row -->
                    <div class="grid grid-cols-2 gap-4 mb-5">
                        <!-- Amount -->
                        <div>
                            <label for="amount" class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-2">Amount ($)</label>
                            <div class="relative">
                                <input type="number" id="amount" name="amount" step="0.01" min="0" required
                                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none transition-all text-gray-900 placeholder-gray-400"
                                    placeholder="0.00">
                            </div>
                        </div>

                        <!-- Date -->
                        <div>
                            <label for="date" class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-2">Date</label>
                            <div class="relative">
                                <input type="date" id="date" name="date" required
                                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none transition-all text-gray-900">
                            </div>
                        </div>
                    </div>

                    <!-- Paid By and Category Row -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <!-- Paid By -->
                        <div>
                            <label for="paid_by" class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-2">Paid by</label>
                            <div class="relative">
                                <select id="paid_by" name="paid_by" required
                                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none transition-all text-gray-900 appearance-none bg-white cursor-pointer">
                                    @foreach($displayMembers as $member)
                                    <option value="{{ $member->id }}" {{ $member->id == auth()->id() ? 'selected' : '' }}>
                                        {{ $member->name }}
                                    </option>
                                    @endforeach
                                </select>
                                <div class="absolute right-3 top-1/2 transform -translate-y-1/2 pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Category -->
                        <div>
                            <label for="category_id" class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-2">Category</label>
                            <div class="relative">
                                <select id="category_id" name="category_id" required
                                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none transition-all text-gray-900 appearance-none bg-white cursor-pointer">
                                    @foreach($flatshare->categories as $category)
                                    <option value="{{ $category->id }}" {{ strtolower($category->name) === 'general' ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                    @endforeach
                                </select>
                                <div class="absolute right-3 top-1/2 transform -translate-y-1/2 pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label for="new_category" class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-2">Or create a new category</label>
                        <input type="text" id="new_category" name="new_category"
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none transition-all text-gray-900 placeholder-gray-400"
                            placeholder="e.g., Transport, Repairs, Internet">
                        <p class="mt-2 text-xs text-gray-500">If filled, this new category will be used for the expense.</p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button type="button" onclick="closeExpenseModal()"
                            class="px-6 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-100 transition-colors">
                            Cancel
                        </button>
                        <button type="submit"
                            class="px-6 py-2.5 rounded-xl text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition-all shadow-sm">
                            Save Expense
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- Pay Expense Modal -->
    <div id="payExpenseModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-50">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg mx-4 overflow-hidden transform transition-all">
            <!-- Modal Header -->
            <div class="px-6 py-5 border-b border-gray-100">
                <h2 class="text-xl font-bold text-gray-900">Pay your share</h2>
            </div>

            <!-- Modal Body -->
            <div class="p-6">
                <form id="payExpenseForm" action="{{ route('flatshare.payments.store', $flatshare) }}" method="POST">
                    @csrf

                    <!-- Receiver -->
                    <div class="mb-5">
                        <label for="receiver_id" class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-2">Pay to</label>
                        <div class="relative">
                            <select id="receiver_id" name="receiver_id" required
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none transition-all text-gray-900 appearance-none bg-white cursor-pointer">
                                @forelse($myDebts as $debt)
                                <option value="{{ $debt['user']->id }}">
                                    {{ $debt['user']?->name ?? 'Unknown user' }} (you owe ${{ number_format($debt['amount'], 2) }})
                                </option>
                                @empty
                                <option value="">No debt to settle</option>
                                @endforelse
                            </select>
                            <div class="absolute right-3 top-1/2 transform -translate-y-1/2 pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Amount to Pay -->
                    <div class="mb-5">
                        <label for="pay_amount" class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-2">Amount to pay ($)</label>
                        <input type="number" id="pay_amount" name="amount" step="0.01" min="0" required
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none transition-all text-gray-900 placeholder-gray-400"
                            placeholder="0.00">
                        <p class="mt-2 text-xs text-gray-500">You currently owe: ${{ number_format($myTotalDebt, 2) }}</p>
                    </div>

                    <!-- Notes -->
                    <div class="mb-6">
                        <label for="payment_notes" class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-2">Notes (optional)</label>
                        <textarea id="payment_notes" name="notes" rows="3"
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none transition-all text-gray-900 placeholder-gray-400 resize-none"
                            placeholder="Add a note about this payment..."></textarea>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button type="button" onclick="closePayExpenseModal()"
                            class="px-6 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-100 transition-colors">
                            Cancel
                        </button>
                        <button type="submit"
                            {{ count($myDebts) === 0 ? 'disabled' : '' }}
                            class="px-6 py-2.5 rounded-xl text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition-all shadow-sm">
                            Confirm payment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Invite Member Modal -->
    <div id="inviteModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-50">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 overflow-hidden transform transition-all">
            <!-- Modal Header -->
            <div class="px-6 py-5 border-b border-gray-100">
                <h2 class="text-xl font-bold text-gray-900">Invite a member</h2>
            </div>

            <!-- Modal Body -->
            <div class="p-6">
                <form id="inviteForm" action="{{ route('flatshare.invite', $flatshare) }}" method="POST">
                    @csrf

                    <!-- Email -->
                    <div class="mb-5">
                        <label for="email" class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-2">Member's email</label>
                        <input type="email" id="email" name="email" required
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none transition-all text-gray-900 placeholder-gray-400"
                            placeholder="example@email.com">
                        <p class="mt-2 text-xs text-gray-500">An email will be sent with an invitation link.</p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button type="button" onclick="closeInviteModal()"
                            class="px-6 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-100 transition-colors">
                            Cancel
                        </button>
                        <button type="submit"
                            class="px-6 py-2.5 rounded-xl text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition-all shadow-sm">
                            Send invitation
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Set today's date as default for expense form
        document.getElementById('date').valueAsDate = new Date();

        // Expense Modal Functions
        function openExpenseModal() {
            const modal = document.getElementById('expenseModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeExpenseModal() {
            const modal = document.getElementById('expenseModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
            document.getElementById('expenseForm').reset();
            document.getElementById('date').valueAsDate = new Date();
        }

        // Invite Modal Functions
        function openInviteModal() {
            const modal = document.getElementById('inviteModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeInviteModal() {
            const modal = document.getElementById('inviteModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
            document.getElementById('inviteForm').reset();
        }

        // Close modals when clicking outside
        document.getElementById('expenseModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeExpenseModal();
            }
        });

        document.getElementById('inviteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeInviteModal();
            }
        });

        // Close modals with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeExpenseModal();
                closeInviteModal();
                closePayExpenseModal();
            }
        });


        // Pay Expense Modal Functions
        function openPayExpenseModal() {
            const modal = document.getElementById('payExpenseModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';

            // Pre-fill with suggested amount if available
            const suggestedAmount = document.querySelector('[data-split-amount]')?.dataset.splitAmount;
            if (suggestedAmount) {
                document.getElementById('pay_amount').value = suggestedAmount;
            }
        }

        function closePayExpenseModal() {
            const modal = document.getElementById('payExpenseModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
            document.getElementById('payExpenseForm').reset();
        }

        // Close pay modal when clicking outside
        document.getElementById('payExpenseModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closePayExpenseModal();
            }
        });
    </script>
</body>

</html>
