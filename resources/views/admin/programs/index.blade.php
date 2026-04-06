@extends('layouts.admin')

@section('title', 'Kelola Data Kelas')

@section('content')

  <div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-bold text-gray-800">Daftar Kelas & Jadwal</h2>
    <a href="{{ route('programs.create') }}"
      class="bg-indigo-600 text-white px-6 py-2 rounded-xl font-bold hover:bg-indigo-700 transition flex items-center gap-2 shadow-lg">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
      </svg>
      Tambah Kelas
    </a>
  </div>

  @if (session('success'))
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-r">
      {{ session('success') }}
    </div>
  @endif

  <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left text-gray-600">
        <thead class="bg-gray-50 text-gray-500 uppercase text-xs font-bold tracking-wider">
          <tr>
            <th class="px-6 py-4">Program & Usia</th>
            <th class="px-6 py-4">Jadwal & Pengajar</th>
            <th class="px-6 py-4">Biaya</th>
            <th class="px-6 py-4 text-center">Status</th>
            <th class="px-6 py-4 text-center">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          @foreach ($programs as $program)
            <tr class="hover:bg-gray-50 transition duration-150">
              <td class="px-6 py-4">
                <div class="font-bold text-gray-800">{{ $program->title }}</div>
                <span
                  class="inline-block bg-gray-100 text-gray-600 px-2 py-0.5 rounded text-xs font-bold border border-gray-200 mt-1">
                  {{ $program->age_group }}
                </span>
              </td>

              <td class="px-6 py-4">
                <div class="text-sm font-semibold text-gray-700">
                  {{ $program->day }}, {{ date('H:i', strtotime($program->time_start)) }} -
                  {{ date('H:i', strtotime($program->time_end)) }} WIB
                </div>
                <div class="text-xs text-gray-500 mt-1 flex items-center gap-1">
                  <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                  </svg>
                  {{ $program->teacher }}
                </div>
              </td>

              <td class="px-6 py-4 font-medium text-emerald-600">
                {{ $program->price }}
              </td>

              <td class="px-6 py-4 text-center">
                @if ($program->is_active)
                  <span class="px-2 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800">Aktif</span>
                @else
                  <span class="px-2 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-500">Nonaktif</span>
                @endif
              </td>

              <td class="px-6 py-4 text-center">
                <div class="flex justify-center space-x-2">
                  <a href="{{ route('programs.edit', $program->id) }}"
                    class="text-indigo-600 hover:bg-indigo-50 p-2 rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                      </path>
                    </svg>
                  </a>
                  <form action="{{ route('programs.destroy', $program->id) }}" method="POST"
                    onsubmit="return confirm('Hapus data ini?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-red-600 hover:bg-red-50 p-2 rounded-lg transition">
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                        </path>
                      </svg>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
@endsection
