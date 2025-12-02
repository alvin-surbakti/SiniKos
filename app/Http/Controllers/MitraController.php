<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kos;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class MitraController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $totalKos = Kos::where('user_id', Auth::id())->count();
        $totalBedrooms = Kos::where('user_id', Auth::id())->sum('total_bedrooms');

        // Calculate average rating from reviews
        $kosIds = Kos::where('user_id', Auth::id())->pluck('id');
        $averageRating = Review::whereIn('kos_id', $kosIds)->avg('rating') ?? 0;

        return view('mitra.dashboard', compact('user', 'totalKos', 'totalBedrooms', 'averageRating'));
    }

    public function kelola()
    {
        $kos = Kos::where('user_id', Auth::id())->get();
        return view('mitra.kelola', compact('kos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'image_url' => 'nullable|string|max:255',
            'status' => 'required|in:tersedia,penuh',
            'has_wifi' => 'boolean',
            'has_laundry' => 'boolean',
            'total_bedrooms' => 'required|integer|min:1',
            'total_bathrooms' => 'required|integer|min:1',
        ]);

        Kos::create([
            'name' => $request->name,
            'location' => $request->location,
            'price' => $request->price,
            'image_url' => $request->image_url ?: 'images/kos_putra.jpg',
            'status' => $request->status,
            'has_wifi' => $request->has_wifi ?? false,
            'has_laundry' => $request->has_laundry ?? false,
            'total_bedrooms' => $request->total_bedrooms,
            'total_bathrooms' => $request->total_bathrooms,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('mitra.kelola')->with('success', 'Kos berhasil ditambahkan!');
    }

    public function update(Request $request, Kos $kos)
    {
        // Pastikan kos milik user yang login
        if ($kos->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'image_url' => 'nullable|string|max:255',
            'status' => 'required|in:tersedia,penuh',
            'has_wifi' => 'boolean',
            'has_laundry' => 'boolean',
            'total_bedrooms' => 'required|integer|min:1',
            'total_bathrooms' => 'required|integer|min:1',
        ]);

        $imageUrl = $request->image_url ?: $kos->image_url;

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $imageUrl = 'images/' . $imageName;
        }

        $kos->update([
            'name' => $request->name,
            'location' => $request->location,
            'price' => $request->price,
            'image_url' => $imageUrl,
            'status' => $request->status,
            'has_wifi' => $request->has_wifi ?? false,
            'has_laundry' => $request->has_laundry ?? false,
            'total_bedrooms' => $request->total_bedrooms,
            'total_bathrooms' => $request->total_bathrooms,
        ]);

        return redirect()->route('mitra.kelola')->with('success', 'Kos berhasil diperbarui!');
    }

    public function destroy(Kos $kos)
    {
        // Pastikan kos milik user yang login
        if ($kos->user_id !== Auth::id()) {
            abort(403);
        }

        $kos->delete();

        return redirect()->route('mitra.kelola')->with('success', 'Kos berhasil dihapus!');
    }



    public function reviews()
    {
        $kosIds = Kos::where('user_id', Auth::id())->pluck('id');
        $reviews = Review::whereIn('kos_id', $kosIds)
            ->with(['kos', 'user'])
            ->orderBy('created_at', 'desc')
            ->get();

        $averageRating = $reviews->avg('rating') ?? 0;
        $totalReviews = $reviews->count();

        return view('mitra.review', compact('reviews', 'averageRating', 'totalReviews'));
    }
}
