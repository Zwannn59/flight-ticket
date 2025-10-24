<?php
// app/Http/Controllers/FlightController.php
namespace App\Http\Controllers;

use App\Models\Flight;
use Illuminate\Http\Request;

class FlightController extends Controller
{
    public function index()
    {
        $flights = Flight::where('departure_time', '>', now())
                        ->orderBy('departure_time')
                        ->get();
        
        return view('flights.index', compact('flights'));
    }

    public function show(Flight $flight)
    {
        return view('flights.show', compact('flight'));
    }

    public function search(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'origin' => 'nullable|string|max:100',
            'destination' => 'nullable|string|max:100',
            'departure_date' => 'nullable|date|after_or_equal:today',
        ]);

        // Build query
        $query = Flight::where('departure_time', '>', now());

        if (!empty($validated['origin'])) {
            $query->where('origin', 'LIKE', "%{$validated['origin']}%");
        }

        if (!empty($validated['destination'])) {
            $query->where('destination', 'LIKE', "%{$validated['destination']}%");
        }

        if (!empty($validated['departure_date'])) {
            $query->whereDate('departure_time', '>=', $validated['departure_date']);
        }

        $flights = $query->orderBy('departure_time')->get();

        return view('flights.index', compact('flights'));
    }
}