<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title') - Rumah Koding Mafaza</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: '#4338ca',
            /* Indigo 700 */
            'primary-hover': '#3730a3' /* Indigo 800 */
          }
        }
      }
    }
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    :root {
      /* Variabel Gradasi Hero (Saya kembalikan) */
      --warna-1: #86efac;
      --warna-2: #7dd3fc;
      --warna-3: #c4b5fd;
    }

    body {
      font-family: 'Inter', sans-serif;
    }

    /* Animasi Gradasi untuk Hero Section */
    .bg-animasi-gradasi {
      background: linear-gradient(135deg, var(--warna-1), var(--warna-2), var(--warna-3));
      background-size: 200% 200%;
      animation: gradientMove 8s ease infinite;
    }

    @keyframes gradientMove {
      0% {
        background-position: 0% 50%;
      }

      50% {
        background-position: 100% 50%;
      }

      100% {
        background-position: 0% 50%;
      }
    }
  </style>
</head>

<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">

  @if (!Request::is('login'))
    <nav class="bg-white/90 backdrop-blur-md shadow-sm sticky top-0 z-50 transition-all duration-300">
      <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

        <a href="{{ url('/') }}" class="text-2xl font-extrabold tracking-tight text-primary flex-shrink-0">
          Rumah Koding Mafaza
        </a>

        <div class="hidden md:flex space-x-8 font-semibold text-gray-600 items-center">
          <a href="{{ url('/') }}" class="hover:text-primary transition">Beranda</a>
          <a href="#tentang" class="hover:text-primary transition">Tentang</a>
          <a href="#kelas" class="hover:text-primary transition">Kelas</a>
          <a href="#galeri" class="hover:text-primary transition">Galeri</a>
          <a href="#kontak" class="hover:text-primary transition">Kontak</a>
        </div>

        <div class="hidden md:flex items-center space-x-5">

          <button onclick="openCheckModal()"
            class="text-gray-500 hover:text-primary font-bold transition flex items-center gap-2 text-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
              </path>
            </svg>
            Cek Status
          </button>

          <div class="h-6 w-px bg-gray-300"></div>

          @auth
            <a href="{{ url('/dashboard') }}"
              class="px-5 py-2.5 rounded-full bg-primary text-white font-bold hover:bg-primary-hover transition shadow-md text-sm">
              Dashboard
            </a>
          @else
            <a href="{{ url('/login') }}"
              class="px-5 py-2.5 rounded-full border-2 border-primary text-primary font-bold hover:bg-primary hover:text-white transition duration-300 text-sm">
              Login Admin
            </a>
          @endauth
        </div>

        <button id="mobile-btn" class="md:hidden text-gray-600 focus:outline-none p-2 rounded hover:bg-gray-100">
          <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
          </svg>
        </button>
      </div>

      <div id="mobile-menu"
        class="hidden md:hidden bg-white border-t border-gray-100 px-6 py-4 flex flex-col space-y-4 font-bold shadow-lg">
        <a href="{{ url('/') }}" class="text-gray-600 hover:text-primary">Beranda</a>
        <a href="#tentang" class="text-gray-600 hover:text-primary">Tentang</a>
        <a href="#kelas" class="text-gray-600 hover:text-primary">Kelas</a>
        <a href="#galeri" class="text-gray-600 hover:text-primary">Galeri</a>
        <a href="#kontak" class="text-gray-600 hover:text-primary">Kontak</a>

        <hr class="border-gray-100">

        <button onclick="openCheckModal()" class="text-left text-gray-600 hover:text-primary flex items-center gap-2">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
            </path>
          </svg>
          Cek Status Pendaftaran
        </button>

        @auth
          <a href="{{ url('/dashboard') }}"
            class="text-center py-3 bg-primary text-white rounded-xl shadow hover:shadow-lg transition">Dashboard</a>
        @else
          <a href="{{ url('/login') }}"
            class="text-center py-3 bg-primary text-white rounded-xl shadow hover:shadow-lg transition">Login Admin</a>
        @endauth
      </div>
    </nav>
  @endif

  <main class="flex-grow">
    @yield('content')
  </main>

  <footer class="bg-white border-t border-gray-200 py-8 mt-auto">
    <div class="max-w-6xl mx-auto px-6 text-center">
      <p class="font-bold text-gray-700 mb-1">Rumah Koding Mafaza</p>
      <p class="text-sm text-gray-400">&copy; 2026 All rights reserved.</p>
    </div>
  </footer>

  <div id="checkModal"
    class="fixed inset-0 z-[100] hidden bg-black/60 backdrop-blur-sm flex items-center justify-center p-4 transition-opacity duration-300">
    <div
      class="bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden transform scale-95 transition-transform duration-300 relative"
      id="checkModalContent">

      <button onclick="closeCheckModal()"
        class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 transition z-10">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
      </button>

      <div class="p-8">
        <div class="text-center mb-6">
          <div
            class="w-16 h-16 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
              </path>
            </svg>
          </div>
          <h3 class="text-2xl font-bold text-gray-800">Cek Status Pendaftaran</h3>
          <p class="text-sm text-gray-500">Masukkan Kode Registrasi yang Anda dapatkan saat mendaftar.</p>
        </div>

        <div class="relative mb-6">
          <input type="text" id="checkCodeInput" placeholder="Contoh: RKM-X7Y2A"
            class="w-full pl-4 pr-12 py-3 rounded-xl border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition uppercase font-mono font-bold text-gray-700">
          <button onclick="searchStatus()"
            class="absolute right-2 top-2 bg-indigo-600 text-white p-2 rounded-lg hover:bg-indigo-700 transition shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
          </button>
        </div>

        <div id="resultArea" class="hidden">
          <div id="loadingState" class="hidden text-center py-4">
            <svg class="animate-spin h-8 w-8 text-indigo-600 mx-auto" xmlns="http://www.w3.org/2000/svg"
              fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor"
                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
              </path>
            </svg>
            <p class="text-xs text-gray-500 mt-2">Mencari data...</p>
          </div>

          <div id="notFoundState" class="hidden text-center py-4 bg-red-50 rounded-xl border border-red-100">
            <p class="text-red-600 font-bold text-sm">Data tidak ditemukan!</p>
            <p class="text-red-500 text-xs">Periksa kembali kode registrasi Anda.</p>
          </div>

          <div id="foundState" class="hidden bg-gray-50 rounded-xl border border-gray-200 p-5 space-y-3 text-left">
            <div>
              <p class="text-xs text-gray-400 uppercase font-bold">Nama Siswa</p>
              <p id="resName" class="font-bold text-gray-800 text-lg"></p>
            </div>
            <div>
              <p class="text-xs text-gray-400 uppercase font-bold">Program Kelas</p>
              <p id="resProgram" class="font-medium text-gray-700"></p>
            </div>
            <div class="pt-2 border-t border-gray-200">
              <p class="text-xs text-gray-400 uppercase font-bold mb-1">Status Pendaftaran</p>
              <span id="resStatusBadge" class="px-3 py-1 rounded-full text-xs font-bold inline-block"></span>
              <p id="resNote" class="text-xs text-red-500 mt-2 italic hidden"></p>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>

  <script>
    const btn = document.getElementById('mobile-btn');
    const menu = document.getElementById('mobile-menu');

    if (btn && menu) {
      btn.addEventListener('click', () => {
        menu.classList.toggle('hidden');
      });
    }

    // --- SCRIPT MODAL CEK STATUS ---
    const checkModal = document.getElementById('checkModal');
    const checkModalContent = document.getElementById('checkModalContent');

    function openCheckModal() {
      checkModal.classList.remove('hidden');
      setTimeout(() => {
        checkModalContent.classList.remove('scale-95');
        checkModalContent.classList.add('scale-100');
      }, 10);
      document.body.style.overflow = 'hidden';
    }

    function closeCheckModal() {
      checkModalContent.classList.remove('scale-100');
      checkModalContent.classList.add('scale-95');
      setTimeout(() => {
        checkModal.classList.add('hidden');
        document.body.style.overflow = 'auto';
        document.getElementById('checkCodeInput').value = '';
        document.getElementById('resultArea').classList.add('hidden');
      }, 200);
    }

    async function searchStatus() {
      const code = document.getElementById('checkCodeInput').value.trim();
      if (!code) return alert('Masukkan kode registrasi!');

      document.getElementById('resultArea').classList.remove('hidden');
      document.getElementById('loadingState').classList.remove('hidden');
      document.getElementById('notFoundState').classList.add('hidden');
      document.getElementById('foundState').classList.add('hidden');

      try {
        const response = await fetch(`{{ route('check.status') }}?code=${code}`);
        const result = await response.json();

        document.getElementById('loadingState').classList.add('hidden');

        if (result.status === 'found') {
          const data = result.data;
          document.getElementById('foundState').classList.remove('hidden');

          document.getElementById('resName').innerText = data.name;
          document.getElementById('resProgram').innerText = data.program;

          const badge = document.getElementById('resStatusBadge');
          const noteObj = document.getElementById('resNote');

          if (data.status === 'pending') {
            badge.className = 'px-3 py-1 rounded-full text-xs font-bold inline-block bg-yellow-100 text-yellow-800';
            badge.innerText = 'MENUNGGU VERIFIKASI';
            noteObj.classList.add('hidden');
          } else if (data.status === 'accepted') {
            badge.className = 'px-3 py-1 rounded-full text-xs font-bold inline-block bg-green-100 text-green-800';
            badge.innerText = 'DITERIMA';
            noteObj.classList.add('hidden');
          } else {
            badge.className = 'px-3 py-1 rounded-full text-xs font-bold inline-block bg-red-100 text-red-800';
            badge.innerText = 'DITOLAK';
            if (data.note) {
              noteObj.innerText = "Alasan: " + data.note;
              noteObj.classList.remove('hidden');
            }
          }

        } else {
          document.getElementById('notFoundState').classList.remove('hidden');
        }
      } catch (error) {
        console.error(error);
        alert('Terjadi kesalahan sistem.');
      }
    }

    document.getElementById('checkCodeInput').addEventListener("keypress", function(event) {
      if (event.key === "Enter") searchStatus();
    });

    checkModal.addEventListener('click', function(e) {
      if (e.target === this) closeCheckModal();
    });
  </script>
</body>

</html>
