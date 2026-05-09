@extends('admin.layouts.admin')
@section('title', 'Messages')
@section('page_title', 'Messages')
@section('content')
@if(session('success'))
    <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">{{ session('success') }}</div>
@endif
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead><tr class="text-left text-gray-500 border-b border-gray-200 bg-gray-50">
            <th class="px-6 py-3 font-medium">Name</th><th class="px-6 py-3 font-medium">Email</th><th class="px-6 py-3 font-medium">Subject</th><th class="px-6 py-3 font-medium">Status</th><th class="px-6 py-3 font-medium">Date</th><th class="px-6 py-3 font-medium"></th>
        </tr></thead>
        <tbody>
            @forelse($contacts as $contact)
            <tr class="border-b border-gray-100 hover:bg-gray-50">
                <td class="px-6 py-4 font-medium text-gray-900">{{ $contact->name }}</td>
                <td class="px-6 py-4 text-gray-500">{{ $contact->email }}</td>
                <td class="px-6 py-4 text-gray-500">{{ $contact->subject }}</td>
                <td class="px-6 py-4">
                    @if($contact->status === 'read')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Read</span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Unread</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-gray-500">{{ $contact->created_at->format('M d, Y') }}</td>
                <td class="px-6 py-4 text-right space-x-2">
                    <a href="{{ route('admin.contacts.show', $contact->id) }}" class="text-blue-600 hover:underline text-sm">View</a>
                    <form method="POST" action="{{ route('admin.contacts.destroy', $contact->id) }}" class="inline" onsubmit="return confirm('Delete this message?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline text-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">No messages yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $contacts->links() }}</div>
@endsection
