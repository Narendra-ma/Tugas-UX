<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Support\Facades\Gate;

class AgreementController extends Controller
{
    public function template()
    {
        return view('agreements.template', ['booking' => null]);
    }

    public function show(Booking $booking)
    {
        Gate::authorize('view', $booking);
        $booking->load('user', 'slot.garage.owner');

        return view('agreements.template', compact('booking'));
    }
}
