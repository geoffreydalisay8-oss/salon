<x-app-layout>

<div class="container">
    <h2>Create New Appointment</h2>
    <form action="/appointments/save" method="POST">
        @csrf
        <div class="mb-3">
            <label>Customer Name</label>
            <input type="text" name="customer_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Phone Number</label>
            <input type="text" name="customer_phone" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Service</label>
            <select name="service_id" class="form-control" required>
                <option value="" disabled selected>-- Select a Service --</option>
                @foreach($services as $service)
                    <option value="{{ $service->id }}">{{ $service->service_name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Appointment Date & Time</label>
            <input type="datetime-local" name="schedule_at" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Save Booking</button>
        <a href="/appointments" class="btn btn-secondary">Cancel</a>
    </form>
</div>

</x-app-layout>