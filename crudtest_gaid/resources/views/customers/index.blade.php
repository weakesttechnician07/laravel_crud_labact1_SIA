<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Customers
        </h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow rounded-lg p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">Customer List</h3>
                <a href="{{ route('customers.create') }}"
                   class="bg-gray-800 text-white px-4 py-2 rounded text-sm hover:bg-gray-700">
                    ADD CUSTOMER
                </a>
            </div>

            @if(session('success'))
                <div class="mb-4 text-green-600 text-sm">{{ session('success') }}</div>
            @endif

            <table class="w-full text-sm text-left">
                <thead class="text-xs text-gray-500 uppercase border-b">
                    <tr>
                        <th class="py-2">Name</th>
                        <th class="py-2">Gender</th>
                        <th class="py-2">Date of Birth</th>
                        <th class="py-2">Address</th>
                        <th class="py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($customers as $customer)
                    <tr class="border-b">
                        <td class="py-2">{{ $customer->name }}</td>
                        <td class="py-2">{{ $customer->gender }}</td>
                        <td class="py-2">{{ $customer->date_of_birth }}</td>
                        <td class="py-2">{{ $customer->address }}</td>
                        <td class="py-2 flex gap-2">
                            <a href="{{ route('customers.show', $customer) }}"
                               class="border border-gray-400 text-gray-700 px-2 py-1 rounded text-xs hover:bg-gray-100">VIEW</a>
                            <a href="{{ route('customers.edit', $customer) }}"
                               class="bg-blue-600 text-white px-2 py-1 rounded text-xs hover:bg-blue-500">EDIT</a>
                            <form action="{{ route('customers.destroy', $customer) }}" method="POST"
                                  onsubmit="return confirm('Delete this customer?')">
                                @csrf
                                @method('DELETE')
                                <button class="bg-red-600 text-white px-2 py-1 rounded text-xs hover:bg-red-500">
                                    DELETE
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>