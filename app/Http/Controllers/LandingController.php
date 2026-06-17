<?php

namespace App\Http\Controllers;

use App\Models\KategoriProduk;
use App\Models\Produk;
use Firefly\FilamentBlog\Models\Post;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $kategoris = KategoriProduk::withCount('produk')->get();
        $produkUnggulan = Produk::with(['kategoriProduk', 'supplier'])
            ->orderByDesc('created_at')
            ->limit(8)
            ->get();

        $totalDonasi = 417380000;
        $targetDonasi = 500000000;

        $posts = [];
        try {
            $posts = Post::query()
                ->published()
                ->latest()
                ->limit(3)
                ->get();
        } catch (\Exception $e) {
            // Blog table might not exist yet
        }

        return view('welcome', compact(
            'kategoris',
            'produkUnggulan',
            'totalDonasi',
            'targetDonasi',
            'posts'
        ));
    }
}
