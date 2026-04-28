
    <link rel="stylesheet" href="{{ asset('css/create.css') }}">

    <div class="container">
        <div class="product-card">
            <h2>Create New Appointment</h2>
            
            <form action="/appointments/save" method="POST" class="product-form">
                @csrf
                
                <div class="form-group">
                    <label>Customer Name</label>
                    <input type="text" name="customer_name" required>
                </div>

                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text" name="customer_phone" required>
                </div>

                <div class="form-group">
                    <label>Service</label>
                    <select name="service_id" class="custom-select-style" required>
                        <option value="" disabled selected>-- Select a Service --</option>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}">{{ $service->service_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Appointment Date & Time</label>
                    <input type="datetime-local" name="schedule_at" class="custom-datetime" required>
                </div>

                <div style="margin-top: 20px;">
                    <button type="submit" class="btn-save">Save Booking</button>
                    <span class="back-link" style="margin-left: 15px;">
                    <a href="/appointments" class="btn-cancel">Cancel</a>
                    </span>
                </div>
            </form>
        </div>
    </div>
