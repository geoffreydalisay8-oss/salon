<?php

    namespace App\Http\Controllers;
    use Illuminate\Http\Request;
    use App\Models\Appointment;
    use App\Models\Service;
    use App\Models\Payment;

    class AppointmentController extends Controller
    {
        public function index()
        {
            $appointments = Appointment::with('service')->latest()->get();
            return view('appointments.index', [
                'appointments' => $appointments
            ]);
        }

        public function create()
        {
            $services = Service::all();
            return view('appointments.create', [
                'services' => $services
            ]);
        }

        public function store(Request $request)
        {
            $request->validate([
                'service_id' => 'required',
                'customer_name' => 'required',
                'customer_phone' => 'required',
                'schedule_at' => 'required', // Matches the fixed HTML name
            ]);

            $service = Service::findOrFail($request->service_id);

            // 1. Create Appointment
            $appt = Appointment::create([
                'service_id' => $request->service_id,
                'customer_name' => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'schedule_at' => $request->schedule_at,
                'total_price' => $service->price,
            ]);

            // 2. Create Payment Record automatically
            Payment::create([
                'appointment_id' => $appt->id,
                'amount_paid'    => $service->price,
                'status'         => 'Unpaid',
            ]);

            return redirect('/appointments')->with('success', 'Booking saved and payment pending!');
        }
    }