<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title') - Admin Panel</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: '#4338ca',
            secondary: '#64748b',
          }
        }
      }
    }
  </script>

  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Inter', sans-serif;
    }
  </style>
</head>

<body class="bg-gray-100 text-gray-800">

  <div class="flex h-screen overflow-hidden">

    <aside id="sidebar"
      class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-gray-200 transform -translate-x-full transition-transform duration-300 md:translate-x-0 md:static md:inset-0 flex flex-col">

      <div class="flex items-center justify-center h-16 border-b border-gray-200 bg-white flex-shrink-0">
        <span class="text-xl font-extrabold text-primary tracking-tight">Admin Panel</span>
      </div>

      <nav class="p-4 space-y-2 overflow-y-auto flex-grow">

        <a href="{{ url('/dashboard') }}"
          class="flex items-center px-4 py-3 rounded-xl transition-colors {{ Request::is('dashboard') ? 'bg-indigo-50 text-primary font-bold' : 'text-gray-600 hover:bg-gray-50 hover:text-primary' }}">
          <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z">
            </path>
          </svg>
          Dashboard
        </a>

        <a href="{{ route('profile.index') }}"
          class="flex items-center px-4 py-3 rounded-xl transition-colors {{ Request::is('profile*') ? 'bg-indigo-50 text-primary font-bold' : 'text-gray-600 hover:bg-gray-50 hover:text-primary' }}">
          <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
            </path>
          </svg>
          Profile
        </a>

        <a href="{{ url('/programs') }}"
          class="flex items-center px-4 py-3 rounded-xl transition-colors {{ Request::is('programs*') ? 'bg-indigo-50 text-primary font-bold' : 'text-gray-600 hover:bg-gray-50 hover:text-primary' }}">
          <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
            </path>
          </svg>
          Data Kelas
        </a>

        <a href="{{ url('/galleries') }}"
          class="flex items-center px-4 py-3 rounded-xl transition-colors {{ Request::is('galleries*') ? 'bg-indigo-50 text-primary font-bold' : 'text-gray-600 hover:bg-gray-50 hover:text-primary' }}">
          <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
            </path>
          </svg>
          Galeri Kegiatan
        </a>

        <a href="{{ url('/registrations') }}"
          class="flex items-center px-4 py-3 rounded-xl transition-colors {{ Request::is('registrations*') ? 'bg-indigo-50 text-primary font-bold' : 'text-gray-600 hover:bg-gray-50 hover:text-primary' }}">
          <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
            </path>
          </svg>

          Pendaftaran

          {{-- LOGIC BADGE: Hanya muncul jika ada data pending (> 0) --}}
          @if (isset($pendingCount) && $pendingCount > 0)
            <span
              class="ml-auto bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full shadow-sm animate-pulse">
              {{ $pendingCount }}
            </span>
          @endif
        </a>

      </nav>

      <div class="p-4 border-t border-gray-200">
        <form action="{{ route('logout') }}" method="POST">
          @csrf
          <button type="submit"
            class="w-full flex items-center px-4 py-3 rounded-xl text-red-600 hover:bg-red-50 transition-colors font-medium">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
            </svg>
            Keluar
          </button>
        </form>
      </div>

    </aside>

    <div class="flex-1 flex flex-col overflow-hidden relative">

      <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-6">
        <button id="sidebar-toggle" class="md:hidden text-gray-500 focus:outline-none">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
          </svg>
        </button>

        <div class="font-bold text-gray-700 hidden md:block">@yield('title')</div>

        <div class="flex items-center space-x-3">
          <div class="text-right hidden md:block">
            <div class="text-sm font-bold text-gray-800">Administrator</div>
            <div class="text-xs text-gray-500">Rumah Koding Mafaza</div>
          </div>
          <div
            class="h-10 w-10 bg-indigo-100 rounded-full flex items-center justify-center text-primary font-bold shadow-sm">
            A
          </div>
        </div>
      </header>

      <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">
        @yield('content')
      </main>

    </div>

    <div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden md:hidden glass"></div>

  </div>

  <script>
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('sidebar-toggle');
    const overlay = document.getElementById('sidebar-overlay');

    function toggleSidebar() {
      sidebar.classList.toggle('-translate-x-full');
      overlay.classList.toggle('hidden');
    }

    if (toggleBtn) toggleBtn.addEventListener('click', toggleSidebar);
    if (overlay) overlay.addEventListener('click', toggleSidebar);
  </script>
</body>

</html>
