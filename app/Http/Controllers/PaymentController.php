<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('appointment.service')->latest()->get();
        return view('payments.index', [
            'payments' => $payments
        ]);
    }

public function update(Request $request, $id)
{
    $payment = Payment::findOrFail($id);

    $payment->update([
        'status' => 'Paid',
    ]);


    return redirect('/payments')->with('success', 'Payment successful!');
}
}