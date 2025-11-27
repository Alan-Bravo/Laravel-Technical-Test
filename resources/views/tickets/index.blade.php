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
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Tickets') }}
            </h2>
            @if($user->isCustomer())
                <a href="{{ route('tickets.create') }}"
                   class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-black shadow-sm hover:bg-indigo-500">
                    {{ __('New ticket') }}
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead>
                            <tr class="text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                <th class="px-3 py-2">#</th>
                                <th class="px-3 py-2">{{ __('Title') }}</th>
                                <th class="px-3 py-2">{{ __('Owner') }}</th>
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
                                    <td class="px-3 py-2">{{ $ticket->user->name }}</td>
                                    <td class="px-3 py-2">
                                        <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $statusClasses[$ticket->status] ?? 'bg-gray-100 text-gray-700' }}">
                                            {{ __($ticket->status) }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2">{{ $ticket->agent?->name ?? __('Unassigned') }}</td>
                                    <td class="px-3 py-2 text-right">
                                        <a href="{{ route('tickets.show', $ticket) }}" class="text-indigo-600 hover:text-indigo-500">
                                            {{ __('View') }}
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-3 py-6 text-center text-gray-500">
                                        {{ __('No tickets to display.') }}
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-6">
                        {{ $tickets->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

