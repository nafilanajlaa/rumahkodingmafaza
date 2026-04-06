@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

  <header class="bg-animasi-gradasi py-28 px-6 text-center relative overflow-hidden">

    <div class="absolute top-10 left-10 md:left-20 opacity-20 text-white animate-float-slow hidden md:block">
      <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
      </svg>
    </div>

    <div class="absolute top-20 right-10 md:right-32 opacity-20 text-white animate-float-medium">
      <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
        <path stroke-linecap="round" stroke-linejoin="round"
          d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
      </svg>
    </div>

    <div class="absolute bottom-10 left-5 md:left-32 opacity-20 text-white animate-float-fast">
      <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
        <path stroke-linecap="round" stroke-linejoin="round"
          d="M15.59 14.37a6 6 0 01-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 006.16-12.12A14.98 14.98 0 009.631 8.41m5.96 5.96a14.926 14.926 0 01-5.841 2.58m-.119-8.54a6 6 0 00-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 00-2.58 5.84m2.699 2.7c-.103.021-.207.041-.311.06a15.09 15.09 0 01-2.448-2.448 14.9 14.9 0 01.06-.312m-2.24 2.39a4.493 4.493 0 00-1.757 4.306 4.493 4.493 0 004.306-1.758M16.5 9a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
      </svg>
    </div>

    <div class="absolute bottom-20 right-5 md:right-20 opacity-20 text-white animate-float-slow hidden md:block">
      <svg class="w-28 h-28" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
        <path stroke-linecap="round" stroke-linejoin="round"
          d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
      </svg>
    </div>
    <div class="max-w-4xl mx-auto relative z-10">
      <h1 class="text-4xl md:text-6xl font-black text-slate-900 mb-6 leading-tight drop-shadow-sm">
        Belajar Coding & Robotik <br>
        <span class="text-primary drop-shadow-sm">Jadi Lebih Seru!</span>
      </h1>
      <p class="text-slate-800 text-lg md:text-xl mb-10 max-w-2xl mx-auto font-medium drop-shadow-sm">
        Rumah Koding Mafaza mengajarkan anak usia 6-12 tahun memahami logika, teknologi, dan kreativitas melalui bermain &
        belajar.
      </p>
      <div class="flex flex-col md:flex-row justify-center gap-4">
        <a href="#kelas"
          class="bg-primary text-white px-10 py-4 rounded-full font-bold text-lg hover:shadow-xl hover:-translate-y-1 transition transform border-2 border-primary">
          Lihat Pilihan Kelas
        </a>
        <a href="#kontak"
          class="bg-white/40 backdrop-blur-md text-slate-900 px-10 py-4 rounded-full font-bold text-lg hover:bg-white transition border-2 border-white">
          Hubungi Kami
        </a>
      </div>
    </div>

    <style>
      @keyframes float {

        0%,
        100% {
          transform: translateY(0px);
        }

        50% {
          transform: translateY(-20px);
        }
      }

      .animate-float-slow {
        animation: float 6s ease-in-out infinite;
      }

      .animate-float-medium {
        animation: float 5s ease-in-out infinite;
        animation-delay: 1s;
      }

      .animate-float-fast {
        animation: float 4s ease-in-out infinite;
        animation-delay: 2s;
      }
    </style>
  </header>

  <section id="tentang" class="py-20 px-6 bg-white">
    <div class="max-w-5xl mx-auto">
      <div class="text-center mb-12">
        <h2 class="text-3xl font-bold mb-4 text-slate-800">Tentang Kami</h2>
        <p class="text-gray-600 text-lg leading-relaxed max-w-3xl mx-auto">
          {{ $profile->description ?? 'Deskripsi lembaga belum diisi.' }}
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="p-8 bg-indigo-50 rounded-3xl border border-indigo-100 hover:shadow-lg transition">
          <div
            class="w-12 h-12 bg-indigo-200 rounded-full flex items-center justify-center mb-4 text-indigo-700 font-bold text-xl">
            V</div>
          <h3 class="font-bold text-2xl mb-3 text-indigo-900">Visi Kami</h3>
          <p class="text-gray-700 leading-relaxed">
            {{ $profile->vision ?? 'Visi belum diisi.' }}
          </p>
        </div>

        <div class="p-8 bg-emerald-50 rounded-3xl border border-emerald-100 hover:shadow-lg transition">
          <div
            class="w-12 h-12 bg-emerald-200 rounded-full flex items-center justify-center mb-4 text-emerald-700 font-bold text-xl">
            M</div>
          <h3 class="font-bold text-2xl mb-3 text-emerald-900">Misi Kami</h3>

          <ul class="text-gray-700 space-y-2 list-disc list-inside">
            @if ($profile && $profile->mission)
              {{-- LOGIKA: Pecah teks berdasarkan baris baru (PHP_EOL), lalu loop --}}
              @foreach (explode(PHP_EOL, $profile->mission) as $point)
                {{-- Tampilkan hanya jika baris tersebut tidak kosong (menghindari poin kosong) --}}
                @if (trim($point))
                  <li>{{ $point }}</li>
                @endif
              @endforeach
            @else
              <li>Misi belum diisi.</li>
            @endif
          </ul>
        </div>
      </div>
    </div>
  </section>

  <section id="kelas" class="py-20 px-6 bg-gray-50">
    <div class="max-w-6xl mx-auto">
      <h2 class="text-3xl font-bold text-center mb-12 text-slate-800">Program Kelas Kami</h2>

      <script>
        // Kita convert data PHP ke JSON biar bisa dibaca Javascript
        const programsData = @json($programs);

        // Mapping warna untuk Javascript (sama dengan PHP)
        const colorMap = {
          'emerald': {
            bg: 'bg-emerald-100',
            text: 'text-emerald-900',
            border: 'border-emerald-200',
            btn: 'text-emerald-900',
            header: 'bg-emerald-500'
          },
          'sky': {
            bg: 'bg-sky-100',
            text: 'text-sky-900',
            border: 'border-sky-200',
            btn: 'text-sky-900',
            header: 'bg-sky-500'
          },
          'violet': {
            bg: 'bg-violet-100',
            text: 'text-violet-900',
            border: 'border-violet-200',
            btn: 'text-violet-900',
            header: 'bg-violet-500'
          },
          'pink': {
            bg: 'bg-pink-100',
            text: 'text-pink-900',
            border: 'border-pink-200',
            btn: 'text-pink-900',
            header: 'bg-pink-500'
          },
          'orange': {
            bg: 'bg-orange-100',
            text: 'text-orange-900',
            border: 'border-orange-200',
            btn: 'text-orange-900',
            header: 'bg-orange-500'
          },
        };
      </script>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @forelse($programs as $index => $program)
          @php
            // Mapping warna PHP (untuk tampilan awal kartu)
            $pColors = [
                'emerald' => [
                    'bg' => 'bg-emerald-100',
                    'border' => 'border-emerald-200',
                    'badge' => 'text-emerald-800',
                    'title' => 'text-emerald-900',
                    'desc' => 'text-emerald-800',
                    'btn' => 'text-emerald-900 hover:text-emerald-700',
                ],
                'sky' => [
                    'bg' => 'bg-sky-100',
                    'border' => 'border-sky-200',
                    'badge' => 'text-sky-800',
                    'title' => 'text-sky-900',
                    'desc' => 'text-sky-800',
                    'btn' => 'text-sky-900 hover:text-sky-700',
                ],
                'violet' => [
                    'bg' => 'bg-violet-100',
                    'border' => 'border-violet-200',
                    'badge' => 'text-violet-800',
                    'title' => 'text-violet-900',
                    'desc' => 'text-violet-800',
                    'btn' => 'text-violet-900 hover:text-violet-700',
                ],
                'pink' => [
                    'bg' => 'bg-pink-100',
                    'border' => 'border-pink-200',
                    'badge' => 'text-pink-800',
                    'title' => 'text-pink-900',
                    'desc' => 'text-pink-800',
                    'btn' => 'text-pink-900 hover:text-pink-700',
                ],
                'orange' => [
                    'bg' => 'bg-orange-100',
                    'border' => 'border-orange-200',
                    'badge' => 'text-orange-800',
                    'title' => 'text-orange-900',
                    'desc' => 'text-orange-800',
                    'btn' => 'text-orange-900 hover:text-orange-700',
                ],
            ];
            $theme = $pColors[$program->color_theme] ?? $pColors['emerald'];
          @endphp

          <div
            class="{{ $theme['bg'] }} p-10 rounded-3xl hover:scale-105 transition duration-300 shadow-sm border {{ $theme['border'] }} flex flex-col h-full relative group">
            <div class="mb-4">
              <span
                class="bg-white/80 px-3 py-1 rounded-full text-xs font-bold {{ $theme['badge'] }} inline-block shadow-sm uppercase tracking-wide">
                {{ $program->age_group }}
              </span>
            </div>
            <h3 class="font-bold text-2xl mb-4 {{ $theme['title'] }}">{{ $program->title }}</h3>
            <p class="{{ $theme['desc'] }} mb-8 leading-relaxed flex-grow line-clamp-3">
              {{ $program->description }}
            </p>

            <button onclick="openProgramModal({{ $index }})"
              class="inline-flex items-center font-bold {{ $theme['btn'] }} transition mt-auto cursor-pointer">
              Lihat Detail & Jadwal <span class="ml-2 text-xl group-hover:translate-x-1 transition">&rarr;</span>
            </button>
          </div>
        @empty
          <div class="col-span-full text-center py-10">
            <p class="text-gray-500 text-lg">Belum ada program kelas yang aktif saat ini.</p>
          </div>
        @endforelse
      </div>
    </div>

    <div id="programModal"
      class="fixed inset-0 z-[100] hidden bg-black/60 backdrop-blur-sm flex items-center justify-center p-4 transition-opacity duration-300">
      <div
        class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden transform scale-95 transition-transform duration-300"
        id="modalContent">

        <div id="modalHeader" class="bg-indigo-600 p-6 text-white relative">
          <button onclick="closeProgramModal()"
            class="absolute top-4 right-4 text-white/70 hover:text-white transition bg-white/20 hover:bg-white/30 rounded-full p-1">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
          </button>
          <span id="modalAge"
            class="inline-block bg-white/20 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-2"></span>
          <h3 id="modalTitle" class="text-2xl font-bold"></h3>
        </div>

        <div class="p-8">
          <p id="modalDesc" class="text-gray-600 leading-relaxed mb-6 border-b border-gray-100 pb-6"></p>

          <div class="grid grid-cols-2 gap-y-6 gap-x-4 mb-8">

            <div class="col-span-2 sm:col-span-1">
              <p class="text-xs font-bold text-gray-400 uppercase">Biaya Pendidikan</p>
              <p id="modalPrice" class="text-lg font-bold text-gray-800"></p>
            </div>

            <div class="col-span-2 sm:col-span-1">
              <p class="text-xs font-bold text-gray-400 uppercase">Pengajar</p>
              <p id="modalTeacher" class="text-lg font-bold text-gray-800"></p>
            </div>

            <div class="col-span-2 bg-gray-50 p-4 rounded-xl border border-gray-100 flex items-start gap-3">
              <svg class="w-6 h-6 text-indigo-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
              <div>
                <p class="text-xs font-bold text-gray-400 uppercase">Jadwal Kelas</p>
                <p id="modalSchedule" class="text-base font-bold text-gray-800"></p>
              </div>
            </div>
          </div>

          <div class="flex gap-3">
            <button onclick="closeProgramModal()"
              class="w-1/3 py-3 rounded-xl border border-gray-300 font-bold text-gray-600 hover:bg-gray-50 transition">Tutup</button>
            <a id="modalRegisterBtn" href="#"
              class="w-2/3 py-3 rounded-xl bg-indigo-600 text-white font-bold text-center hover:bg-indigo-700 transition shadow-lg flex items-center justify-center gap-2">
              Daftar Sekarang
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6">
                </path>
              </svg>
            </a>
          </div>
        </div>

      </div>
    </div>

    <script>
      function openProgramModal(index) {
        const data = programsData[index];
        const color = colorMap[data.color_theme] || colorMap['emerald']; // Default emerald kalau error
        const modal = document.getElementById('programModal');
        const modalContent = document.getElementById('modalContent');
        const header = document.getElementById('modalHeader');
        const btn = document.getElementById('modalRegisterBtn');

        // 1. Isi Data ke Element HTML
        document.getElementById('modalTitle').innerText = data.title;
        document.getElementById('modalAge').innerText = data.age_group;
        document.getElementById('modalDesc').innerText = data.description;
        document.getElementById('modalPrice').innerText = data.price;
        document.getElementById('modalTeacher').innerText = data.teacher;
        btn.href = "{{ url('/register') }}?program=" + data.id;

        // Format Jadwal: "Senin, 14:00 - 16:00"
        // Kita potong detik (00:00:00 -> 00:00) biar rapi
        const start = data.time_start.substring(0, 5);
        const end = data.time_end.substring(0, 5);
        document.getElementById('modalSchedule').innerText = `${data.day}, ${start} - ${end} WIB`;

        // 2. Ubah Warna Header sesuai Tema Kelas
        // Reset class lama dulu
        header.className = `p-6 text-white relative transition-colors duration-300 ${color.header}`;

        // 3. Tampilkan Modal dengan Animasi
        modal.classList.remove('hidden');
        setTimeout(() => {
          modalContent.classList.remove('scale-95');
          modalContent.classList.add('scale-100');
        }, 10);
        document.body.style.overflow = 'hidden'; // Matikan scroll body
      }

      function closeProgramModal() {
        const modal = document.getElementById('programModal');
        const modalContent = document.getElementById('modalContent');

        modalContent.classList.remove('scale-100');
        modalContent.classList.add('scale-95');

        setTimeout(() => {
          modal.classList.add('hidden');
          document.body.style.overflow = 'auto'; // Hidupkan scroll body
        }, 200);
      }

      // Tutup jika klik di luar modal (overlay)
      document.getElementById('programModal').addEventListener('click', function(e) {
        if (e.target === this) closeProgramModal();
      });

      // Tutup pakai tombol ESC
      document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeProgramModal();
      });
    </script>
  </section>

  <section id="galeri" class="py-20 bg-white overflow-hidden border-t border-gray-100">
    <h2 class="text-3xl font-bold text-center mb-10 text-slate-800">Galeri Kegiatan</h2>

    @if ($galleries->count() > 0)
      <script>
        const galleryData = @json(
            $galleries->map(function ($item) {
                return [
                    'src' => asset('storage/' . $item->image_path),
                    'title' => $item->title,
                ];
            }));
      </script>

      @php
        $min_items = 8;
        $count = $galleries->count();
        $multiplier = $count < $min_items ? ceil($min_items / $count) : 1;
      @endphp

      <div class="slider-container relative w-full overflow-hidden pb-4">
        <div class="slider-track flex gap-6">

          {{-- BUAT 2 SET (KIRI & KANAN) UNTUK ANIMASI INFINITE --}}
          @for ($set = 0; $set < 2; $set++)
            @for ($m = 0; $m < $multiplier; $m++)
              {{-- LOOP DATA GAMBAR --}}
              @foreach ($galleries as $key => $gallery)
                <div
                  class="slide h-64 w-80 flex-shrink-0 bg-gray-100 rounded-xl overflow-hidden shadow-md relative group border border-gray-200 cursor-pointer"
                  onclick="openHomeModal({{ $key }})"> <img
                    src="{{ asset('storage/' . $gallery->image_path) }}" alt="{{ $gallery->title }}"
                    class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500">

                  <div
                    class="absolute inset-0 bg-black/0 group-hover:bg-black/30 transition flex items-center justify-center">
                    <svg
                      class="w-10 h-10 text-white opacity-0 group-hover:opacity-100 transition transform scale-50 group-hover:scale-100"
                      fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path>
                    </svg>
                  </div>

                  <div
                    class="absolute bottom-0 left-0 right-0 p-4 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition">
                    <p class="text-white text-sm font-bold truncate">{{ $gallery->title }}</p>
                  </div>
                </div>
              @endforeach
            @endfor
          @endfor

        </div>
      </div>
    @else
      <div class="text-center py-10 text-gray-400">
        <p>Belum ada dokumentasi kegiatan yang diupload.</p>
      </div>
    @endif

    <div id="homeModal"
      class="fixed inset-0 z-[100] hidden bg-black/90 backdrop-blur-md flex items-center justify-center transition-opacity duration-300">

      <button onclick="closeHomeModal()" class="absolute top-6 right-6 text-white/60 hover:text-white z-50 p-2">
        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
      </button>

      <button onclick="changeImage(-1)"
        class="absolute left-4 md:left-10 text-white/60 hover:text-white z-50 p-4 bg-black/20 hover:bg-black/50 rounded-full transition block group">
        <svg class="w-8 h-8 group-hover:-translate-x-1 transition" fill="none" stroke="currentColor"
          viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
      </button>

      <button onclick="changeImage(1)"
        class="absolute right-4 md:right-10 text-white/60 hover:text-white z-50 p-4 bg-black/20 hover:bg-black/50 rounded-full transition block group">
        <svg class="w-8 h-8 group-hover:translate-x-1 transition" fill="none" stroke="currentColor"
          viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
      </button>

      <div class="relative max-w-6xl w-full max-h-screen flex flex-col items-center justify-center p-4">
        <img id="modalImg" src="" class="max-w-full max-h-[80vh] rounded shadow-2xl object-contain">
        <p id="modalCaption" class="text-white mt-4 text-lg font-medium tracking-wide"></p>
        <p id="modalCounter" class="text-white/50 text-sm mt-1">1 / 5</p>
      </div>

    </div>

    <style>
      .slider-track {
        display: flex;
        animation: scroll 50s linear infinite;
        width: max-content;
      }

      .slider-track:hover {
        animation-play-state: paused;
      }

      @keyframes scroll {
        0% {
          transform: translateX(0);
        }

        100% {
          transform: translateX(-50%);
        }
      }
    </style>

    <script>
      let currentModalIndex = 0;
      const modal = document.getElementById('homeModal');
      const modalImg = document.getElementById('modalImg');
      const modalCaption = document.getElementById('modalCaption');
      const modalCounter = document.getElementById('modalCounter');

      // Buka Modal
      function openHomeModal(index) {
        currentModalIndex = index;
        updateModalContent();
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden'; // Matikan scroll background
      }

      // Tutup Modal
      function closeHomeModal() {
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto'; // Hidupkan scroll background
      }

      // Ganti Gambar (Navigasi)
      function changeImage(direction) {
        // Logic matematika agar index mutar (Looping)
        // Jika di index 0 tekan kiri -> pindah ke index terakhir
        // Jika di index terakhir tekan kanan -> pindah ke index 0
        currentModalIndex = (currentModalIndex + direction + galleryData.length) % galleryData.length;
        updateModalContent();
      }

      // Update Isi Modal
      function updateModalContent() {
        const data = galleryData[currentModalIndex];
        modalImg.src = data.src;
        modalCaption.innerText = data.title || '';
        modalCounter.innerText = (currentModalIndex + 1) + ' / ' + galleryData.length;
      }

      // Keyboard Navigation (Panah Kiri/Kanan/ESC)
      document.addEventListener('keydown', function(e) {
        if (modal.classList.contains('hidden')) return;

        if (e.key === 'ArrowLeft') changeImage(-1);
        if (e.key === 'ArrowRight') changeImage(1);
        if (e.key === 'Escape') closeHomeModal();
      });

      // Klik background untuk tutup
      modal.addEventListener('click', function(e) {
        if (e.target === modal || e.target.parentElement === modal) {
          closeHomeModal();
        }
      });
    </script>
  </section>

  <section id="kontak" class="py-24 px-6 bg-slate-900 text-white text-center">
    <div class="max-w-2xl mx-auto">
      <h2 class="text-3xl font-bold mb-4">Mulai Petualangan Digital Anak Anda</h2>
      <p class="text-slate-400 mb-10 text-lg">
        Pendaftaran dapat dilakukan langsung melalui website kami. Amankan kursi untuk kelas minggu depan!
      </p>
      <div class="flex flex-col sm:flex-row justify-center gap-4">
        <a href="/register"
          class="bg-primary text-white px-8 py-4 rounded-xl font-bold hover:bg-indigo-500 transition shadow-lg text-lg">
          Isi Formulir Pendaftaran
        </a>
        <a href="https://wa.me/6281547453729" target="_blank"
          class="bg-emerald-600 text-white px-8 py-4 rounded-xl font-bold hover:bg-emerald-500 transition shadow-lg text-lg flex items-center justify-center gap-2">
          <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
            <path
              d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.025-.458.124-.607.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.463 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
          </svg>
          Chat via WhatsApp
        </a>
      </div>
    </div>
  </section>

@endsection
