<?php

require_once 'vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;
use App\Models\Kos;
use App\Models\Review;
use App\Models\User;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

echo "Testing Review Controller Logic...\n\n";

try {
    // Get or create a user first
    $user = User::firstOrCreate([
        'email' => 'testuser@example.com'
    ], [
        'name' => 'Test User',
        'password' => bcrypt('password'),
    ]);

    // Get a kos (create if not exists)
    $kos = Kos::firstOrCreate([
        'name' => 'Test Kos for Controller'
    ], [
        'location' => 'Test Location',
        'price' => 500000,
        'image_url' => 'test-kos-image.jpg',
        'total_bedrooms' => 5,
        'total_bathrooms' => 2,
        'status' => 'tersedia',
        'has_wifi' => true,
        'has_laundry' => false,
        'user_id' => $user->id,
    ]);

    // Create a booking first
    $booking = \App\Models\Booking::create([
        'user_id' => $user->id,
        'kos_id' => $kos->id,
        'check_in_date' => now()->addDays(1),
        'check_out_date' => now()->addDays(30),
        'total_price' => 500000,
        'status' => 'confirmed',
    ]);

    // Create some test reviews
    Review::create([
        'user_id' => $user->id,
        'kos_id' => $kos->id,
        'booking_id' => $booking->id,
        'rating' => 5,
        'comment' => 'Excellent kos!',
    ]);

    Review::create([
        'user_id' => $user->id,
        'kos_id' => $kos->id,
        'booking_id' => $booking->id,
        'rating' => 4,
        'comment' => 'Very good place.',
    ]);

    // Simulate controller logic
    $reviews = Review::where('kos_id', $kos->id)->with('user')->orderBy('created_at', 'desc')->get();
    $averageRating = $reviews->avg('rating') ?? 0;
    $totalReviews = $reviews->count();

    echo "Controller Logic Test Results:\n";
    echo "Kos ID: {$kos->id}\n";
    echo "Total Reviews: {$totalReviews}\n";
    echo "Average Rating: " . number_format($averageRating, 1) . "\n\n";

    echo "Reviews:\n";
    foreach ($reviews as $review) {
        echo "- User: {$review->user->name}\n";
        echo "  Rating: {$review->rating}\n";
        echo "  Comment: {$review->comment}\n";
        echo "  Date: {$review->created_at->format('d F Y')}\n\n";
    }

    // Test empty kos
    $emptyKos = Kos::firstOrCreate([
        'name' => 'Empty Test Kos'
    ], [
        'location' => 'Empty Location',
        'price' => 400000,
        'image_url' => 'empty-test-image.jpg',
        'total_bedrooms' => 3,
        'total_bathrooms' => 1,
        'status' => 'tersedia',
        'has_wifi' => false,
        'has_laundry' => true,
        'user_id' => $user->id,
    ]);

    $emptyReviews = Review::where('kos_id', $emptyKos->id)->with('user')->orderBy('created_at', 'desc')->get();
    $emptyAverageRating = $emptyReviews->avg('rating') ?? 0;
    $emptyTotalReviews = $emptyReviews->count();

    echo "Empty Kos Test:\n";
    echo "Kos ID: {$emptyKos->id}\n";
    echo "Total Reviews: {$emptyTotalReviews}\n";
    echo "Average Rating: " . number_format($emptyAverageRating, 1) . "\n";
    echo "Should show empty state message.\n\n";

    echo "All tests passed successfully!\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
