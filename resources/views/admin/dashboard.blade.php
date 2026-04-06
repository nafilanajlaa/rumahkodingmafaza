@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

  <div class="mb-8">
    <h2 class="text-2xl font-bold text-gray-800">Halo, Admin! 👋</h2>
    <p class="text-gray-500">Berikut adalah ringkasan aktivitas di website Rumah Koding Mafaza.</p>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

    {{-- KARTU 1: TOTAL PENDAFTAR --}}
    <div class="bg-white p-6 rounded-2xl shadow-sm border-l-4 border-emerald-400 flex items-center justify-between">
      <div>
        <p class="text-gray-500 text-sm font-medium">Total Pendaftar</p>
        <h3 class="text-3xl font-bold text-gray-800 mt-1">{{ $registrantsCount }}</h3>

        {{-- Indikator Dinamis --}}
        @if ($newRegistrantsCount > 0)
          <p class="text-emerald-600 text-xs mt-2 font-semibold flex items-center gap-1">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6">
              </path>
            </svg>
            +{{ $newRegistrantsCount }} minggu ini
          </p>
        @else
          <p class="text-gray-400 text-xs mt-2">Tidak ada pendaftar baru minggu ini</p>
        @endif
      </div>
      <div class="p-3 bg-emerald-50 rounded-full text-emerald-600">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
          </path>
        </svg>
      </div>
    </div>

    {{-- KARTU 2: KELAS AKTIF --}}
    <div class="bg-white p-6 rounded-2xl shadow-sm border-l-4 border-sky-400 flex items-center justify-between">
      <div>
        <p class="text-gray-500 text-sm font-medium">Kelas Aktif</p>
        <h3 class="text-3xl font-bold text-gray-800 mt-1">{{ $activeProgramsCount }}</h3>
        <p class="text-sky-600 text-xs mt-2 font-semibold">Program tersedia saat ini</p>
      </div>
      <div class="p-3 bg-sky-50 rounded-full text-sky-600">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
          </path>
        </svg>
      </div>
    </div>

    {{-- KARTU 3: DOKUMENTASI --}}
    <div class="bg-white p-6 rounded-2xl shadow-sm border-l-4 border-violet-400 flex items-center justify-between">
      <div>
        <p class="text-gray-500 text-sm font-medium">Dokumentasi</p>
        <h3 class="text-3xl font-bold text-gray-800 mt-1">{{ $galleriesCount }}</h3>
        <p class="text-violet-600 text-xs mt-2 font-semibold">Foto kegiatan tersimpan</p>
      </div>
      <div class="p-3 bg-violet-50 rounded-full text-violet-600">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
          </path>
        </svg>
      </div>
    </div>

  </div>

  {{-- TABEL PENDAFTAR TERBARU (DATA ASLI) --}}
  <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
      <h3 class="font-bold text-gray-800">Pendaftar Terbaru</h3>
      <a href="{{ route('registrations.index') }}" class="text-sm text-primary font-semibold hover:underline">Lihat
        Semua</a>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-sm text-gray-600">
        <thead class="bg-gray-50 text-gray-500 font-bold uppercase text-xs">
          <tr>
            <th class="px-6 py-3">Nama Anak</th>
            <th class="px-6 py-3">Kelas</th>
            <th class="px-6 py-3">Tanggal Daftar</th>
            <th class="px-6 py-3">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          @forelse($latestRegistrations as $reg)
            <tr class="hover:bg-gray-50 transition">
              <td class="px-6 py-4 font-medium text-gray-800">{{ $reg->student_name }}</td>
              <td class="px-6 py-4">
                @if ($reg->program)
                  {{ $reg->program->title }}
                @else
                  <span class="text-red-400 italic">Program dihapus</span>
                @endif
              </td>
              <td class="px-6 py-4">{{ $reg->created_at->translatedFormat('d M Y') }}</td>
              <td class="px-6 py-4">
                @if ($reg->status == 'pending')
                  <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs font-bold">Pending</span>
                @elseif($reg->status == 'accepted')
                  <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold">Diterima</span>
                @else
                  <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-bold">Ditolak</span>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="text-center py-6 text-gray-400">Belum ada data pendaftar.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

@endsection
