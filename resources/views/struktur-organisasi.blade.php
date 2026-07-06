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

                <div class="flex flex-col items-center gap-0">

                    {{-- TIER 1: Kepala Lab --}}
                    <div class="flex flex-col items-center">
                        <h4 class="text-[#1a4fa0] font-bold tracking-widest uppercase text-xs mb-8">Kepala Laboratorium Kecerdasan Buatan</h4>
                        <div class="relative group">
                            <div class="relative w-72 bg-white rounded-[2.5rem] border border-slate-200 p-6 text-center shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 group-hover:border-[#1a4fa0]/30 overflow-hidden">
                                <div class="absolute top-0 right-0 w-24 h-24 bg-[#1a4fa0]/5 rounded-bl-full -mr-8 -mt-8 transition-transform group-hover:scale-110"></div>
                                <img src="{{ asset($kepalaLab['foto']) }}"
                                    onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($kepalaLab['nama']) }}&background=1a4fa0&color=fff&size=200'"
                                    alt="{{ $kepalaLab['nama'] }}"
                                    class="w-32 h-32 rounded-3xl object-cover mx-auto mb-6 border-4 border-slate-50 shadow-md">
                                <h3 class="text-lg font-bold text-slate-900 leading-tight mb-1">{{ $kepalaLab['nama'] }}</h3>
                                <p class="text-[#1a4fa0] text-sm font-semibold mb-3">Kepala Laboratorium</p>
                                <div class="inline-flex items-center gap-2 bg-slate-50 px-3 py-1 rounded-full border border-slate-100">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">NIP. {{ $kepalaLab['nip'] }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="w-0.5 h-12 bg-slate-300"></div>
                    </div>

                    {{-- TIER 2: Laboran --}}
                    @php $laboran = $aslabs->where('jabatan', 'Laboran')->first(); @endphp
                    <div class="flex flex-col items-center">
                        <h4 class="text-slate-500 font-bold tracking-widest uppercase text-xs mb-8">Laboran</h4>
                        @if($laboran)
                            <div class="relative group cursor-pointer" onclick="showAslabDetail(this)"
                                data-aslab="{{ json_encode(['name'=>$laboran->user->name, 'foto'=>asset('storage/'.($laboran->profile_image ?? '')), 'jabatan'=>$laboran->jabatan, 'npm'=>$laboran->npm, 'jurusan'=>$laboran->jurusan, 'angkatan'=>$laboran->angkatan, 'email'=>$laboran->user->email, 'no_hp'=>$laboran->no_hp]) }}">
                                <div class="relative w-64 bg-white rounded-[2.5rem] border border-slate-200 p-6 text-center shadow-lg hover:shadow-xl hover:-translate-y-2 transition-all duration-500 group-hover:border-slate-400/50 overflow-hidden">
                                    <div class="absolute top-0 right-0 w-20 h-20 bg-slate-100 rounded-bl-full -mr-6 -mt-6 transition-transform group-hover:scale-110"></div>
                                    <img src="{{ asset('storage/'.($laboran->profile_image ?? '')) }}"
                                        onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($laboran->user->name) }}&background=64748b&color=fff&size=200'"
                                        alt="{{ $laboran->user->name }}"
                                        class="w-24 h-24 rounded-2xl object-cover mx-auto mb-4 border-4 border-slate-50 shadow-md">
                                    <h3 class="text-base font-bold text-slate-900 leading-tight mb-1">{{ $laboran->user->name }}</h3>
                                    <p class="text-slate-500 text-sm font-semibold">Laboran</p>
                                </div>
                            </div>
                        @else
                            <div class="w-64 bg-white rounded-[2.5rem] border border-dashed border-slate-300 p-6 text-center">
                                <p class="text-slate-400 text-sm font-semibold">Wahyu Widianto, S.Kom</p>
                                <p class="text-slate-400 text-xs mt-1">Laboran</p>
                            </div>
                        @endif
                        <div class="w-0.5 h-12 bg-slate-300"></div>
                    </div>

                    {{-- TIER 3: Koordinator Lab --}}
                    @php $korlab = $aslabs->where('jabatan', 'Koordinator Laboratorium')->first(); @endphp
                    <div class="flex flex-col items-center">
                        <h4 class="text-[#1a4fa0] font-bold tracking-widest uppercase text-xs mb-8">Koordinator Laboratorium</h4>
                        @if($korlab)
                            <div class="relative group cursor-pointer" onclick="showAslabDetail(this)"
                                data-aslab="{{ json_encode(['name'=>$korlab->user->name, 'foto'=>asset('storage/'.($korlab->profile_image ?? '')), 'jabatan'=>$korlab->jabatan, 'npm'=>$korlab->npm, 'jurusan'=>$korlab->jurusan, 'angkatan'=>$korlab->angkatan, 'email'=>$korlab->user->email, 'no_hp'=>$korlab->no_hp]) }}">
                                <div class="relative w-64 bg-white rounded-[2.5rem] border border-slate-200 p-6 text-center shadow-lg hover:shadow-xl hover:-translate-y-2 transition-all duration-500 group-hover:border-[#1a4fa0]/30 overflow-hidden">
                                    <div class="absolute top-0 right-0 w-20 h-20 bg-[#1a4fa0]/5 rounded-bl-full -mr-6 -mt-6 transition-transform group-hover:scale-110"></div>
                                    <img src="{{ asset('storage/'.($korlab->profile_image ?? '')) }}"
                                        onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($korlab->user->name) }}&background=1a4fa0&color=fff&size=200'"
                                        alt="{{ $korlab->user->name }}"
                                        class="w-24 h-24 rounded-2xl object-cover mx-auto mb-4 border-4 border-slate-50 shadow-md">
                                    <h3 class="text-base font-bold text-slate-900 leading-tight mb-1">{{ $korlab->user->name }}</h3>
                                    <p class="text-[#1a4fa0] text-sm font-semibold mb-2">Koordinator Laboratorium</p>
                                    <div class="inline-flex items-center gap-1 bg-slate-50 px-3 py-1 rounded-full border border-slate-100">
                                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $korlab->npm }}</span>
                                    </div>
                                </div>
                            </div>
                        @endif
                        <div class="w-0.5 h-10 bg-slate-300"></div>
                    </div>

                    {{-- TIER 4: Asisten Lab (2 cards side by side) --}}
                    @php $asistens = $aslabs->where('jabatan', 'Asisten Laboratorium'); @endphp
                    <div class="flex flex-col items-center w-full">
                        <h4 class="text-[#1a4fa0] font-bold tracking-widest uppercase text-xs mb-8">Asisten Laboratorium</h4>
                        <div class="flex flex-col sm:flex-row gap-8 justify-center items-start">
                            @foreach($asistens as $aslab)
                                <div class="relative group cursor-pointer" onclick="showAslabDetail(this)"
                                    data-aslab="{{ json_encode(['name'=>$aslab->user->name, 'foto'=>asset('storage/'.($aslab->profile_image ?? '')), 'jabatan'=>$aslab->jabatan, 'npm'=>$aslab->npm, 'jurusan'=>$aslab->jurusan, 'angkatan'=>$aslab->angkatan, 'email'=>$aslab->user->email, 'no_hp'=>$aslab->no_hp]) }}">
                                    <div class="relative w-56 bg-white rounded-[2.5rem] border border-slate-200 p-5 text-center shadow-lg hover:shadow-xl hover:-translate-y-2 transition-all duration-500 group-hover:border-[#1a4fa0]/30 overflow-hidden">
                                        <div class="absolute top-0 right-0 w-16 h-16 bg-[#1a4fa0]/5 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
                                        <img src="{{ asset('storage/'.($aslab->profile_image ?? '')) }}"
                                            onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($aslab->user->name) }}&background=1a4fa0&color=fff&size=200'"
                                            alt="{{ $aslab->user->name }}"
                                            class="w-20 h-20 rounded-2xl object-cover mx-auto mb-4 border-4 border-slate-50 shadow-md">
                                        <h3 class="text-sm font-bold text-slate-900 leading-tight mb-1">{{ $aslab->user->name }}</h3>
                                        <p class="text-[#1a4fa0] text-xs font-semibold">Asisten Laboratorium</p>
                                    </div>
                                </div>
                            @endforeach
                            @if($asistens->isEmpty())
                                <p class="text-slate-400 text-sm">Data asisten belum tersedia.</p>
                            @endif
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
    <script>
        function showAslabDetail(el) {
            const data = JSON.parse(el.getAttribute('data-aslab'));
            Swal.fire({
                html: `
                        <div class="text-left p-2">
                            <div class="flex flex-col md:flex-row gap-8 items-center md:items-start">
                                <div class="shrink-0 relative group">
                                    <div class="absolute -inset-1 bg-gradient-to-tr from-[#1a4fa0] to-blue-300 rounded-[2rem] blur opacity-25"></div>
                                    <img src="${data.foto}" 
                                         onerror="this.src='https://ui-avatars.com/api/?name='+encodeURIComponent(data.name)+'&background=1a4fa0&color=fff&size=200'"
                                         alt="${data.name}" 
                                         class="relative w-40 h-40 object-cover rounded-[2rem] border-4 border-white shadow-xl">
                                </div>
                                <div class="flex-1 text-center md:text-left pt-2">
                                    <h3 class="text-2xl font-black text-slate-900 leading-tight">${data.name}</h3>
                                    <p class="text-[#1a4fa0] font-bold uppercase tracking-wider text-xs mb-6 mt-1">${data.jabatan}</p>
                                    
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div class="space-y-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center text-[#1a4fa0]">
                                                    <i class="fas fa-id-badge text-sm"></i>
                                                </div>
                                                <div>
                                                    <p class="text-[10px] uppercase font-bold text-slate-400 tracking-widest leading-none mb-1">NPM</p>
                                                    <p class="text-sm font-bold text-slate-700">${data.npm}</p>
                                                </div>
                                            </div>
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center text-[#1a4fa0]">
                                                    <i class="fas fa-graduation-cap text-sm"></i>
                                                </div>
                                                <div>
                                                    <p class="text-[10px] uppercase font-bold text-slate-400 tracking-widest leading-none mb-1">Jurusan</p>
                                                    <p class="text-sm font-bold text-slate-700">${data.jurusan}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="space-y-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center text-[#1a4fa0]">
                                                    <i class="fas fa-calendar-check text-sm"></i>
                                                </div>
                                                <div>
                                                    <p class="text-[10px] uppercase font-bold text-slate-400 tracking-widest leading-none mb-1">Angkatan</p>
                                                    <p class="text-sm font-bold text-slate-700">${data.angkatan}</p>
                                                </div>
                                            </div>
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center text-[#1a4fa0]">
                                                    <i class="fas fa-envelope text-sm"></i>
                                                </div>
                                                <div>
                                                    <p class="text-[10px] uppercase font-bold text-slate-400 tracking-widest leading-none mb-1">Email</p>
                                                    <p class="text-sm font-bold text-slate-700 truncate w-40" title="${data.email}">${data.email}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-8 pt-6 border-t border-slate-100 flex items-center gap-4">
                                        <a href="https://wa.me/${data.no_hp ? data.no_hp.replace(/\D/g,'') : ''}" target="_blank" class="flex-1 inline-flex items-center justify-center gap-2 px-6 py-3 bg-slate-900 text-white rounded-xl text-xs font-bold hover:bg-[#1a4fa0] transition-colors shadow-lg">
                                            <i class="fab fa-whatsapp"></i> Hubungi
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `,
                width: 'auto',
                maxWidth: '100%',
                padding: '1.5rem',
                showConfirmButton: false,
                showCloseButton: true,
                customClass: {
                    popup: 'rounded-[2.5rem] overflow-hidden border-2 border-slate-50 shadow-2xl',
                    closeButton: 'hover:text-[#1a4fa0] transition-colors'
                }
            });
        }
    </script>
@endsection
@endsection
