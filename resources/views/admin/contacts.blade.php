@extends('admin.layout')

@section('title', 'Contact Inquiries')

@section('content')
<div class="bg-secondary border-2 border-gray-800 rounded-xl shadow-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full leading-normal">
            <thead>
                <tr>
                    <th class="px-5 py-4 border-b border-zinc-800 bg-zinc-900 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Date</th>
                    <th class="px-5 py-4 border-b border-zinc-800 bg-zinc-900 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Name</th>
                    <th class="px-5 py-4 border-b border-zinc-800 bg-zinc-900 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Email</th>
                    <th class="px-5 py-4 border-b border-zinc-800 bg-zinc-900 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Subject</th>
                    <th class="px-5 py-4 border-b border-zinc-800 bg-zinc-900 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Message</th>
                    <th class="px-5 py-4 border-b border-zinc-800 bg-zinc-900 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($contacts as $contact)
                <tr class="hover:bg-zinc-800 transition duration-200">
                    <td class="px-5 py-4 border-b border-zinc-800 text-sm text-gray-300">{{ $contact->created_at->format('M d, Y') }}</td>
                    <td class="px-5 py-4 border-b border-zinc-800 text-sm font-bold {{ $contact->is_read ? 'text-gray-500 font-normal' : 'text-white' }}">{{ $contact->name }}</td>
                    <td class="px-5 py-4 border-b border-zinc-800 text-sm text-gray-300">{{ $contact->email }}</td>
                    <td class="px-5 py-4 border-b border-zinc-800 text-sm {{ $contact->is_read ? 'text-gray-500' : 'text-accent font-medium' }}">{{ $contact->subject }}</td>
                    <td class="px-5 py-4 border-b border-zinc-800 text-sm text-gray-400 max-w-xs truncate" title="{{ $contact->message }}">
                        {{ Str::limit($contact->message, 50) }}
                    </td>
                    <td class="px-5 py-4 border-b border-zinc-800 text-sm">
                        @if(!$contact->is_read)
                        <form action="{{ route('admin.contacts.read', $contact) }}" method="POST" class="inline-block">
                            @csrf
                            <button type="submit" class="text-gray-400 hover:text-accent mr-3 transition duration-200" title="Mark as Read"><i class="fa-solid fa-check-double"></i></button>
                        </form>
                        @else
                        <span class="text-green-500 mr-3" title="Read"><i class="fa-solid fa-check"></i></span>
                        @endif
                        <button class="text-gray-400 hover:text-red-500 transition duration-200"><i class="fa-solid fa-trash"></i></button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
