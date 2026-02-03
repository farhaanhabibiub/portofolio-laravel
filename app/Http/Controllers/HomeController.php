<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $heroSlides = [
            [
                'layout' => 'triptych',
                'main' => 'areumda-main.jpg',
                'left' => 'areumda-left.png',
                'right' => 'areumda-right.png',
                'kicker' => 'Koleksi Eksklusif',
                'title' => 'Areumda Dress',
                'subtitle' => 'Siluet anggun dengan jatuh kain yang lembut untuk momen spesial.',
                'cta_text' => 'Lihat Areumda',
                'cta_link' => route('product.areumda'),
                'link' => route('product.areumda'),
            ],
            [
                'layout' => 'offer_triptych',
                'left' => 'offer-left.png',
                'main' => 'offer-main.png',
                'right' => 'offer-right.png',

                // 'nav' => 'WANITA',
                'title' => 'Bianca',
                'subtitle' => 'Tampilan clean dan anggun dengan bahan ringan yang jatuh halus untuk gaya rapi sepanjang hari.',
                'price' => 'Rp299.000',
                'old_price' => 'Rp399.000',
                'period' => 'Limited Offers 16 - 22 Jan 2026',

                'cta_text' => 'Belanja Sekarang',
                'cta_link' => route('product.bianca'),
                'link' => route('product.bianca'),
            ],
            [
                'layout' => 'offer_triptych',
                'left' => 'hero3-left.png',
                'main' => 'hero3-main.jpg',
                'right' => 'hero3-right.jpg',

                // teks gaya promo (mirip hero2)
                'nav' => 'Limited Offers',
                'title' => 'Chaine — Limited Offers',
                'subtitle' => 'Siluet clean dengan detail layer yang elegan—ringan, jatuh rapi, siap untuk momen spesial.',
                'price' => 'Rp 169.000',
                'old_price' => 'Rp 239.000',
                'period' => 'Harga Spesial Minggu Ini',
                'cta_link' => route('product.chaine'),
                'link' => route('product.chaine'),
            ],
            [
                'layout' => 'triptych',
                'kicker' => '',                 // kosong biar polosan
                'title' => '',                 // kosong biar polosan
                'subtitle' => '',                 // kosong biar polosan
                'cta_text' => '',                 // kosong biar polosan
                'plain' => true,
                'left' => 'hero4-left.jpg',
                'main' => 'hero4-main.jpg',
                'right' => 'hero4-right.jpg',
                'link' => route('product.daendra'),
            ],
        ];

        return view('home', compact('heroSlides'));
    }
}
