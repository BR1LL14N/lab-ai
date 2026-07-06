@extends('layouts.app')

@section('content')
    <div class="bg-white min-h-screen">
        {{-- Hero Section --}}
        <section class="max-w-screen-2xl mx-auto px-6 md:px-10 pt-10 md:pt-16 pb-12 overflow-hidden">
            <div class="text-center max-w-3xl mx-auto flex flex-col items-center gap-6 relative z-10">
                <div class="inline-flex w-fit items-center gap-2 rounded-full border border-slate-200 px-3 py-1 text-xs font-medium text-slate-500 mb-2">
                    <span class="h-2 w-2 rounded-full bg-orange-500 shadow-[0_0_8px_rgba(249,115,22,0.4)]"></span>
                    Profil Kepengurusan • Laboratorium
                </div>
                <h1 class="text-balance text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-[1.1] tracking-tight text-black">
                    Struktur <span class="text-[#1a4fa0]">Organisasi</span>
                </h1>
                <p class="text-lg text-slate-600 max-w-prose leading-relaxed">
                    Sinergi antara tenaga pendidik dan mahasiswa dalam mengelola operasional Laboratorium Kecerdasan
                    Buatan demi terciptanya lingkungan belajar yang inovatif.
                </p>
                <div class="w-16 h-1 bg-[#1a4fa0] mt-4 rounded-full"></div>
            </div>
        </section>

        {{-- Organization Chart Section --}}
        <section class="py-16 bg-slate-50 border-y border-slate-100">
            <div class="max-w-7xl mx-auto px-6">

                <div class="flex flex-col items-center gap-0 w-full">
                    <div class="relative w-full max-w-5xl bg-white rounded-[2.5rem] border border-slate-200 p-2 md:p-6 text-center shadow-2xl overflow-hidden group">
                        <img src="{{ asset('image/struktur-organisasi.jpg') }}" 
                             alt="Struktur Organisasi Laboratorium Kecerdasan Buatan" 
                             class="w-full h-auto rounded-3xl object-contain shadow-sm cursor-pointer transition-transform duration-700 group-hover:scale-[1.02]"
                             onclick="window.open(this.src, '_blank')">
                        <div class="absolute bottom-6 right-6 bg-slate-900/80 text-white text-xs px-4 py-2 rounded-xl backdrop-blur-sm pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity">
                            <i class="fas fa-search-plus mr-1"></i> Klik untuk memperbesar
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Culture Section --}}
        <section class="py-24 max-w-7xl mx-auto px-6">
            <div class="bg-[#1a4fa0] rounded-[3rem] p-12 md:p-20 text-white relative overflow-hidden shadow-2xl shadow-blue-900/10">
                <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full -mr-32 -mt-32 blur-3xl"></div>
                <div class="absolute bottom-0 left-0 w-64 h-64 bg-blue-400/10 rounded-full -ml-20 -mb-20 blur-2xl"></div>

                <div class="flex flex-col lg:flex-row gap-16 items-center relative z-10">
                    <div class="lg:w-1/2 text-left">
                        <h2 class="text-3xl md:text-4xl font-extrabold mb-8 italic">Membangun Budaya Kolaboratif</h2>
                        <div class="space-y-6 text-white/80 leading-relaxed text-lg">
                            <p>Di Laboratorium AI, struktur organisasi bukan sekadar hierarki, melainkan sebuah tim kerja
                                yang saling mendukung.</p>
                            <p>Kami percaya bahwa inovasi lahir dari kolaborasi yang kuat antara pembimbing akademik dan
                                semangat belajar rekan-rekan mahasiswa.</p>
                        </div>
                    </div>
                    <div class="lg:w-1/2 grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="bg-white/10 backdrop-blur-md p-6 rounded-2xl border border-white/10 hover:bg-white/20 transition-colors">
                            <i class="fas fa-check-circle text-2xl text-blue-300 mb-4"></i>
                            <h6 class="font-bold">Dedikasi Tinggi</h6>
                            <p class="text-xs text-white/60 mt-1 italic">Komitmen penuh pada edukasi.</p>
                        </div>
                        <div class="bg-white/10 backdrop-blur-md p-6 rounded-2xl border border-white/10 hover:bg-white/20 transition-colors">
                            <i class="fas fa-heart text-2xl text-pink-300 mb-4"></i>
                            <h6 class="font-bold">Sharing Culture</h6>
                            <p class="text-xs text-white/60 mt-1 italic">Berbagi ilmu tanpa batas.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

@section('scripts')
@endsection
@endsection
