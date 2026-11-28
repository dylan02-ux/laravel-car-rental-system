<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function checkout(Car $car)
    {
        return view('customer.bookings.create', compact('car'));
    }

    public function storePublic(Request $request, Car $car)
    {
        $validated = $request->validate([
            'customer_name'     => 'required|string|max:255',
            'customer_email'    => 'required|email|max:255',
            'customer_phone'    => 'required|string|max:50',
            'start_date'     => 'required|date|after_or_equal:today',
            'end_date'       => 'required|date|after:start_date',
            'payment_method' => 'required|in:credit_card,cash,bank_transfer',
        ], [
            'end_date.after' => 'The end date must be after the start date.',
        ]);

        // Count nights between the dates: Dec 1 -> Dec 4 = 3 days (end is always after start)
        $totalDays = Carbon::parse($validated['start_date'])->startOfDay()
            ->diffInDays(Carbon::parse($validated['end_date'])->startOfDay());
        $totalPrice = round($totalDays * $car->daily_rate, 2);

        $booking = Booking::create([
            'user_id'     => auth()->id(),
            'car_id'      => $car->id,
            'customer_name'  => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'customer_email' => $validated['customer_email'],
            'start_date'  => $validated['start_date'],
            'end_date'    => $validated['end_date'],
            'total_days'  => $totalDays,
            'total_price' => $totalPrice,
            'status'      => 'pending',
        ]);

        Payment::create([
            'booking_id'     => $booking->id,
            'amount'         => $totalPrice,
            'payment_method' => $validated['payment_method'],
            'status'         => 'pending',
        ]);

        return redirect()->route('home')
            ->with('success', 'Booking request submitted! Our team will contact you shortly to confirm.');
    }
}