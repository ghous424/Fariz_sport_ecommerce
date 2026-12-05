<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HelpController extends Controller
{
    public function index()
    {
        $faqs = [
            ['q' => 'Berapa lama proses pengiriman?', 'a' => 'Pengiriman reguler memakan waktu 2-5 hari kerja tergantung lokasi. Layanan same-day tersedia untuk area Jabodetabek.'],
            ['q' => 'Apakah semua produk original?', 'a' => 'Ya, 100%. Semua produk di Farriz Sport adalah produk original bergaransi resmi dari brand masing-masing.'],
            ['q' => 'Bagaimana cara melakukan retur?', 'a' => 'Retur dapat dilakukan dalam 7 hari setelah barang diterima, selama produk belum digunakan dan masih dalam kemasan asli.'],
            ['q' => 'Metode pembayaran apa yang tersedia?', 'a' => 'Kami menerima transfer bank (BCA, Mandiri, BNI, BRI), e-wallet (GoPay, OVO, DANA, QRIS), kartu kredit, dan COD.'],
            ['q' => 'Apakah ada gratis ongkir?', 'a' => 'Ya! Gratis ongkos kirim ke seluruh Indonesia untuk pembelian minimum Rp300.000.'],
            ['q' => 'Bagaimana cara tracking pesanan?', 'a' => 'Anda dapat memantau status pesanan di menu "Pesanan Saya" di akun Anda. Nomor resi akan dikirim via email dan notifikasi.'],
        ];
        return view('help.index', compact('faqs'));
    }

    public function faq()
    {
        return redirect()->route('help');
    }

    public function returnPolicy()
    {
        return view('help.return-policy');
    }
}
