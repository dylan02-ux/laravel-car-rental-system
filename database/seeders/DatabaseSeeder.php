<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Car;
use App\Models\Category;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Demo data for screenshots and local testing.
 * All people, emails and phone numbers below are fictional.
 *
 * Logins (password for every account: 1234)
 *   Admin:    admin@carrental.com
 *   Customer: sarah@example.com
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Lets us set created_at on bookings so the history looks realistic
        Model::unguard();

        $today = Carbon::today();

        // ------------------------------------------------------------------
        // Users
        // ------------------------------------------------------------------
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@carrental.com',
            'password' => Hash::make('1234'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // name, email, phone, address
        $people = [
            'sarah'   => ['Sarah Ahmed',   'sarah@example.com',         '+964 750 123 4567', 'Gulan St, Erbil'],
            'omar'    => ['Omar Khalid',   'omar.khalid@example.com',   '+964 751 234 5678', '100 Meter Rd, Erbil'],
            'lana'    => ['Lana Aziz',     'lana.aziz@example.com',     '+964 770 345 6789', 'Salim St, Sulaymaniyah'],
            'karwan'  => ['Karwan Hassan', 'karwan.hassan@example.com', '+964 750 456 7890', 'Ankawa, Erbil'],
            'noor'    => ['Noor Saleem',   'noor.saleem@example.com',   '+964 771 567 8901', 'Dream City, Erbil'],
            'daniel'  => ['Daniel Brooks', 'daniel.brooks@example.com', '+964 750 678 9012', 'English Village, Erbil'],
            'maria'   => ['Maria Lopez',   'maria.lopez@example.com',   '+964 751 789 0123', 'Italian Village, Erbil'],
        ];

        $customers = [];
        foreach ($people as $key => [$name, $email]) {
            $customers[$key] = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make('1234'),
                'role' => 'customer',
                'email_verified_at' => now(),
                'created_at' => $today->copy()->subDays(rand(50, 90)),
            ]);
        }

        // ------------------------------------------------------------------
        // Categories
        // ------------------------------------------------------------------
        $categoryIds = [];
        foreach ([
            ['name' => 'SUV', 'description' => 'Sport Utility Vehicles'],
            ['name' => 'Sedan', 'description' => 'Standard sedans for comfort'],
            ['name' => 'Sports', 'description' => 'High-performance sports cars'],
            ['name' => 'Luxury', 'description' => 'Premium luxury vehicles'],
        ] as $category) {
            $categoryIds[$category['name']] = Category::create($category)->id;
        }

        // ------------------------------------------------------------------
        // Cars (colors match the photos in storage/app/public/cars)
        // ------------------------------------------------------------------
        $carData = [
            'rav4' => [
                'category' => 'SUV', 'brand' => 'Toyota', 'model' => 'RAV4', 'year' => 2023,
                'color' => 'White', 'seats' => 5, 'daily_rate' => 75.00,
                'description' => 'Reliable and spacious SUV perfect for family trips.',
                'image' => 'cars/HngW2EW9llYv4fvMFf8xPtiDUHUWqMNGgoba0Q8A.jpg',
            ],
            'accord' => [
                'category' => 'Sedan', 'brand' => 'Honda', 'model' => 'Accord', 'year' => 2023,
                'color' => 'Gray', 'seats' => 5, 'daily_rate' => 60.00,
                'description' => 'Comfortable sedan with excellent fuel economy.',
                'image' => 'cars/WMprpZ7O1gjiva7Dl6dKYgUhOC2OgH3GWjKKxZNy.jpg',
            ],
            'm4' => [
                'category' => 'Sports', 'brand' => 'BMW', 'model' => 'M4', 'year' => 2023,
                'color' => 'Blue', 'seats' => 4, 'daily_rate' => 150.00,
                'description' => 'High-performance convertible for thrill seekers.',
                'image' => 'cars/5q7WPvgIBn1izQt8zRwAFElOvMYoeFp9xEk6j72F.jpg',
            ],
            'sclass' => [
                'category' => 'Luxury', 'brand' => 'Mercedes-Benz', 'model' => 'S-Class', 'year' => 2023,
                'color' => 'Black', 'seats' => 5, 'daily_rate' => 200.00,
                'description' => 'Ultimate luxury and comfort for business or special occasions.',
                'image' => 'cars/gR2RNMzJypn2pbaCphchI8rcdUVFKMZAQTM6BdQQ.jpg',
            ],
            'explorer' => [
                'category' => 'SUV', 'brand' => 'Ford', 'model' => 'Explorer', 'year' => 2023,
                'color' => 'White', 'seats' => 7, 'daily_rate' => 85.00,
                'description' => 'Spacious 7-seat SUV with third-row seating.',
                // Photo: Mr.choppers, CC BY-SA 3.0, via Wikimedia Commons (see IMAGE_CREDITS.md)
                'image' => 'cars/ford-explorer-white.jpg',
            ],
            'altima' => [
                'category' => 'Sedan', 'brand' => 'Nissan', 'model' => 'Altima', 'year' => 2023,
                'color' => 'White', 'seats' => 5, 'daily_rate' => 55.00,
                'description' => 'Fuel-efficient and reliable everyday sedan.',
                'image' => 'cars/CslGI1bvOox7zDZPDMPvwY89BfvmwlPLiy3pHfxT.jpg',
            ],
        ];

        $cars = [];
        foreach ($carData as $key => $car) {
            $category = $car['category'];
            unset($car['category']);
            $cars[$key] = Car::create($car + [
                'category_id' => $categoryIds[$category],
                'transmission' => 'automatic',
                'status' => 'available',
            ]);
        }

        // ------------------------------------------------------------------
        // Bookings: [customer key | null for walk-in, car, start offset, end offset, status, payment]
        // Offsets are days from today, so the data always looks current.
        // ------------------------------------------------------------------
        $bookings = [
            ['sarah',  'rav4',     -40, -35, 'completed', 'credit_card'],
            ['omar',   'm4',       -30, -28, 'completed', 'cash'],
            ['lana',   'accord',   -25, -20, 'completed', 'bank_transfer'],
            ['karwan', 'sclass',   -18, -15, 'completed', 'credit_card'],
            ['noor',   'altima',   -12, -10, 'rejected',  'cash'],
            [null,     'sclass',    -9,  -7, 'completed', 'cash'],          // walk-in, created by staff
            ['sarah',  'explorer',  -2,   4, 'approved',  'credit_card'],   // on the road now
            ['daniel', 'm4',        -1,   2, 'approved',  'credit_card'],   // on the road now
            ['karwan', 'accord',     2,   3, 'rejected',  'cash'],
            ['maria',  'rav4',       5,   9, 'pending',   'bank_transfer'],
            ['omar',   'altima',     7,  10, 'pending',   'cash'],
            ['lana',   'explorer',  12,  15, 'pending',   'credit_card'],
            ['sarah',  'm4',        14,  16, 'pending',   'credit_card'],
        ];

        $walkIn = ['Ahmed Rasul', 'ahmed.rasul@example.com', '+964 750 890 1234', 'Shorsh St, Erbil'];

        foreach ($bookings as [$who, $carKey, $startOffset, $endOffset, $status, $method]) {
            $car = $cars[$carKey];
            [$name, $email, $phone, $address] = $who ? $people[$who] : $walkIn;

            $start = $today->copy()->addDays($startOffset);
            $end = $today->copy()->addDays($endOffset);
            $days = $start->diffInDays($end);                 // nights, same rule as checkout
            $total = round($days * $car->daily_rate, 2);
            $createdAt = $start->copy()->subDays(rand(3, 10))->setTime(rand(9, 20), rand(0, 59));
            if ($createdAt->isFuture()) {
                $createdAt = now()->subHours(rand(2, 72));
            }

            $booking = Booking::create([
                'user_id' => $who ? $customers[$who]->id : $admin->id,
                'car_id' => $car->id,
                'customer_name' => $name,
                'customer_email' => $email,
                'customer_phone' => $phone,
                'customer_address' => $address,
                'start_date' => $start,
                'end_date' => $end,
                'total_days' => $days,
                'total_price' => $total,
                'status' => $status,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            Payment::create([
                'booking_id' => $booking->id,
                'amount' => $total,
                'payment_method' => $method,
                'status' => match ($status) {
                    'completed' => 'completed',
                    'approved' => $method === 'cash' ? 'pending' : 'completed',
                    'rejected' => 'failed',
                    default => 'pending',
                },
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            // Same rule as the admin "Approve" action: an approved rental marks the car as rented
            if ($status === 'approved') {
                $car->update(['status' => 'rented']);
            }
        }

        Model::reguard();
    }
}
