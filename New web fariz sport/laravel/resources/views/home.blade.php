@extends('layouts.app')

@section('title', 'Beranda')
@section('meta_description', 'Farriz Sport - Toko alat olahraga terlengkap. Sepatu, pakaian, peralatan gym, dan aksesori olahraga berkualitas premium.')

@section('content')

{{-- ════ HERO SECTION ══════════════════════════════════════════════════════ --}}
<section class="relative bg-[#161a23] overflow-hidden border-b border-slate-800" 
         x-data="{ 
            activeSlide: 0, 
            slides: [
                {
                    badge: 'KOLEKSI TERBARU',
                    title: 'PERTAHANAN SOLID.<br>PERFORMA TERBAIK.',
                    desc: 'Temukan koleksi sepatu voli, knee pad, dan perlengkapan terbaru. Kualitas premium untuk kelincahan dan perlindungan maksimal saat menyelamatkan bola di lapangan.',
                    btnText: 'JELAJAHI KOLEKSI',
                    btnLink: '{{ route('products.index', ['sort' => 'latest']) }}',
                    bgColor: 'bg-[#17202A]',
                    image: '{{ asset('images/volleyball3.jpg') }}'
                },
                {
                    badge: 'PROMO SPESIAL',
                    title: 'LAMPAUI BATAS<br>LOMPATANMU.',
                    desc: 'Dapatkan diskon eksklusif hingga 50% untuk koleksi sepatu voli pilihan. Dirancang khusus untuk traksi kuat, loncatan maksimal, dan pendaratan yang aman. Tingkatkan smash-mu hari ini.',
                    btnText: 'LIHAT PROMO',
                    btnLink: '{{ route('products.index', ['sort' => 'popular']) }}',
                    bgColor: 'bg-[#111827]',
                    image: '{{ asset('images/volleyball2.jpg') }}'
                },
                {
                    badge: 'KOLEKSI MUSIM 2026',
                    title: 'BERSIAPLAH UNTUK<br>MENDOMINASI.',
                    desc: 'Pusat perlengkapan voli premium — mulai dari bola resmi, jersey, hingga sepatu untuk latihan dan turnamenmu. 100% asli, bergaransi, dengan belanja di Farriz Sport.',
                    btnText: 'BELANJA SEKARANG',
                    btnLink: '{{ route('products.index') }}',
                    bgColor: 'bg-[#161a23]',
                    image: '{{ asset('images/volleyball1.jpg') }}'
                }
            ],
            init() {
                setInterval(() => {
                    this.activeSlide = (this.activeSlide + 1) % this.slides.length;
                }, 2000);
            }
         }">
    
    <div class="relative w-full h-[500px] sm:h-[600px] lg:h-[650px] overflow-hidden">
        <template x-for="(slide, index) in slides" :key="index">
            <div class="absolute inset-0 w-full h-full"
                 x-show="activeSlide === index"
                 x-transition:enter="transition-all duration-700 ease-in-out transform z-10"
                 x-transition:enter-start="-translate-x-full opacity-0"
                 x-transition:enter-end="translate-x-0 opacity-100"
                 x-transition:leave="transition-all duration-700 ease-in-out transform z-0"
                 x-transition:leave-start="translate-x-0 opacity-100"
                 x-transition:leave-end="translate-x-full opacity-0"
                 x-bind:class="slide.bgColor">
                
                {{-- Athlete Image (Right) --}}
                <div class="absolute inset-y-0 right-0 w-full sm:w-2/3 lg:w-1/2 h-full z-0 overflow-hidden flex justify-end">
                    <img :src="slide.image" alt="Athlete" class="w-full h-full object-cover object-right mix-blend-screen opacity-90 hover:opacity-100 transition-all duration-700" style="-webkit-mask-image: linear-gradient(to right, transparent 0%, black 25%); mask-image: linear-gradient(to right, transparent 0%, black 25%);" />
                </div>
                     
                <div class="relative max-w-7xl mx-auto px-6 lg:px-8 h-full flex flex-col justify-center">
                    <div class="max-w-2xl z-20">
                        {{-- Badge --}}
                        <div class="inline-block bg-blue-600 text-white text-[11px] sm:text-xs font-bold px-4 py-1.5 rounded-full mb-6 sm:mb-8 tracking-wider shadow-sm" x-text="slide.badge"></div>
                        
                        {{-- Title --}}
                        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-white leading-tight uppercase tracking-normal mb-6" style="font-family: 'Times New Roman', Times, serif;" x-html="slide.title">
                        </h1>
                        
                        {{-- Description --}}
                        <p class="text-slate-300 text-base sm:text-lg lg:text-xl mb-8 sm:mb-10 leading-relaxed max-w-xl font-light" x-text="slide.desc"></p>
                        
                        {{-- Button --}}
                        <a :href="slide.btnLink" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 px-8 rounded-md shadow-lg hover:shadow-xl transition-all duration-300 tracking-wide text-sm sm:text-base hover:-translate-y-0.5" x-text="slide.btnText"></a>
                    </div>
                </div>
            </div>
        </template>
        
        {{-- Navigation Dots --}}
        <div class="absolute bottom-6 sm:bottom-10 left-1/2 transform -translate-x-1/2 flex space-x-3 z-30">
            <template x-for="(slide, index) in slides" :key="index">
                <button @click="activeSlide = index" 
                        class="h-2 rounded-full transition-all duration-300"
                        :class="activeSlide === index ? 'bg-blue-500 w-8' : 'bg-white/30 hover:bg-white/60 w-2'"
                        aria-label="Select slide"></button>
            </template>
        </div>
        
        {{-- Navigation Arrows (Optional, but good for manual slide) --}}
        <button @click="activeSlide = activeSlide === 0 ? slides.length - 1 : activeSlide - 1" class="absolute left-4 top-1/2 -translate-y-1/2 z-30 w-10 h-10 flex items-center justify-center rounded-full bg-black/20 text-white hover:bg-black/40 transition-colors opacity-0 md:opacity-100 focus:opacity-100">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
        </button>
        <button @click="activeSlide = (activeSlide + 1) % slides.length" class="absolute right-4 top-1/2 -translate-y-1/2 z-30 w-10 h-10 flex items-center justify-center rounded-full bg-black/20 text-white hover:bg-black/40 transition-colors opacity-0 md:opacity-100 focus:opacity-100">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
        </button>
    </div>
</section>

@guest
{{-- ════ TRUST / BENEFIT SECTION ═══════════════════════════════════════════ --}}
<section class="py-16 bg-transparent border-b border-brand-border/30" x-data="{ shown: false }" x-intersect.once="shown = true">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 transition-all duration-700 ease-out" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'">
        <div class="text-center mb-12">
            <h2 class="section-title text-2xl sm:text-3xl">KENAPA BELANJA DI <span>FARRIZ SPORT</span>?</h2>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="bg-white p-8 rounded-2xl shadow-subtle border border-brand-border text-center hover:shadow-hover hover:-translate-y-1 transition-all duration-300">
                <div class="w-14 h-14 mx-auto bg-brand-light text-brand-primary rounded-xl flex items-center justify-center text-3xl mb-5">
                    ✓
                </div>
                <h3 class="font-bold text-brand-dark mb-3">Produk Berkualitas</h3>
                <p class="text-slate-500 text-sm leading-relaxed">Produk olahraga pilihan dengan kualitas terbaik.</p>
            </div>
            
            <div class="bg-white p-8 rounded-2xl shadow-subtle border border-brand-border text-center hover:shadow-hover hover:-translate-y-1 transition-all duration-300">
                <div class="w-14 h-14 mx-auto bg-brand-light text-brand-primary rounded-xl flex items-center justify-center text-3xl mb-5">
                    🚚
                </div>
                <h3 class="font-bold text-brand-dark mb-3">Pengiriman Cepat</h3>
                <p class="text-slate-500 text-sm leading-relaxed">Pesanan diproses dan dikirim dengan cepat.</p>
            </div>
            
            <div class="bg-white p-8 rounded-2xl shadow-subtle border border-brand-border text-center hover:shadow-hover hover:-translate-y-1 transition-all duration-300">
                <div class="w-14 h-14 mx-auto bg-brand-light text-brand-primary rounded-xl flex items-center justify-center text-3xl mb-5">
                    🔒
                </div>
                <h3 class="font-bold text-brand-dark mb-3">Pembayaran Aman</h3>
                <p class="text-slate-500 text-sm leading-relaxed">Transaksi aman dan terpercaya.</p>
            </div>
            
            <div class="bg-white p-8 rounded-2xl shadow-subtle border border-brand-border text-center hover:shadow-hover hover:-translate-y-1 transition-all duration-300">
                <div class="w-14 h-14 mx-auto bg-brand-light text-brand-primary rounded-xl flex items-center justify-center text-3xl mb-5">
                    ↩
                </div>
                <h3 class="font-bold text-brand-dark mb-3">Pengembalian Mudah</h3>
                <p class="text-slate-500 text-sm leading-relaxed">Proses pengembalian yang mudah dan transparan.</p>
            </div>
        </div>
    </div>
</section>

{{-- ════ CATEGORY SECTION ══════════════════════════════════════════════════ --}}
<section class="py-20 bg-transparent" x-data="{ shown: false }" x-intersect.once="shown = true">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 transition-all duration-700 ease-out" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'">
        <div class="text-center mb-16">
            <h2 class="section-title">TEMUKAN KEBUTUHAN <span>OLAHRAGAMU</span></h2>
            <p class="section-subtitle mt-4">Jelajahi berbagai kategori perlengkapan olahraga terbaik.</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
            @php
            $catIcons = [
                'Sepatu Olahraga'     => '👟',
                'Pakaian Olahraga'    => '👕',
                'Peralatan Gym'       => '🏋️',
                'Aksesori Olahraga'   => '⌚',
                'Alat Outdoor'        => '🏕️',
                'Perlengkapan Renang' => '🏊',
            ];
            @endphp
            @forelse($categories as $index => $category)
            <a href="{{ route('products.category', $category->slug) }}" 
               class="group bg-white border border-brand-border rounded-2xl p-6 text-center shadow-sm hover:shadow-hover hover:-translate-y-1 transition-all duration-500 ease-out flex flex-col h-full justify-center"
               :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
               style="transition-delay: {{ $index * 100 }}ms">
                <div class="w-16 h-16 mx-auto mb-4 bg-brand-light/50 rounded-full flex items-center justify-center text-4xl group-hover:scale-110 group-hover:bg-brand-light transition-all duration-300">
                    {{ $catIcons[$category->name] ?? '🏃' }}
                </div>
                <h3 class="font-semibold text-brand-dark group-hover:text-brand-primary transition-colors text-sm">{{ $category->name }}</h3>
                <p class="text-xs text-slate-400 mt-1">{{ $category->products_count }} Produk</p>
            </a>
            @empty
            <div class="col-span-6 text-center text-slate-500 py-8">Kategori belum tersedia.</div>
            @endforelse
        </div>
    </div>
</section>
@endguest

{{-- ════ FEATURED PRODUCTS ═════════════════════════════════════════════════ --}}
<section class="py-20 bg-transparent border-y border-brand-border/30" x-data="{ shown: false }" x-intersect.once="shown = true">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 transition-all duration-700 ease-out" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
            <div>
                <h2 class="section-title">PRODUK <span>PILIHAN</span></h2>
                <p class="section-subtitle mt-3">Perlengkapan olahraga favorit untuk menunjang performa terbaikmu.</p>
            </div>
            <a href="{{ route('products.index', ['sort' => 'rating']) }}" class="btn-primary-outline btn-sm shrink-0 self-start md:self-end bg-white">
                Lihat Semua Produk
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
            @forelse($featuredProducts as $index => $product)
                <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="transition-all duration-500 h-full" style="transition-delay: {{ $index * 100 }}ms">
                    @include('components.product-card', ['product' => $product])
                </div>
            @empty
                <div class="col-span-4 text-center py-12 text-slate-500 bg-white rounded-2xl border border-brand-border">Belum ada produk pilihan.</div>
            @endforelse
        </div>
    </div>
</section>



{{-- ════ NEW ARRIVALS & BEST SELLERS ═══════════════════════════════════════ --}}
<section class="py-20 bg-transparent border-t border-brand-border/30" x-data="{ shown: false }" x-intersect.once="shown = true">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 transition-all duration-700 ease-out" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'">
        <div class="mb-20">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
                <div>
                    <h2 class="section-title">PRODUK <span>TERBARU</span></h2>
                    <p class="section-subtitle mt-3">Koleksi terbaru yang siap menemani aktivitasmu.</p>
                </div>
                <a href="{{ route('products.index', ['sort' => 'latest']) }}" class="btn-primary-outline bg-white btn-sm shrink-0 self-start md:self-end">
                    Lihat Semua
                </a>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($newArrivals->take(4) as $index => $product)
                <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="transition-all duration-500 h-full" style="transition-delay: {{ $index * 100 }}ms">
                    @include('components.product-card', ['product' => $product])
                </div>
                @endforeach
            </div>
        </div>

        <div>
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
                <div>
                    <h2 class="section-title">PRODUK <span>TERLARIS</span></h2>
                    <p class="section-subtitle mt-3">Pilihan favorit ribuan pelanggan Farriz Sport.</p>
                </div>
                <a href="{{ route('products.index', ['sort' => 'popular']) }}" class="btn-primary-outline bg-white btn-sm shrink-0 self-start md:self-end">
                    Lihat Semua
                </a>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($bestSellers->take(4) as $index => $product)
                <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="transition-all duration-500 h-full" style="transition-delay: {{ ($index + 4) * 100 }}ms">
                    @include('components.product-card', ['product' => $product])
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ════ CTA PRE-FOOTER ════════════════════════════════════════════════════ --}}
<section class="py-24 bg-transparent text-center" x-data="{ shown: false }" x-intersect.once="shown = true">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 transition-all duration-700 ease-out" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'">
        <h2 class="text-4xl font-extrabold text-brand-dark tracking-tight mb-6">Siap Tingkatkan Performa?</h2>
        <p class="text-lg text-slate-500 mb-10 font-medium">Temukan perlengkapan voli yang tepat untukmu hari ini juga.</p>
        <a href="{{ route('products.index') }}" class="btn-primary btn-lg shadow-hover text-base px-10">
            Mulai Belanja <span aria-hidden="true">&rarr;</span>
        </a>
    </div>
</section>

@endsection

@push('scripts')
<script>
// If flash sale exists on home, we might need countdown logic again, 
// but since we removed flash sale from this redesign per instructions (focused on Featured/New/Best), we can omit it.
// If needed, we can re-add it.
</script>
@endpush
