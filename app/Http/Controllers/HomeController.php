<?php
// app/Http/Controllers/HomeController.php
namespace App\Http\Controllers;

use App\Models\Flight;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Get featured flights (contoh: 6 penerbangan terdekat)
        $featuredFlights = Flight::where('departure_time', '>', now())
                                ->orderBy('departure_time')
                                ->take(6)
                                ->get();

        // Get popular destinations
        $popularDestinations = Flight::select('destination')
                                   ->where('departure_time', '>', now())
                                   ->groupBy('destination')
                                   ->take(6)
                                   ->get();

        return view('home', compact('featuredFlights', 'popularDestinations'));
    }
}