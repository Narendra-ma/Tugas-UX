<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Garage;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class GarageController extends Controller
{
    public function index(Request $request)
    {
        // halaman pertama untuk tamu adalah login
        if (! $request->user()) {
            return redirect()->route('login');
        }

        // pemilik tidak menyewa garasi, jadi beranda baginya adalah ringkasan
        if ($request->user()->isOwner()) {
            return redirect()->route('owner.dashboard');
        }

        $dates = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $start = $dates['start_date'] ?? today()->toDateString();
        $end = $dates['end_date'] ?? $start;
        $garage = $this->garageWithSlots($start, $end);

        return view('garages.landing', compact('garage', 'start', 'end'));
    }

    // satu isian tanggal: mulai + lama sewa, tanggal selesai dihitung di sini
    public function apply(Request $request, BookingService $bookings)
    {
        $data = $request->validate([
            'start_date' => ['nullable', 'date'],
            'period' => ['nullable', Rule::in(array_keys(Booking::PERIODS))],
            'qty' => ['nullable', 'integer', 'min:1', 'max:24'],
        ]);

        $start = Carbon::parse($data['start_date'] ?? today())->max(today())->toDateString();
        $period = $data['period'] ?? 'monthly';
        $qty = $data['qty'] ?? 1;
        $days = ['daily' => 1, 'weekly' => 7, 'monthly' => 30][$period] * $qty;
        $end = Carbon::parse($start)->addDays($days - 1)->toDateString();

        $garage = $this->garageWithSlots($start, $end);
        $total = $bookings->total($garage, $period, $start, $end);
        $discount = $bookings->discountPercentFor($period);

        return view('garages.apply', compact('garage', 'start', 'end', 'period', 'qty', 'days', 'total', 'discount'));
    }

    public function howto()
    {
        return view('garages.howto');
    }

    private function garageWithSlots(string $start, string $end): Garage
    {
        $garage = Garage::active()->with('owner')->oldest('id')->firstOrFail();

        return $garage->load(['slots' => fn ($q) => $q->where('is_active', true)->orderBy('code')
            ->with(['bookings' => fn ($b) => $b->blocking()->overlapping($start, $end)])]);
    }

    public function show(Request $request, Garage $garage)
    {
        abort_unless($garage->is_active, 404);

        $dates = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $start = $dates['start_date'] ?? today()->toDateString();
        $end = $dates['end_date'] ?? $start;

        $garage->load('owner');
        $garage->load(['slots' => fn ($q) => $q->where('is_active', true)->orderBy('code')
            ->with(['bookings' => fn ($b) => $b->blocking()->overlapping($start, $end)])]);

        return view('garages.show', compact('garage', 'start', 'end'));
    }
}
