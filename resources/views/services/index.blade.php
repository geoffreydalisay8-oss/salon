<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Salon Management System') }}
        </h2>
    </x-slot>

    <link rel="stylesheet" href="{{ asset('css/service.css') }}">
    
    <div class="container py-6">
        <form action="/services/store" method="POST" class="product-form bg-white p-6 shadow rounded">
            @csrf
            
            <div class="form-group mb-4">
                <label for="name">Service Name:</label>
                <input type="text" id="service_name" name="service_name" class="w-full border-gray-300 rounded" required>
            </div>

            <div class="form-group mb-4">
                <label for="price">Price (₱):</label>
                <input type="number" step="0.01" id="price" name="price" class="w-full border-gray-300 rounded" required>
            </div>

            <div class="form-group mb-4">
                <label for="duration">Duration (Minutes):</label>
                <input type="number" id="duration" name="duration" class="w-full border-gray-300 rounded" required>
            </div>

            <div class="form-group mb-4">
                <label>Description:</label>
                <textarea name="description" class="w-full border-gray-300 rounded"></textarea>
            </div>

            <button type="submit" class="btn-submit bg-blue-600 text-white px-4 py-2 rounded">Add Service</button>
        </form>

        <hr class="my-8">

        <table class="product-table w-full bg-white shadow rounded overflow-hidden" border="1">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left">ID</th> 
                    <th class="p-3 text-left">Service Name</th>
                    <th class="p-3 text-left">Price</th>
                    <th class="p-3 text-left">Duration</th>
                    <th class="p-3 text-left">Description</th>
                    <th class="p-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($services as $serv)
                <tr class="border-b">
                    <td class="p-3">{{ $serv->id }}</td>
                    <td class="p-3">{{ $serv->service_name }}</td>
                    <td class="p-3">₱{{ number_format($serv->price, 2) }}</td>
                    <td class="p-3">{{ $serv->duration }} mins</td>
                    <td class="p-3">{{ $serv->description }}</td>
                    <td class="p-3 flex space-x-2">
                        <a href="/services/edit/{{ $serv->id }}" class="text-blue-600 hover:underline">Edit</a>

                        <form action="/services/delete/{{ $serv->id }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>