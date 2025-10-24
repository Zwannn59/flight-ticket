<?php
// app/Http/Controllers/PaymentController.php
namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function create(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        return view('payments.create', compact('booking'));
    }

    public function store(Request $request, Booking $booking)
    {
        $request->validate([
            'payment_method' => 'required|string|in:bank_transfer,credit_card,e_wallet',
        ]);

        $payment = Payment::create([
            'booking_id' => $booking->id,
            'method' => $request->payment_method, // Ganti dari $request->method
            'amount' => $booking->total_price,
            'status' => 'success',
            'paid_at' => now(),
        ]);

        $booking->update(['status' => 'paid']);

        return redirect()->route('bookings.show', $booking)
                        ->with('success', 'Pembayaran berhasil!');
    }
}