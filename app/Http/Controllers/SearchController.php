<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Produk;
use App\Models\Toko;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $keyword = trim($request->input('search', ''));

        $produks = collect();
        $umkms = collect();

        // Fungsi menghitung kemiripan kata
        
$similarity = function ($keyword, $target) {

    $normalize = function ($text) {
        $text = Str::ascii(mb_strtolower($text));
        return preg_replace('/[^a-z0-9]/', '', $text);
    };

    $query = $normalize($keyword);
    $target = $normalize($target);

    if ($query === '' || $target === '') {
        return 0;
    }

    // Jika kata pencarian ditemukan langsung
    if (str_contains($target, $query)) {
        return 100;
    }

    // Periksa setiap kata
    $queryWords = preg_split('/\s+/', trim(mb_strtolower($keyword)));
    $targetWords = preg_split('/[\s\-]+/', trim(mb_strtolower($target)));

    $scores = [];

    foreach ($queryWords as $word) {

        $word = $normalize($word);

        if ($word === '') continue;

        $best = 0;

        foreach ($targetWords as $targetWord) {

            $targetWord = $normalize($targetWord);

            if ($targetWord === '') continue;

            if (str_contains($targetWord, $word)) {
                $score = 100;
            } else {
                $length = max(strlen($word), strlen($targetWord));

                $score = (
                    1 - levenshtein($word, $targetWord) / $length
                ) * 100;
            }

            $best = max($best, $score);
        }

        $scores[] = $best;
    }

    return count($scores)
        ? array_sum($scores) / count($scores)
        : 0;
};


        if ($keyword !== '') {

            // Cari produk berdasarkan nama produk atau nama UMKM
            $produks = Produk::with('umkm')
                ->get()
                ->map(function ($produk) use ($similarity, $keyword) {

                    $scoreProduk = $similarity(
                        $keyword,
                        $produk->nama_produk
                    );

                    $scoreUmkm = $similarity(
                        $keyword,
                        $produk->umkm->nama_umkm ?? ''
                    );

                    $produk->search_score = max(
                        $scoreProduk,
                        $scoreUmkm
                    );

                    return $produk;
                })
                ->filter(fn ($produk) => $produk->search_score >= 45)
                ->sortByDesc('search_score')
                ->values();

            // Cari nama UMKM
            $umkms = Umkm::all()
                ->map(function ($umkm) use ($similarity, $keyword) {

                    $umkm->search_score = $similarity(
                        $keyword,
                        $umkm->nama_umkm
                    );

                    return $umkm;
                })
                ->filter(fn ($umkm) => $umkm->search_score >= 45)
                ->sortByDesc('search_score')
                ->values();
        }

        return view('users.user.search.index', compact(
            'keyword',
            'produks',
            'umkms'
        ));
    }
}
