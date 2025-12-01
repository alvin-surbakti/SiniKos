<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kos;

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

        // Kirim data $kos ke view 'detail'
        return view('detail', compact('kos'));
    }
}
