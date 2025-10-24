<?php
// app/Http/Controllers/AdminController.php
namespace App\Http\Controllers;

use App\Models\Flight;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_flights' => Flight::count(),
            'total_bookings' => Booking::count(),
            'total_users' => User::count(),
            'total_revenue' => Payment::where('status', 'success')->sum('amount'),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'recent_bookings' => Booking::with(['user', 'flight'])->latest()->take(5)->get(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function flights()
    {
        $flights = Flight::latest()->get();
        return view('admin.flights.index', compact('flights'));
    }

    public function createFlight()
    {
        return view('admin.flights.create');
    }

    public function storeFlight(Request $request)
    {
        $request->validate([
            'airline' => 'required|string|max:100',
            'origin' => 'required|string|max:100',
            'destination' => 'required|string|max:100',
            'departure_time' => 'required|date',
            'arrival_time' => 'required|date|after:departure_time',
            'price' => 'required|numeric|min:0',
            'available_seats' => 'required|integer|min:1',
        ]);

        Flight::create($request->all());

        return redirect()->route('admin.flights')->with('success', 'Penerbangan berhasil ditambahkan.');
    }

    public function editFlight(Flight $flight)
    {
        return view('admin.flights.edit', compact('flight'));
    }

    public function updateFlight(Request $request, Flight $flight)
    {
        $request->validate([
            'airline' => 'required|string|max:100',
            'origin' => 'required|string|max:100',
            'destination' => 'required|string|max:100',
            'departure_time' => 'required|date',
            'arrival_time' => 'required|date|after:departure_time',
            'price' => 'required|numeric|min:0',
            'available_seats' => 'required|integer|min:0',
        ]);

        $flight->update($request->all());

        return redirect()->route('admin.flights')->with('success', 'Penerbangan berhasil diperbarui.');
    }

    public function destroyFlight(Flight $flight)
    {
        $flight->delete();
        return redirect()->route('admin.flights')->with('success', 'Penerbangan berhasil dihapus.');
    }

    public function bookings()
    {
        $bookings = Booking::with(['user', 'flight', 'payment'])->latest()->get();
        return view('admin.bookings.index', compact('bookings'));
    }

    public function payments()
    {
        $payments = Payment::with('booking.user', 'booking.flight')->latest()->get();
        return view('admin.payments.index', compact('payments'));
    }

    public function users()
    {
        $users = User::latest()->get();
        return view('admin.users.index', compact('users'));
    }
}