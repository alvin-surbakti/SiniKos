<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kos;
use App\Models\Review;

class PageController extends Controller
{
    /**
     * Menampilkan Halaman Beranda
     */
    public function index()
    {
        return view('beranda');
    }

    /**
     * Menampilkan Halaman Cari Kos
     * (Sesuai desain Cari kos.jpg)
     */
    public function cariKos(Request $request)
    {
        // Ambil data kos dari database dengan filter pencarian
        $query = Kos::query();

        if ($request->has('keyword') && !empty($request->keyword)) {
            $keyword = $request->keyword;
            $query->where('name', 'like', '%' . $keyword . '%')
                  ->orWhere('location', 'like', '%' . $keyword . '%');
        }

        $kos = $query->get();

        // Kirim data kos ke view
        return view('cari_kos', compact('kos'));
    }

    /**
     * Menampilkan Halaman Tentang Kami
     * (Sesuai desain Tentang Kami.jpg)
     */
    public function tentangKami()
    {
        return view('about');
    }

    public function show($id)
    {
        // Cari data kos berdasarkan ID
        // Jika tidak ketemu, otomatis error 404
        $kos = \App\Models\Kos::findOrFail($id);

        // Fetch reviews for this kos
        $reviews = Review::where('kos_id', $id)->with('user')->orderBy('created_at', 'desc')->get();
        $averageRating = $reviews->avg('rating') ?? 0;
        $totalReviews = $reviews->count();

        // Calculate rating distribution for the bar chart
        $ratingDistribution = [];
        for ($i = 5; $i >= 1; $i--) {
            $count = $reviews->where('rating', $i)->count();
            $percentage = $totalReviews > 0 ? ($count / $totalReviews) * 100 : 0;
            $ratingDistribution[$i] = [
                'count' => $count,
                'percentage' => round($percentage, 1)
            ];
        }

        // Kirim data $kos, $reviews, $averageRating, $totalReviews, $ratingDistribution ke view 'detail'
        return view('detail', compact('kos', 'reviews', 'averageRating', 'totalReviews', 'ratingDistribution'));
    }

    public function storeReview(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        $kos = \App\Models\Kos::findOrFail($id);

        // Check if user already reviewed this kos
        $existingReview = Review::where('kos_id', $id)
            ->where('user_id', auth()->id())
            ->first();

        if ($existingReview) {
            return redirect()->back()->with('error', 'Anda sudah memberikan ulasan untuk kos ini.');
        }

        Review::create([
            'kos_id' => $id,
            'user_id' => auth()->id(),
            'booking_id' => null, // Allow reviews without booking for now
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->back()->with('success', 'Ulasan berhasil ditambahkan!');
    }
}
