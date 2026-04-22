<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/payment.css') }}">

 <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Salon Management System') }}
        </h2>
    </x-slot>

<div class="container">
    <h2>Payment Management</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Customer</th>
                <th>Service</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($payments as $payment)
            <tr>
                <td>{{ $payment->appointment->customer_name ?? 'N/A' }}</td>
                <td>{{ $payment->appointment->service->service_name ?? 'N/A' }}</td>
                <td>₱{{ number_format($payment->amount_paid, 2) }}</td>
                <td>
                    <span class="badge {{ $payment->status == 'Paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                        {{ $payment->status }}
                    </span>
                </td>
                <td>
                    @if($payment->status == 'Unpaid')
                        <form action="/payments/{{ $payment->id }}/pay" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-primary">Pay Now</button>
                        </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</x-app-layout>