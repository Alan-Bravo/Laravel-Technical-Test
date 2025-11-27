@php
    use Illuminate\Support\Facades\Storage;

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
                    {{ $ticket->title }}
                </h2>
                <p class="text-sm text-gray-500">
                    {{ __('Ticket #:number', ['number' => $ticket->id]) }}
                </p>
            </div>
            <a href="{{ route('tickets.index') }}" class="text-sm text-indigo-600 hover:text-indigo-500">{{ __('Back to list') }}</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto space-y-6 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-md bg-red-50 p-4 text-sm text-red-800">
                    <ul class="list-disc space-y-1 pl-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6 space-y-2">
                    <div class="flex flex-wrap gap-3 text-sm text-gray-700">
                        <span><strong>{{ __('Type:') }}</strong> {{ $ticket->ticket_type }}</span>
                        <span><strong>{{ __('Transport:') }}</strong> {{ ucfirst($ticket->transport_mode) }}</span>
                        <span><strong>{{ __('Product:') }}</strong> {{ $ticket->product }}</span>
                        <span><strong>{{ __('Origin:') }}</strong> {{ $ticket->country_origin }}</span>
                        <span><strong>{{ __('Destination:') }}</strong> {{ $ticket->country_destination }}</span>
                    </div>
                    <div class="flex flex-wrap items-center gap-3 text-sm text-gray-700">
                        <span><strong>{{ __('User:') }}</strong> {{ $ticket->user->name }}</span>
                        <span><strong>{{ __('Agent:') }}</strong> {{ $ticket->agent?->name ?? __('Unassigned') }}</span>
                        <span>
                            <strong>{{ __('Status:') }}</strong>
                            <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $statusClasses[$ticket->status] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ __($ticket->status) }}
                            </span>
                        </span>
                    </div>
                </div>
            </div>

            @if(auth()->user()->isAgent())
                <div class="bg-white shadow sm:rounded-lg">
                    <div class="px-4 py-5 sm:p-6 space-y-4">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('Agent actions') }}</h3>
                        @if(!$ticket->agent_id)
                            <form method="POST" action="{{ route('tickets.assign', $ticket) }}">
                                @csrf
                                <x-primary-button>{{ __('Take ticket') }}</x-primary-button>
                            </form>
                        @elseif($ticket->agent_id === auth()->id())
                            <div class="grid gap-4 md:grid-cols-2">
                                <form method="POST" action="{{ route('tickets.status', $ticket) }}" class="space-y-3">
                                    @csrf
                                    <div>
                                        <x-input-label for="status" :value="__('Update status')" />
                                        <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                            @foreach($statuses as $status)
                                                <option value="{{ $status }}" @selected($ticket->status === $status)>{{ __($status) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <x-primary-button>{{ __('Save status') }}</x-primary-button>
                                </form>

                                <form method="POST" action="{{ route('tickets.requests.store', $ticket) }}" class="space-y-3">
                                    @csrf
                                    <div>
                                        <x-input-label for="description" :value="__('Request document')" />
                                        <x-text-input id="description" name="description" type="text" class="mt-1 block w-full"
                                                      placeholder="{{ __('e.g. Commercial invoice') }}" required />
                                    </div>
                                    <x-primary-button>{{ __('Request') }}</x-primary-button>
                                </form>
                            </div>
                        @else
                            <p class="text-sm text-gray-600">{{ __('Only the assigned agent can perform actions.') }}</p>
                        @endif
                    </div>
                </div>
            @endif

            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6 space-y-4">
                    <h3 class="text-lg font-medium text-gray-900">{{ __('Document requests') }}</h3>
                    <ul class="space-y-3">
                        @forelse($ticket->documentRequests as $requestItem)
                            <li class="flex flex-wrap items-center justify-between rounded-md border border-gray-100 p-3 text-sm text-gray-700">
                                <div>
                                    <p class="font-medium">{{ $requestItem->description }}</p>
                                    <p class="text-xs text-gray-500">
                                        {{ __('Agent: :name', ['name' => $requestItem->agent->name]) }}
                                    </p>
                                </div>
                                <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $requestItem->is_completed ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                    {{ $requestItem->is_completed ? __('Completed') : __('Pending') }}
                                </span>
                            </li>
                        @empty
                            <li class="text-sm text-gray-500">{{ __('No document requests yet.') }}</li>
                        @endforelse
                    </ul>
                </div>
            </div>

            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6 space-y-4">
                    <h3 class="text-lg font-medium text-gray-900">{{ __('Documents') }}</h3>
                    <ul class="space-y-3 text-sm text-gray-700">
                        @forelse($ticket->documents as $document)
                            <li class="flex flex-wrap items-center justify-between rounded-md border border-gray-100 p-3">
                                <div>
                                    <p class="font-medium">{{ $document->original_name }}</p>
                                    <p class="text-xs text-gray-500">
                                        {{ __('By :user • :date', ['user' => $document->uploader->name, 'date' => $document->created_at->format('d/m H:i')]) }}
                                    </p>
                                </div>
                                <a href="{{ Storage::disk($document->disk)->url($document->storagePath()) }}"
                                   target="_blank"
                                   class="text-indigo-600 hover:text-indigo-500">
                                    {{ __('Download') }}
                                </a>
                            </li>
                        @empty
                            <li class="text-sm text-gray-500">{{ __('No documents uploaded.') }}</li>
                        @endforelse
                    </ul>
                </div>
            </div>

            @if(auth()->user()->id === $ticket->user_id)
                <div class="bg-white shadow sm:rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('Upload document') }}</h3>
                        <form method="POST" action="{{ route('tickets.documents.store', $ticket) }}" class="mt-4 space-y-4" enctype="multipart/form-data">
                            @csrf
                            <div>
                                <x-input-label for="document" :value="__('File')" />
                                <input id="document" name="document" type="file"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                <x-input-error :messages="$errors->get('document')" class="mt-2" />
                            </div>
                            @if($ticket->documentRequests->where('is_completed', false)->isNotEmpty())
                                <div>
                                    <x-input-label for="document_request_id" :value="__('Responding to request')" />
                                    <select id="document_request_id" name="document_request_id"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">{{ __('General upload') }}</option>
                                        @foreach($ticket->documentRequests->where('is_completed', false) as $requestItem)
                                            <option value="{{ $requestItem->id }}">{{ $requestItem->description }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif
                            <x-primary-button>{{ __('Upload') }}</x-primary-button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

