


<link rel="stylesheet" href="{{ asset('css/edit.css') }}">
<div class="container">
    <div class="service-card">
        <h1>Edit Service Details</h1>

        <form action="/services/update/{{ $serv->id }}" method="POST" class="service-form">
            @csrf
            <div class="form-group">
                <label>Service Name:</label>
                <input type="text" name="service_name" value="{{ $serv->service_name }}" required>
            </div>

            <div class="form-group">
                <label>Price:</label>
                <input type="number" step="0.01" name="price" value="{{ $serv->price }}" required>
            </div>

            <div class="form-group">
                <label for="duration">Duration:</label>
                <select name="duration" id="duration" class="w-full border-gray-300 rounded" required>
                    <option value="" disabled selected>Select duration</option>
                    <option value="15">15 mins</option>
                    <option value="30">30 mins</option>
                    <option value="45">45 mins</option>
                    <option value="60">1 hour</option>
                    <option value="90">1.5 hours</option>
                    <option value="120">2 hours</option>
                    <option value="180">3 hours</option>
                </select>
            </div>
                <div class="form-group">
                <div class="form-group">
            <label>Description:</label>
            <textarea name="description" rows="4">{{ $serv->description }}</textarea>

            <button type="submit" class="btn-save">Update Services</button>
        </form>

        <hr class="separator">

        <div class="back-link">
            <a href="/services">Back to Management</a>
        </div>
    </div>
</div>

