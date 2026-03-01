<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - EasyColoc</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 min-h-screen">
    <main class="max-w-7xl mx-auto p-6 md:p-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Admin Dashboard</h1>
            <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 transition-colors">
                Back to Dashboard
            </a>
        </div>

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

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="bg-white rounded-xl shadow-sm p-4">
                <p class="text-xs uppercase tracking-wide text-gray-500">Users</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['users_total'] }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4">
                <p class="text-xs uppercase tracking-wide text-gray-500">Banned Users</p>
                <p class="text-2xl font-bold text-red-700 mt-1">{{ $stats['users_banned'] }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4">
                <p class="text-xs uppercase tracking-wide text-gray-500">Flatshares</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['flatshares_total'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Active: {{ $stats['flatshares_active'] }} | Cancelled: {{ $stats['flatshares_cancelled'] }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4">
                <p class="text-xs uppercase tracking-wide text-gray-500">Expenses</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['expenses_total'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Total amount: ${{ number_format($stats['expenses_amount_total'], 2) }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h2 class="text-lg font-semibold text-gray-900">Users</h2>
            </div>
            <div class="p-6 overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-500 border-b border-gray-100">
                            <th class="py-3 pr-4">Name</th>
                            <th class="py-3 pr-4">Email</th>
                            <th class="py-3 pr-4">Role</th>
                            <th class="py-3 pr-4">Reputation</th>
                            <th class="py-3 pr-4">Status</th>
                            <th class="py-3 pr-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr class="border-b border-gray-100">
                                <td class="py-3 pr-4 font-medium text-gray-900">{{ $user->name }}</td>
                                <td class="py-3 pr-4 text-gray-700">{{ $user->email }}</td>
                                <td class="py-3 pr-4 text-gray-700 uppercase">{{ $user->role }}</td>
                                <td class="py-3 pr-4 text-gray-700">{{ $user->reputation }}</td>
                                <td class="py-3 pr-4">
                                    @if($user->is_banned)
                                        <span class="px-2 py-1 rounded-md text-xs font-medium bg-red-100 text-red-700">Banned</span>
                                    @else
                                        <span class="px-2 py-1 rounded-md text-xs font-medium bg-emerald-100 text-emerald-700">Active</span>
                                    @endif
                                </td>
                                <td class="py-3 pr-4">
                                    @if((int) $user->id === (int) auth()->id())
                                        <span class="text-xs text-gray-400">Current user</span>
                                    @elseif($user->is_banned)
                                        <form action="{{ route('admin.users.unban', $user) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 rounded-md text-xs font-medium bg-emerald-600 text-white hover:bg-emerald-700 transition-colors">
                                                Unban
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.users.ban', $user) }}" method="POST" onsubmit="return confirm('Ban this user?');">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 rounded-md text-xs font-medium bg-red-600 text-white hover:bg-red-700 transition-colors">
                                                Ban
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $users->links() }}
            </div>
        </div>
    </main>
</body>

</html>
