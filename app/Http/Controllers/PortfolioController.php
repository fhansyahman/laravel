<?php

namespace App\Http\Controllers;

use Illuminate\Support\Arr;

class PortfolioController extends Controller
{
    /**
     * Halaman utama: profil, pendidikan, pengalaman, organisasi, keahlian, sertifikasi.
     * Semua data dibaca dari config/portfolio.php sehingga tampil dinamis.
     */
    public function index()
    {
        $data = config('portfolio');

        return view('portfolio.index', [
            'profile'        => $data['profile'],
            'education'      => $data['education'],
            'experiences'    => $data['experiences'],
            'organizations'  => $data['organizations'],
            'skills'         => $data['skills'],
            'certifications' => $data['certifications'],
            'stats'          => [
                'Pengalaman'  => count($data['experiences']),
                'Organisasi'  => count($data['organizations']),
                'Sertifikasi' => count($data['certifications']),
            ],
        ]);
    }

    /**
     * Halaman detail satu pengalaman kerja, dicari berdasarkan slug.
     */
    public function experience(string $slug)
    {
        $data        = config('portfolio');
        $experiences = $data['experiences'];

        $experience = Arr::first($experiences, fn ($item) => $item['slug'] === $slug);

        abort_if(is_null($experience), 404);

        $others = array_values(array_filter($experiences, fn ($item) => $item['slug'] !== $slug));

        return view('portfolio.experience', [
            'profile'    => $data['profile'],
            'experience' => $experience,
            'others'     => $others,
        ]);
    }
}
