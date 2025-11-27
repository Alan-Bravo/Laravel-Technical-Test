@php
    $statusClasses = [
        'new' => 'bg-blue-100 text-blue-800',
        'in_progress' => 'bg-yellow-100 text-yellow-800',
        'completed' => 'bg-green-100 text-green-800',
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Ticket dashboard') }}
                </h2>
                <p class="text-sm text-gray-500">
                    {{ __('Logged in as') }} {{ $user->name }} ({{ $user->role }})
                </p>
            </div>
            @if($user->isCustomer())
                <a href="{{ route('tickets.create') }}"
                   class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
                    {{ __('New ticket') }}
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto space-y-6 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('Latest notifications') }}</h3>
                        <form method="POST" action="{{ route('notifications.read') }}">
                            @csrf
                            <button type="submit" class="text-sm text-indigo-600 hover:text-indigo-500">
                                {{ __('Mark as read') }}
                            </button>
                        </form>
                    </div>
                    <ul class="mt-4 space-y-2 text-sm text-gray-700">
                        @forelse($notifications as $notification)
                            <li class="flex items-start justify-between rounded-md border border-gray-100 p-3">
                                <span>{{ $notification->message }}</span>
                                <span class="text-xs text-gray-400">
                                    {{ $notification->created_at->diffForHumans() }}
                                </span>
                            </li>
                        @empty
                            <li class="text-gray-500">{{ __('No notifications yet.') }}</li>
                        @endforelse
                    </ul>
                </div>
            </div>

            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg font-medium text-gray-900">{{ __('Tickets') }}</h3>
                    <div class="mt-4 overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead>
                            <tr class="text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                <th class="px-3 py-2">#</th>
                                <th class="px-3 py-2">{{ __('Title') }}</th>
                                <th class="px-3 py-2">{{ __('Type') }}</th>
                                <th class="px-3 py-2">{{ __('Transport') }}</th>
                                <th class="px-3 py-2">{{ __('Status') }}</th>
                                <th class="px-3 py-2">{{ __('Agent') }}</th>
                                <th class="px-3 py-2"></th>
                            </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                            @forelse($tickets as $ticket)
                                <tr>
                                    <td class="px-3 py-2">{{ $ticket->id }}</td>
                                    <td class="px-3 py-2">{{ $ticket->title }}</td>
                                    <td class="px-3 py-2">{{ $ticket->ticket_type }}</td>
                                    <td class="px-3 py-2 capitalize">{{ $ticket->transport_mode }}</td>
                                    <td class="px-3 py-2">
                                        <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $statusClasses[$ticket->status] ?? 'bg-gray-100 text-gray-700' }}">
                                            {{ __($ticket->status) }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2">{{ $ticket->agent?->name ?? __('Unassigned') }}</td>
                                    <td class="px-3 py-2 text-right">
                                        <a href="{{ route('tickets.show', $ticket) }}"
                                           class="text-indigo-600 hover:text-indigo-500">
                                            {{ __('View') }}
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-3 py-6 text-center text-gray-500">
                                        {{ __('No tickets yet.') }}
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
