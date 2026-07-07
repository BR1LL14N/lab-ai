@extends('layouts.app')

@section('title', 'SOP - Laboratorium Kecerdasan Buatan')

@section('content')
    <div class="bg-white min-h-screen">
        {{-- Hero Section --}}
        <section class="max-w-screen-2xl mx-auto px-6 md:px-10 pt-10 md:pt-16 pb-12 overflow-hidden">
            <div class="text-center max-w-3xl mx-auto flex flex-col items-center gap-6 relative z-10">
                <div class="inline-flex w-fit items-center gap-2 rounded-full border border-slate-200 px-3 py-1 text-xs font-medium text-slate-500 mb-2">
                    <span class="h-2 w-2 rounded-full bg-blue-500 shadow-[0_0_8px_rgba(59,130,246,0.4)]"></span>
                    Standar Operasional Prosedur • Laboratorium
                </div>
                <h1 class="text-balance text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-[1.1] tracking-tight text-slate-900">
                    Dokumen <span class="text-[#1a4fa0]">SOP</span>
                </h1>
                <p class="text-lg text-slate-600 max-w-prose leading-relaxed">
                    Kumpulan pedoman tertulis dan tata tertib resmi yang mengatur seluruh aktivitas di lingkungan Laboratorium Kecerdasan Buatan ITATS demi kelancaran akademik dan operasional.
                </p>
                <div class="w-16 h-1 bg-[#1a4fa0] mt-4 rounded-full"></div>
            </div>
        </section>

        {{-- SOP Cards Section --}}
        <section class="py-16 bg-slate-50 border-y border-slate-100">
            <div class="max-w-7xl mx-auto px-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    
                    {{-- SOP 1 --}}
                    <div class="group relative bg-white rounded-[2.5rem] border border-slate-200 p-8 shadow-sm hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 overflow-hidden flex flex-col h-full">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-blue-50 rounded-bl-full -mr-8 -mt-8 transition-transform group-hover:scale-110"></div>
                        <div class="relative z-10 flex flex-col h-full">
                            <div class="w-16 h-16 rounded-2xl bg-blue-500 text-white flex items-center justify-center mb-8 shadow-lg shadow-blue-500/30 group-hover:scale-110 transition-transform">
                                <i class="fas fa-tasks text-2xl"></i>
                            </div>
                            <h3 class="text-xl font-extrabold text-slate-900 mb-4 leading-tight group-hover:text-[#1a4fa0] transition-colors">SOP Pelaksanaan Praktikum</h3>
                            <p class="text-slate-500 mb-8 leading-relaxed text-sm flex-grow">
                                Standar pedoman teknis yang mengatur jalannya kegiatan praktikum, peran asisten lab, serta hak dan kewajiban praktikan selama sesi praktikum berlangsung.
                            </p>
                            <a href="https://drive.google.com/file/d/1cvdX_D7uxUHxCkcNRMH9mcLX8Lyog6Vd/view?usp=sharing" target="_blank" class="inline-flex items-center justify-center gap-2 w-full px-6 py-3 bg-slate-50 text-slate-700 font-bold rounded-xl border border-slate-200 hover:bg-[#1a4fa0] hover:text-white hover:border-[#1a4fa0] transition-all shadow-sm group/btn">
                                <i class="fas fa-file-pdf text-red-500 group-hover/btn:text-white transition-colors"></i> Buka Dokumen
                            </a>
                        </div>
                    </div>

                    {{-- SOP 2 --}}
                    <div class="group relative bg-white rounded-[2.5rem] border border-slate-200 p-8 shadow-sm hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 overflow-hidden flex flex-col h-full">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-50 rounded-bl-full -mr-8 -mt-8 transition-transform group-hover:scale-110"></div>
                        <div class="relative z-10 flex flex-col h-full">
                            <div class="w-16 h-16 rounded-2xl bg-emerald-500 text-white flex items-center justify-center mb-8 shadow-lg shadow-emerald-500/30 group-hover:scale-110 transition-transform">
                                <i class="fas fa-user-edit text-2xl"></i>
                            </div>
                            <h3 class="text-xl font-extrabold text-slate-900 mb-4 leading-tight group-hover:text-[#1a4fa0] transition-colors">SOP Pendaftaran Praktikum</h3>
                            <p class="text-slate-500 mb-8 leading-relaxed text-sm flex-grow">
                                Tata cara, persyaratan, dan alur pendaftaran resmi yang wajib diikuti oleh mahasiswa untuk dapat mengikuti kegiatan praktikum pada semester berjalan.
                            </p>
                            <a href="https://drive.google.com/file/d/1WiYHlger-rCg7pLUGCXZZ8xbCszP64A2/view?usp=sharing" target="_blank" class="inline-flex items-center justify-center gap-2 w-full px-6 py-3 bg-slate-50 text-slate-700 font-bold rounded-xl border border-slate-200 hover:bg-[#1a4fa0] hover:text-white hover:border-[#1a4fa0] transition-all shadow-sm group/btn">
                                <i class="fas fa-file-pdf text-red-500 group-hover/btn:text-white transition-colors"></i> Buka Dokumen
                            </a>
                        </div>
                    </div>

                    {{-- SOP 3 --}}
                    <div class="group relative bg-white rounded-[2.5rem] border border-slate-200 p-8 shadow-sm hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 overflow-hidden flex flex-col h-full">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-amber-50 rounded-bl-full -mr-8 -mt-8 transition-transform group-hover:scale-110"></div>
                        <div class="relative z-10 flex flex-col h-full">
                            <div class="w-16 h-16 rounded-2xl bg-amber-500 text-white flex items-center justify-center mb-8 shadow-lg shadow-amber-500/30 group-hover:scale-110 transition-transform">
                                <i class="fas fa-desktop text-2xl"></i>
                            </div>
                            <h3 class="text-xl font-extrabold text-slate-900 mb-4 leading-tight group-hover:text-[#1a4fa0] transition-colors">SOP Penggunaan Lab</h3>
                            <p class="text-slate-500 mb-8 leading-relaxed text-sm flex-grow">
                                Aturan keamanan, tata tertib, prosedur peminjaman fasilitas, dan cara pemakaian perangkat komputer yang aman di dalam ruang Laboratorium.
                            </p>
                            <a href="https://drive.google.com/file/d/1lwl1PtlOOoNKmc67_5ipvh64XiHdxzy9/view?usp=sharing" target="_blank" class="inline-flex items-center justify-center gap-2 w-full px-6 py-3 bg-slate-50 text-slate-700 font-bold rounded-xl border border-slate-200 hover:bg-[#1a4fa0] hover:text-white hover:border-[#1a4fa0] transition-all shadow-sm group/btn">
                                <i class="fas fa-file-pdf text-red-500 group-hover/btn:text-white transition-colors"></i> Buka Dokumen
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </div>
@endsection
