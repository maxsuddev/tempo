@extends('admin.layouts.admin')
@section('title', 'Message Details')
@section('page_title', 'Message Details')
@section('content')
<div class="max-w-3xl">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-6">
        <div class="flex justify-between items-start">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">{{ $contact->subject }}</h2>
                <p class="text-sm text-gray-500 mt-1">Received {{ $contact->created_at->format('M d, Y \a\t h:i A') }}</p>
            </div>
            <div>
                @if($contact->status === 'read')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Read</span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Unread</span>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-2 gap-6 pt-4 border-t border-gray-200">
            <div>
                <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide">Name</label>
                <p class="mt-1 text-sm text-gray-900">{{ $contact->name }}</p>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide">Email</label>
                <p class="mt-1 text-sm text-gray-900"><a href="mailto:{{ $contact->email }}" class="text-blue-600 hover:underline">{{ $contact->email }}</a></p>
            </div>
            @if($contact->phone)
            <div>
                <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide">Phone</label>
                <p class="mt-1 text-sm text-gray-900">{{ $contact->phone }}</p>
            </div>
            @endif
        </div>

        <div class="pt-4 border-t border-gray-200">
            <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-2">Message</label>
            <div class="bg-gray-50 rounded-lg p-4 text-sm text-gray-800 leading-relaxed whitespace-pre-wrap">{{ $contact->message }}</div>
        </div>

        <div class="flex gap-3 pt-4 border-t border-gray-200">
            <a href="{{ route('admin.contacts.index') }}" class="px-6 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors text-sm font-medium">Back</a>
            <form method="POST" action="{{ route('admin.contacts.destroy', $contact->id) }}" onsubmit="return confirm('Delete this message?')">
                @csrf @method('DELETE')
                <button type="submit" class="px-6 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors text-sm font-medium">Delete</button>
            </form>
        </div>
    </div>
</div>
@endsection
