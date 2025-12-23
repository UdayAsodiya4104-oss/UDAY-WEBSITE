@extends('admin.layout')

@section('title', 'User Management')

@section('content')
<div class="bg-secondary border-2 border-gray-800 rounded shadow-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full leading-normal">
            <thead>
                <tr>
                    <th class="px-5 py-4 border-b border-zinc-800 bg-zinc-900 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">ID</th>
                    <th class="px-5 py-4 border-b border-zinc-800 bg-zinc-900 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Name</th>
                    <th class="px-5 py-4 border-b border-zinc-800 bg-zinc-900 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Email</th>
                    <th class="px-5 py-4 border-b border-zinc-800 bg-zinc-900 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Role</th>
                    <th class="px-5 py-4 border-b border-zinc-800 bg-zinc-900 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Plan</th>
                    <th class="px-5 py-4 border-b border-zinc-800 bg-zinc-900 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Joined</th>
                    <th class="px-5 py-4 border-b border-zinc-800 bg-zinc-900 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr class="hover:bg-zinc-800 transition duration-200">
                    <td class="px-5 py-4 border-b border-zinc-800 text-sm text-gray-300">{{ $user->id }}</td>
                    <td class="px-5 py-4 border-b border-zinc-800 text-sm font-bold text-white">{{ $user->name }}</td>
                    <td class="px-5 py-4 border-b border-zinc-800 text-sm text-gray-300">{{ $user->email }}</td>
                    <td class="px-5 py-4 border-b border-zinc-800 text-sm">
                        <span class="inline-block px-3 py-1 font-bold text-xs uppercase tracking-wide rounded-lg {{ $user->role === 'admin' ? 'bg-red-900/50 text-red-400 border border-red-500/50' : 'bg-green-900/50 text-green-400 border border-green-500/50' }}">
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
                    <td class="px-5 py-4 border-b border-zinc-800 text-sm text-gray-300">{{ $user->created_at->format('M d, Y') }}</td>
                    <td class="px-5 py-4 border-b border-zinc-800 text-sm">
                        <button class="text-gray-400 hover:text-white mr-3 transition duration-200"><i class="fa-solid fa-eye"></i></button>
                        <button class="text-gray-400 hover:text-accent mr-3 transition duration-200"><i class="fa-solid fa-pen"></i></button>
                        <button class="text-gray-400 hover:text-red-500 transition duration-200"><i class="fa-solid fa-trash"></i></button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
