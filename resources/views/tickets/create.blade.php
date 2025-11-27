<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create ticket') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <form method="POST" action="{{ route('tickets.store') }}" class="space-y-4">
                        @csrf
                        <div>
                            <x-input-label for="title" :value="__('Ticket title')" />
                            <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
                                          :value="old('title')" required autofocus />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        <div class="grid gap-4 md:grid-cols-2">
                            <div>
                                <x-input-label for="ticket_type" :value="__('Ticket type')" />
                                <select id="ticket_type" name="ticket_type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                    <option value="">{{ __('Select...') }}</option>
                                    @foreach($types as $type)
                                        <option value="{{ $type }}" @selected(old('ticket_type') === $type)>{{ $type }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('ticket_type')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="transport_mode" :value="__('Transport mode')" />
                                <select id="transport_mode" name="transport_mode" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                    <option value="">{{ __('Select...') }}</option>
                                    @foreach($transports as $transport)
                                        <option value="{{ $transport }}" @selected(old('transport_mode') === $transport)>{{ ucfirst($transport) }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('transport_mode')" class="mt-2" />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="product" :value="__('Product')" />
                            <x-text-input id="product" name="product" type="text" class="mt-1 block w-full"
                                          :value="old('product')" required />
                            <x-input-error :messages="$errors->get('product')" class="mt-2" />
                        </div>

                        <div class="grid gap-4 md:grid-cols-2">
                            <div>
                                <x-input-label for="country_origin" :value="__('Origin country')" />
                                <x-text-input id="country_origin" name="country_origin" type="text" class="mt-1 block w-full"
                                              :value="old('country_origin')" required />
                                <x-input-error :messages="$errors->get('country_origin')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="country_destination" :value="__('Destination country')" />
                                <x-text-input id="country_destination" name="country_destination" type="text"
                                              class="mt-1 block w-full" :value="old('country_destination')" required />
                                <x-input-error :messages="$errors->get('country_destination')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex justify-end pt-4">
                            <x-primary-button>
                                {{ __('Create ticket') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

