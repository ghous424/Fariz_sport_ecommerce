@extends('layouts.app')

@section('title', 'Pusat Bantuan & FAQ')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    
    <div class="text-center mb-12">
        <h1 class="text-3xl font-bold text-slate-900 mb-4">Pusat Bantuan</h1>
        <p class="text-slate-500">Temukan jawaban atas pertanyaan yang sering diajukan seputar Farriz Sport.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        <a href="#faq" class="card p-6 text-center hover:border-blue-600/50 transition-colors">
            <div class="w-12 h-12 bg-blue-600/10 rounded-full flex items-center justify-center mx-auto mb-4 text-blue-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h3 class="font-bold text-slate-900 mb-2">FAQ</h3>
            <p class="text-xs text-slate-500">Pertanyaan umum</p>
        </a>
        <a href="#contact" class="card p-6 text-center hover:border-blue-600/50 transition-colors">
            <div class="w-12 h-12 bg-blue-600/10 rounded-full flex items-center justify-center mx-auto mb-4 text-blue-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
            <h3 class="font-bold text-slate-900 mb-2">Hubungi Kami</h3>
            <p class="text-xs text-slate-500">Bantuan langsung CS</p>
        </a>
        <a href="{{ route('help.return') }}" class="card p-6 text-center hover:border-blue-600/50 transition-colors">
            <div class="w-12 h-12 bg-blue-600/10 rounded-full flex items-center justify-center mx-auto mb-4 text-blue-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 15v-1a4 4 0 00-4-4H8m0 0l3 3m-3-3l3-3m9 14V5a2 2 0 00-2-2H6a2 2 0 00-2 2v16l4-2 4 2 4-2 4 2z"/></svg>
            </div>
            <h3 class="font-bold text-slate-900 mb-2">Kebijakan Retur</h3>
            <p class="text-xs text-slate-500">Syarat pengembalian</p>
        </a>
    </div>

    {{-- FAQ Section --}}
    <div id="faq" class="mb-16">
        <h2 class="text-xl font-bold text-slate-900 mb-6">Pertanyaan yang Sering Diajukan (FAQ)</h2>
        
        <div class="space-y-4" x-data="{ activeAccordion: null }">
            @foreach($faqs as $index => $faq)
            <div class="card p-0 overflow-hidden">
                <button @click="activeAccordion = activeAccordion === {{ $index }} ? null : {{ $index }}" 
                        class="w-full px-6 py-4 flex items-center justify-between text-left focus:outline-none bg-slate-100 hover:bg-white transition-colors">
                    <span class="font-medium text-slate-900" :class="activeAccordion === {{ $index }} ? 'text-blue-500' : ''">{{ $faq['q'] }}</span>
                    <svg class="w-5 h-5 text-slate-500 transition-transform duration-300" 
                         :class="activeAccordion === {{ $index }} ? 'transform rotate-180 text-blue-600' : ''" 
                         fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="activeAccordion === {{ $index }}" x-collapse style="display:none">
                    <div class="px-6 py-4 border-t border-slate-200 text-slate-600 text-sm leading-relaxed bg-slate-50">
                        {{ $faq['a'] }}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Contact Section --}}
    <div id="contact" class="card p-8 text-center bg-blue-600/5 border-blue-600/20">
        <h2 class="text-xl font-bold text-slate-900 mb-2">Masih Butuh Bantuan?</h2>
        <p class="text-sm text-slate-500 mb-6">Tim Customer Service kami siap membantu Anda setiap hari pukul 09:00 - 17:00 WIB.</p>
        
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="https://wa.me/6281234567890" target="_blank" class="btn-primary w-full sm:w-auto flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                Chat WhatsApp
            </a>
            <a href="mailto:cs@farrizsport.com" class="btn-dark w-full sm:w-auto flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                Kirim Email
            </a>
        </div>
    </div>

</div>
@endsection
