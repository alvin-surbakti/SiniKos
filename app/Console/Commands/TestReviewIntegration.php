<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Kos;
use App\Models\Review;
use App\Models\User;

class TestReviewIntegration extends Command
{
    protected $signature = 'test:review-integration';
    protected $description = 'Test the review integration functionality';

    public function handle()
    {
        $this->info('Testing Review Integration...');

        // Create test data if not exists
        $user = User::firstOrCreate([
            'email' => 'test@example.com'
        ], [
            'name' => 'Test User',
            'password' => bcrypt('password'),
        ]);

        $kos = Kos::firstOrCreate([
            'name' => 'Test Kos'
        ], [
            'location' => 'Test Location',
            'price' => 500000,
            'total_bedrooms' => 5,
            'total_bathrooms' => 2,
            'status' => 'tersedia',
            'has_wifi' => true,
            'has_laundry' => false,
        ]);

        // Create test reviews
        Review::create([
            'user_id' => $user->id,
            'kos_id' => $kos->id,
            'rating' => 5,
            'comment' => 'Excellent kos, very clean and comfortable!',
        ]);

        Review::create([
            'user_id' => $user->id,
            'kos_id' => $kos->id,
            'rating' => 4,
            'comment' => 'Good place, but parking is limited.',
        ]);

        $this->info('Test data created.');

        // Test the controller logic
        $reviews = Review::where('kos_id', $kos->id)->with('user')->orderBy('created_at', 'desc')->get();
        $averageRating = $reviews->avg('rating') ?? 0;
        $totalReviews = $reviews->count();

        $this->info("Kos: {$kos->name}");
        $this->info("Total Reviews: {$totalReviews}");
        $this->info("Average Rating: {$averageRating}");

        foreach ($reviews as $review) {
            $this->line("- {$review->user->name}: {$review->rating} stars - {$review->comment}");
        }

        // Test empty reviews scenario
        $emptyKos = Kos::firstOrCreate([
            'name' => 'Empty Kos'
        ], [
            'location' => 'Empty Location',
            'price' => 400000,
            'total_bedrooms' => 3,
            'total_bathrooms' => 1,
            'status' => 'tersedia',
            'has_wifi' => false,
            'has_laundry' => true,
        ]);

        $emptyReviews = Review::where('kos_id', $emptyKos->id)->with('user')->orderBy('created_at', 'desc')->get();
        $emptyAverageRating = $emptyReviews->avg('rating') ?? 0;
        $emptyTotalReviews = $emptyReviews->count();

        $this->info("\nEmpty Kos Test:");
        $this->info("Kos: {$emptyKos->name}");
        $this->info("Total Reviews: {$emptyTotalReviews}");
        $this->info("Average Rating: {$emptyAverageRating}");

        if ($emptyReviews->isEmpty()) {
            $this->info("Empty state message should display: 'Belum ada ulasan untuk kos ini.'");
        }

        $this->info('Review integration test completed successfully!');
    }
}
