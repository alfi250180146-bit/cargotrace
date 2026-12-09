<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit shipment') }} — {{ $shipment->shipment_number }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                @include('shipments._form', [
                    'action' => route('shipments.update', $shipment),
                    'method' => 'PUT',
                    'submit' => 'Update shipment',
                    'shipment' => $shipment,
                ])
            </div>
        </div>
    </div>
</x-app-layout>