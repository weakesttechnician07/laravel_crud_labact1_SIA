<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Customer Details
        </h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow rounded-lg p-6">
            <div class="mb-4">
                <p class="text-sm text-gray-500">Name</p>
                <p class="text-gray-800">{{ $customer->name }}</p>
            </div>
            <div class="mb-4">
                <p class="text-sm text-gray-500">Gender</p>
                <p class="text-blue-600 capitalize">{{ $customer->gender }}</p>
            </div>
            <div class="mb-4">
                <p class="text-sm text-gray-500">Date of Birth</p>
                <p class="text-gray-800">{{ $customer->date_of_birth }}</p>
            </div>
            <div class="mb-6">
                <p class="text-sm text-gray-500">Address</p>
                <p class="text-gray-800">{{ $customer->address }}</p>
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('customers.edit', $customer) }}"
                   class="bg-gray-800 text-white px-4 py-2 rounded text-sm hover:bg-gray-700">EDIT</a>
                <a href="{{ route('customers.index') }}"
                   class="border px-4 py-2 rounded text-sm hover:bg-gray-100">BACK TO LIST</a>
            </div>
        </div>
    </div>
</x-app-layout>