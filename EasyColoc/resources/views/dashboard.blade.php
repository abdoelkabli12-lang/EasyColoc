<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - EasyColoc</title>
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
        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r border-gray-200 flex flex-col fixed h-full">
            <!-- Logo -->
            <div class="p-6 flex items-center gap-2">
                <div class="w-8 h-8 bg-primary-600 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
                <span class="text-xl font-bold text-primary-600">EasyColoc</span>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-3 py-4">
                <ul class="space-y-1">
                    <li>
                        <a href="#" onclick="showDashboard()" id="nav-dashboard" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium bg-primary-50 text-primary-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                            </svg>
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="#" onclick="showColocations()" id="nav-colocations" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900 transition-colors">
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

        <!-- Main Content -->
        <main class="flex-1 ml-64 flex flex-col">
            <!-- Header -->
            <header class="bg-white border-b border-gray-200 px-8 py-4 flex items-center justify-between sticky top-0 z-10">
                <div class="flex items-center gap-6">
                    <h1 id="page-title" class="text-lg font-semibold text-gray-900 uppercase tracking-wide">
                        Dashboard
                    </h1>
                    @if($hasActiveOwnedFlatshare ?? false)
                    <button id="new-colocation-btn" class="bg-gray-300 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2 cursor-not-allowed" disabled>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        New Colocation
                    </button>
                    @else
                    <button onclick="showCreateForm()" id="new-colocation-btn" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        New Colocation
                    </button>
                    @endif
                </div>

                <div class="flex items-center gap-4">
                    <div class="text-right">
                        <p class="text-xs text-gray-500 uppercase tracking-wide">{{ auth()->user()->role }}</p>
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

            <!-- Dashboard View -->
            <div id="dashboard-view" class="flex-1 p-8">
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
                    @if($hasActiveOwnedFlatshare ?? false)
                    <div class="mb-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-700">
                        You already own an active colocation. Cancel it first before creating another one.
                    </div>
                    @endif

                    <!-- Stats Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <!-- Reputation Score Card -->
                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                </svg>
                            </div>
                            <p class="text-sm text-gray-500 mb-1">My Reputation Score</p>
                            <p class="text-3xl font-bold text-gray-900">0</p>
                        </div>

                        <!-- Total Expenses Card -->
                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <div class="w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                            <p class="text-sm text-gray-500 mb-1">Total Expenses (Feb)</p>
                            <p class="text-3xl font-bold text-gray-900">$0.00</p>
                        </div>
                    </div>

                    <!-- My Colocations Preview -->
                    <div class="bg-white rounded-xl shadow-sm overflow-hidden mb-8">
                        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                            <h2 class="text-lg font-semibold text-gray-900">My Colocations</h2>
                            <button onclick="showColocations()" class="text-sm text-primary-600 hover:text-primary-700 font-medium">View all</button>
                        </div>
                        <div class="p-6">
                            @if(($colocations ?? collect())->count() > 0)
                                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                                    @foreach($colocations->take(3) as $colocation)
                                        <a href="{{ route('flatshare.show', $colocation) }}" class="block p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                                            <div class="flex items-center gap-2">
                                                <p class="font-medium text-gray-900">{{ $colocation->name }}</p>
                                                @if($colocation->status === 'cancelled')
                                                    <span class="px-2 py-0.5 rounded-md text-xs font-medium bg-red-100 text-red-700">Canceled</span>
                                                @endif
                                            </div>
                                            <p class="text-sm text-gray-500 mt-1">{{ $colocation->display_members_count }} member{{ $colocation->display_members_count === 1 ? '' : 's' }}</p>
                                            <p class="text-sm text-gray-700 mt-3 font-medium">${{ number_format($colocation->expenses_sum_amount ?? 0, 2) }} spent</p>
                                        </a>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-gray-400 text-sm">No colocation yet. Create one to get started.</p>
                            @endif
                        </div>
                    </div>

                    <!-- Recent Expenses Section -->
                    <div class="flex flex-col lg:flex-row gap-6">
                        <!-- Expenses Table -->
                        <div class="flex-1 bg-white rounded-xl shadow-sm overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                                <h2 class="text-lg font-semibold text-gray-900">Recent Expenses</h2>
                                <a href="#" class="text-sm text-primary-600 hover:text-primary-700 font-medium">See all</a>
                            </div>
                            <div class="p-6">
                                @if(count($expenses ?? []) > 0)
                                    <div class="grid grid-cols-4 gap-4 mb-4 px-4">
                                        <span class="text-xs font-medium text-gray-400 uppercase tracking-wide">Title / Category</span>
                                        <span class="text-xs font-medium text-gray-400 uppercase tracking-wide">Payer</span>
                                        <span class="text-xs font-medium text-gray-400 uppercase tracking-wide">Amount</span>
                                        <span class="text-xs font-medium text-gray-400 uppercase tracking-wide">Roommate</span>
                                    </div>
                                    <div class="space-y-2">
                                        @foreach($expenses as $expense)
                                            <div class="grid grid-cols-4 gap-4 px-4 py-3 bg-gray-50 rounded-lg">
                                                <div>
                                                    <p class="font-medium text-gray-900">{{ $expense->title }}</p>
                                                    <p class="text-sm text-gray-500">{{ $expense->category?->name ?? 'Uncategorized' }}</p>
                                                </div>
                                                <p class="text-gray-700">{{ $expense->payer?->name ?? 'Unknown' }}</p>
                                                <p class="font-medium text-gray-900">${{ number_format($expense->amount, 2) }}</p>
                                                <p class="text-gray-700">{{ $expense->flatshare?->name ?? '-' }}</p>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="grid grid-cols-4 gap-4 mb-4 px-4">
                                        <span class="text-xs font-medium text-gray-400 uppercase tracking-wide">Title / Category</span>
                                        <span class="text-xs font-medium text-gray-400 uppercase tracking-wide">Payer</span>
                                        <span class="text-xs font-medium text-gray-400 uppercase tracking-wide">Amount</span>
                                        <span class="text-xs font-medium text-gray-400 uppercase tracking-wide">Roommate</span>
                                    </div>
                                    <p class="text-gray-400 text-sm py-8 text-center">No recent expenses</p>
                                @endif
                            </div>
                        </div>

                        <!-- Roommate Members Card -->
                        <div class="w-full lg:w-80 bg-gray-900 rounded-xl shadow-sm overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-800 flex items-center justify-between">
                                <h2 class="text-sm font-semibold text-white">Roommate Members</h2>
                                <span class="px-2 py-1 bg-gray-700 text-gray-300 text-xs rounded-md">{{ $activeColocation?->display_members_count ?? 0 }}</span>
                            </div>
                            <div class="p-6">
                                @if($activeColocation)
                                    <p class="text-gray-400 text-xs uppercase tracking-wide mb-3">{{ $activeColocation->name }}</p>
                                    <div class="space-y-2">
                                        @forelse($activeColocation->displayMembers->take(6) as $member)
                                            <p class="text-gray-200 text-sm">{{ $member->name }}</p>
                                        @empty
                                            <p class="text-gray-400 text-sm">No members yet.</p>
                                        @endforelse
                                    </div>
                                @else
                                    <p class="text-gray-400 text-sm">No active colocation.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Create Colocation Form View -->
            <div id="create-form-view" class="flex-1 p-8 hidden">
                <div class="max-w-xl mx-auto">
                    <div class="bg-white rounded-xl shadow-sm p-8">
                        <form action="{{ route('flatshare.store') }}" method="POST">
                            @csrf
                            @if($hasActiveOwnedFlatshare ?? false)
                                <div class="mb-6 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-700">
                                    You cannot create a new colocation while one you own is active.
                                </div>
                            @endif
                            
                            <!-- Colocation Name -->
                            <div class="mb-6">
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                    Colocation Name
                                </label>
                                <input 
                                    type="text" 
                                    id="name" 
                                    name="name" 
                                    placeholder="e.g., Lilas Residence"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all"
                                    required
                                >
                            </div>

                            <!-- Description -->
                            <div class="mb-8">
                                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                                    Description <span class="text-gray-400 font-normal">(optional)</span>
                                </label>
                                <textarea 
                                    id="description" 
                                    name="description" 
                                    rows="4"
                                    placeholder="Briefly describe your colocation..."
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all resize-none"
                                ></textarea>
                            </div>

                            <!-- Buttons -->
                            <div class="flex items-center gap-4">
                                <button 
                                    type="submit" 
                                    {{ ($hasActiveOwnedFlatshare ?? false) ? 'disabled' : '' }}
                                    class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-lg text-sm font-medium transition-colors"
                                >
                                    Create Colocation
                                </button>
                                <button 
                                    type="button" 
                                    onclick="showDashboard()"
                                    class="text-gray-500 hover:text-gray-700 text-sm font-medium transition-colors"
                                >
                                    Cancel
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Colocations List View -->
            <div id="colocations-view" class="flex-1 p-8 hidden">
                <div class="max-w-6xl mx-auto">
                    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100">
                            <h2 class="text-lg font-semibold text-gray-900">My Colocations</h2>
                        </div>
                        <div class="p-6">
                            @if(count($colocations ?? []) > 0)
                                <div class="space-y-3">
                                    @foreach($colocations as $colocation)
                                        <a href="{{ route('flatshare.show', $colocation) }}" class="flex items-center justify-between px-4 py-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                                            <div>
                                                <div class="flex items-center gap-2">
                                                    <p class="font-medium text-gray-900">{{ $colocation->name }}</p>
                                                    @if($colocation->status === 'cancelled')
                                                        <span class="px-2 py-0.5 rounded-md text-xs font-medium bg-red-100 text-red-700">Canceled</span>
                                                    @endif
                                                </div>
                                                <p class="text-sm text-gray-500">{{ $colocation->display_members_count }} member{{ $colocation->display_members_count === 1 ? '' : 's' }}</p>
                                            </div>
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                            </svg>
                                        </a>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-12">
                                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        </svg>
                                    </div>
                                    <p class="text-gray-500 mb-4">You don't have any colocations yet.</p>
                                    @if($hasActiveOwnedFlatshare ?? false)
                                        <p class="text-amber-700 text-sm">Cancel your active colocation first to create a new one.</p>
                                    @else
                                        <button onclick="showCreateForm()" class="text-primary-600 hover:text-primary-700 font-medium">
                                            Create your first colocation
                                        </button>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Reputation Toast -->
    <div class="fixed bottom-6 left-6 z-50">
        <div class="bg-gray-900 rounded-xl shadow-lg w-64 p-4">
            <p class="text-xs text-gray-400 uppercase tracking-wide mb-1">Your Reputation</p>
            <p class="text-white font-semibold">+0 points</p>
            <div class="mt-3 h-1 bg-gray-700 rounded-full overflow-hidden">
                <div class="h-full w-0 bg-emerald-500 rounded-full"></div>
            </div>
        </div>
    </div>

    <!-- JavaScript for View Switching -->
    <script>
        const dashboardView = document.getElementById('dashboard-view');
        const createFormView = document.getElementById('create-form-view');
        const colocationsView = document.getElementById('colocations-view');
        const pageTitle = document.getElementById('page-title');
        const newColocationBtn = document.getElementById('new-colocation-btn');
        const navDashboard = document.getElementById('nav-dashboard');
        const navColocations = document.getElementById('nav-colocations');

        function showDashboard() {
            dashboardView.classList.remove('hidden');
            createFormView.classList.add('hidden');
            colocationsView.classList.add('hidden');
            pageTitle.textContent = 'Dashboard';
            newColocationBtn.classList.remove('hidden');
            
            // Update nav active state
            navDashboard.classList.add('bg-primary-50', 'text-primary-600');
            navDashboard.classList.remove('text-gray-600', 'hover:bg-gray-100', 'hover:text-gray-900');
            navColocations.classList.remove('bg-primary-50', 'text-primary-600');
            navColocations.classList.add('text-gray-600', 'hover:bg-gray-100', 'hover:text-gray-900');
        }

        function showCreateForm() {
            dashboardView.classList.add('hidden');
            createFormView.classList.remove('hidden');
            colocationsView.classList.add('hidden');
            pageTitle.textContent = 'New Colocation';
            newColocationBtn.classList.add('hidden');
            
            // Reset nav active states
            navDashboard.classList.remove('bg-primary-50', 'text-primary-600');
            navDashboard.classList.add('text-gray-600', 'hover:bg-gray-100', 'hover:text-gray-900');
            navColocations.classList.remove('bg-primary-50', 'text-primary-600');
            navColocations.classList.add('text-gray-600', 'hover:bg-gray-100', 'hover:text-gray-900');
        }

        function showColocations() {
            dashboardView.classList.add('hidden');
            createFormView.classList.add('hidden');
            colocationsView.classList.remove('hidden');
            pageTitle.textContent = 'Colocations';
            newColocationBtn.classList.remove('hidden');
            
            // Update nav active state
            navColocations.classList.add('bg-primary-50', 'text-primary-600');
            navColocations.classList.remove('text-gray-600', 'hover:bg-gray-100', 'hover:text-gray-900');
            navDashboard.classList.remove('bg-primary-50', 'text-primary-600');
            navDashboard.classList.add('text-gray-600', 'hover:bg-gray-100', 'hover:text-gray-900');
        }
    </script>
</body>
</html>
