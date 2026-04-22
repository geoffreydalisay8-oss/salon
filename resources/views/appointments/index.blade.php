<x-app-layout>
<link rel="stylesheet" href="{{ asset('css/appointment.css') }}">

 <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Salon Management System') }}
        </h2>
    </x-slot>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Appointment Schedule</h2>
            <p class="text-muted">Manage your daily bookings and customer sessions.</p>
        </div>
        <a href="/appointments/create" class="btn btn-primary">Add New Booking</a>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead class="table-dark">
                <tr>
                    <th>Customer Name</th>
                    <th>Contact</th>
                    <th>Service Type</th>
                    <th>Scheduled Date & Time</th>
                    <th class="text-center">Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach($appointments as $appt)
                <tr>
                    <td><strong>{{ $appt->customer_name }}</strong></td>
                    <td>{{ $appt->customer_phone }}</td>
                    <td>
                        <span class="badge bg-info text-dark">
                            {{ $appt->service->service_name ?? 'N/A' }}
                        </span>
                    </td>
                    <td>{{ \Carbon\Carbon::parse($appt->schedule_at)->format('M d, Y - h:i A') }}</td>
                    <td class="text-center">
                        <span class="fw-bold">₱{{ number_format($appt->total_price, 2) }}</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
</x-app-layout>