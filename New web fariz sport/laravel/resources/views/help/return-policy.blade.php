@extends('layouts.app')

@section('title', 'Kebijakan Retur')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    
    <div class="mb-8">
        <a href="{{ route('help') }}" class="text-sm text-blue-600 hover:text-blue-500 font-medium flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Pusat Bantuan
        </a>
    </div>

    <div class="card p-8 md:p-12">
        <h1 class="text-3xl font-bold text-slate-900 mb-6">Kebijakan Pengembalian (Retur) Barang</h1>
        
        <div class="prose prose-invert max-w-none text-slate-700">
            <p class="lead text-lg mb-8 text-slate-600">
                Farriz Sport selalu berusaha memberikan produk terbaik untuk pelanggan. Namun, jika Anda menerima produk yang tidak sesuai, rusak, atau cacat produksi, Anda dapat mengajukan retur dengan syarat dan ketentuan berikut.
            </p>

            <h3 class="text-xl font-bold text-slate-900 mt-8 mb-4">1. Syarat Umum Retur</h3>
            <ul class="list-disc pl-5 space-y-2 mb-6">
                <li>Batas waktu maksimal pengajuan retur adalah <strong>3x24 jam</strong> sejak barang berstatus "Diterima" berdasarkan resi pengiriman.</li>
                <li>Barang harus dalam kondisi <strong>baru, belum pernah dipakai olahraga, dan tidak dicuci</strong>.</li>
                <li>Tag/label produk, hangtag, dan kemasan asli (kotak sepatu, plastik, dll) masih dalam keadaan utuh dan tidak rusak.</li>
                <li>Menyertakan <strong>video unboxing</strong> tanpa jeda (no cut/edit) sejak paket masih tersegel rapat hingga menunjukkan letak kecacatan/ketidaksesuaian barang.</li>
            </ul>

            <h3 class="text-xl font-bold text-slate-900 mt-8 mb-4">2. Alasan Retur yang Diterima</h3>
            <ul class="list-disc pl-5 space-y-2 mb-6">
                <li><strong>Cacat Produksi:</strong> Lem lepas, jahitan sobek, warna pudar dari pabrik.</li>
                <li><strong>Kesalahan Pengiriman:</strong> Salah model, salah warna, atau ukuran tidak sesuai dengan invoice pesanan.</li>
                <li><strong>Tukar Ukuran:</strong> Diperbolehkan selama stok ukuran pengganti tersedia (ongkos kirim ditanggung sepenuhnya oleh pembeli).</li>
            </ul>

            <h3 class="text-xl font-bold text-slate-900 mt-8 mb-4">3. Barang yang Tidak Dapat Diretur</h3>
            <ul class="list-disc pl-5 space-y-2 mb-6">
                <li>Barang diskon (Flash Sale, Clearance Sale) kecuali terdapat cacat produksi.</li>
                <li>Produk pakaian dalam olahraga, kaos kaki, dan botol minum (alasan kebersihan/higienitas).</li>
                <li>Kerusakan akibat kesalahan pemakaian oleh pembeli atau kesalahan pihak kurir pengiriman.</li>
            </ul>

            <h3 class="text-xl font-bold text-slate-900 mt-8 mb-4">4. Proses Pengajuan Retur</h3>
            <ol class="list-decimal pl-5 space-y-3 mb-8">
                <li>Hubungi Customer Service kami via WhatsApp di <a href="https://wa.me/6281234567890" class="text-blue-600 hover:underline">0812-3456-7890</a>.</li>
                <li>Sampaikan nomor pesanan (Order ID) dan keluhan Anda, disertai dengan Video Unboxing.</li>
                <li>Tim kami akan memvalidasi pengajuan Anda dalam waktu 1x24 jam kerja.</li>
                <li>Jika disetujui, Anda akan menerima petunjuk alamat retur. Barang harus dikirim kembali maksimal 2x24 jam setelah disetujui.</li>
                <li>Setelah barang retur kami terima dan periksa, barang pengganti akan dikirim atau dana akan di-refund (jika stok kosong).</li>
            </ol>
            
            <div class="bg-blue-600/10 border-l-4 border-blue-600 p-4 rounded-r-lg mt-8">
                <p class="text-sm text-blue-200 m-0">
                    <strong>Catatan Penting:</strong> Keputusan Farriz Sport bersifat mutlak dan tidak dapat diganggu gugat. Kami berhak menolak retur jika barang tidak memenuhi kriteria di atas.
                </p>
            </div>
        </div>
    </div>

</div>
@endsection
