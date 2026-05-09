@extends('admin.layouts.admin')
@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center">
            <div class="p-3 rounded-lg bg-blue-100 text-blue-600"><svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" /></svg></div>
            <div class="ml-4"><p class="text-sm text-gray-500">Services</p><p class="text-2xl font-bold text-gray-900">{{ $stats['services'] }}</p></div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center">
            <div class="p-3 rounded-lg bg-green-100 text-green-600"><svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg></div>
            <div class="ml-4"><p class="text-sm text-gray-500">Projects</p><p class="text-2xl font-bold text-gray-900">{{ $stats['projects'] }}</p></div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center">
            <div class="p-3 rounded-lg bg-purple-100 text-purple-600"><svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" /></svg></div>
            <div class="ml-4"><p class="text-sm text-gray-500">Blog Posts</p><p class="text-2xl font-bold text-gray-900">{{ $stats['posts'] }}</p></div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center">
            <div class="p-3 rounded-lg bg-yellow-100 text-yellow-600"><svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg></div>
            <div class="ml-4"><p class="text-sm text-gray-500">Messages</p><p class="text-2xl font-bold text-gray-900">{{ $stats['messages'] }}</p></div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center">
            <div class="p-3 rounded-lg bg-red-100 text-red-600"><svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" /></svg></div>
            <div class="ml-4"><p class="text-sm text-gray-500">Unread</p><p class="text-2xl font-bold text-red-600">{{ $stats['unread_messages'] }}</p></div>
        </div>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <h2 class="text-lg font-semibold text-gray-900 mb-4">Recent Messages</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead><tr class="text-left text-gray-500 border-b border-gray-200">
                <th class="pb-3 font-medium">Name</th><th class="pb-3 font-medium">Subject</th><th class="pb-3 font-medium">Date</th><th class="pb-3 font-medium">Status</th><th class="pb-3 font-medium"></th>
            </tr></thead>
            <tbody>
                @forelse($recentMessages as $msg)
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="py-3">{{ $msg->name }}</td>
                    <td class="py-3">{{ $msg->subject }}</td>
                    <td class="py-3 text-gray-500">{{ $msg->created_at->format('M d, Y') }}</td>
                    <td class="py-3">
                        @if($msg->status === 'unread')
                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">Unread</span>
                        @else
                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">Read</span>
                        @endif
                    </td>
                    <td class="py-3"><a href="{{ route('admin.contacts.show', $msg->id) }}" class="text-[var(--color-primary)] hover:underline">View</a></td>
                </tr>
                @empty
                <tr><td colspan="5" class="py-8 text-center text-gray-500">No messages yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
