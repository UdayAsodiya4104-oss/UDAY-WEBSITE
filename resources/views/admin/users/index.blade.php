@extends('admin.layout')

@section('title', 'User Management')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <a href="{{ route('admin.users.create') }}" class="bg-electric-blue text-black font-heading font-bold uppercase tracking-widest px-6 py-3 rounded-xl hover:bg-neon-cyan transition duration-300 shadow-lg">
        <i class="fa-solid fa-plus mr-2"></i> Add New User
    </a>

    <form action="{{ route('admin.users.index') }}" method="GET" class="flex flex-col md:flex-row gap-2">
        <select name="status" onchange="this.form.submit()" class="bg-zinc-900 border-2 border-gray-800 text-white px-4 py-3 rounded-xl focus:outline-none focus:border-electric-blue transition">
            <option value="">All Status</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
            <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Expired</option>
        </select>
        <div class="flex">
            <input type="text" name="search" placeholder="Search users..." value="{{ request('search') }}" class="bg-zinc-900 border-2 border-gray-800 text-white px-4 py-3 rounded-l-xl focus:outline-none focus:border-electric-blue w-64 placeholder-zinc-600 transition">
            <button type="submit" class="bg-zinc-800 text-white px-6 py-3 rounded-r-xl border-2 border-l-0 border-gray-800 hover:bg-zinc-700 transition duration-300" rounded-xl>
                <i class="fa-solid fa-search"></i>
            </button>
        </div>
    </form>
</div>

<div class="bg-secondary border-2 border-gray-800 rounded-xl shadow-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full leading-normal">
            <thead>
                <tr>
                    <th class="px-5 py-4 border-b border-zinc-800 bg-zinc-900 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Name/Email</th>
                    <th class="px-5 py-4 border-b border-zinc-800 bg-zinc-900 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Role</th>
                    <th class="px-5 py-4 border-b border-zinc-800 bg-zinc-900 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Plan</th>
                    <th class="px-5 py-4 border-b border-zinc-800 bg-zinc-900 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Expiry</th>
                    <th class="px-5 py-4 border-b border-zinc-800 bg-zinc-900 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr class="hover:bg-zinc-800 transition duration-200">
                    <td class="px-5 py-4 border-b border-zinc-800">
                        <div class="text-sm font-bold text-white">{{ $user->name }}</div>
                        <div class="text-xs text-gray-400">{{ $user->email }}</div>
                    </td>
                    <td class="px-5 py-4 border-b border-zinc-800 text-sm">
                        <span class="inline-block px-3 py-1 font-bold text-xs uppercase tracking-wide rounded-xl {{ $user->role === 'admin' ? 'bg-red-900/50 text-red-400 border border-red-500/50' : 'bg-green-900/50 text-green-400 border border-green-500/50' }}">
                            {{ $user->role }}
                        </span>
                    </td>
                    <td class="px-5 py-4 border-b border-zinc-800 text-sm">
                        @if($user->plan)
                            <span class="text-accent font-bold">{{ $user->plan->name }}</span>
                        @else
                            <span class="text-gray-600 italic">None</span>
                        @endif
                    </td>
                    <td class="px-5 py-4 border-b border-zinc-800 text-sm">
                         @if($user->plan_expires_at)
                            <span class="{{ $user->plan_expires_at < now() ? 'text-red-500 font-bold' : 'text-green-400' }}">
                                {{ \Carbon\Carbon::parse($user->plan_expires_at)->format('M d, Y') }}
                            </span>
                        @else
                            <span class="text-gray-600 italic">--</span>
                        @endif
                    </td>
                    <td class="px-5 py-4 border-b border-zinc-800 text-sm">
                        <a href="{{ route('admin.users.edit', $user) }}" class="inline-block text-gray-400 hover:text-accent mr-3 transition duration-200" title="Edit">
                            <i class="fa-solid fa-pen"></i>
                        </a>
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline-block on-delete-confirm">
                            @csrf
                            @method('DELETE')
                            <button type="button" onclick="confirmDelete(this)" class="text-gray-400 hover:text-red-500 transition duration-200" title="Delete">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-5 py-8 border-b border-zinc-800 text-center text-gray-400">
                        No users found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-4 bg-zinc-900 border-t border-zinc-800 text-xs text-gray-400">
        {{ $users->links() }}
    </div>
</div>

<script>
    function confirmDelete(btn) {
        if (confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
            btn.closest('form').submit();
        }
    }
</script>
@endsection
