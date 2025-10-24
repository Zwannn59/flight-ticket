<?php
// app/Http/Controllers/BookingController.php
namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Flight;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Auth::user()->bookings()->with('flight')->latest()->get();
        return view('bookings.index', compact('bookings'));
    }

    public function create(Flight $flight)
    {
        return view('bookings.create', compact('flight'));
    }

    public function store(Request $request, Flight $flight)
    {
        // Check available seats
        if ($flight->available_seats < 1) {
            return back()->with('error', 'Kursi tidak tersedia.');
        }

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'flight_id' => $flight->id,
            'total_price' => $flight->price,
            'status' => 'pending',
        ]);

        // Update available seats
        $flight->decrement('available_seats');

        return redirect()->route('bookings.show', $booking);
    }

    public function show(Booking $booking)
    {
        if ($booking->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }

        return view('bookings.show', compact('booking'));
    }

    public function cancel(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        $booking->update(['status' => 'cancelled']);
        
        // Return seat to flight
        $booking->flight->increment('available_seats');

        return redirect()->route('bookings.index')->with('success', 'Pesanan berhasil dibatalkan.');
    }
}