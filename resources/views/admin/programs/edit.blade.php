@extends('layouts.admin')

@section('title', 'Edit Data Kelas')

@section('content')

  <div class="max-w-4xl mx-auto">
    <a href="{{ route('programs.index') }}"
      class="inline-flex items-center text-gray-500 hover:text-indigo-600 mb-6 transition font-medium">
      <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
      </svg>
      Kembali ke Daftar Kelas
    </a>

    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
      <h2 class="text-2xl font-bold text-gray-800 mb-6">Edit Data Kelas</h2>

      <form action="{{ route('programs.update', $program->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Program <span
                class="text-red-500">*</span></label>
            <input type="text" name="title" value="{{ old('title', $program->title) }}" required
              class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition @error('title') border-red-500 @enderror">
            @error('title')
              <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
            @enderror
          </div>
          <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Label Usia <span
                class="text-red-500">*</span></label>
            <input type="text" name="age_group" value="{{ old('age_group', $program->age_group) }}" required
              class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition uppercase @error('age_group') border-red-500 @enderror">
            @error('age_group')
              <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
            @enderror
          </div>
        </div>

        <div class="p-4 bg-gray-50 rounded-xl border border-gray-200 space-y-4">
          <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wide">Detail Jadwal & Pengajar</h3>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
              <label class="block text-sm font-bold text-gray-700 mb-2">Hari <span class="text-red-500">*</span></label>
              <select name="day" required
                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-indigo-500 outline-none transition bg-white @error('day') border-red-500 @enderror">
                @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $day)
                  <option value="{{ $day }}" {{ old('day', $program->day) == $day ? 'selected' : '' }}>
                    {{ $day }}</option>
                @endforeach
              </select>
              @error('day')
                <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
              @enderror
            </div>
            <div>
              <label class="block text-sm font-bold text-gray-700 mb-2">Jam Mulai (WIB) <span
                  class="text-red-500">*</span></label>
              <input type="time" name="time_start" value="{{ old('time_start', $program->time_start) }}" required
                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-indigo-500 outline-none transition @error('time_start') border-red-500 @enderror">
              @error('time_start')
                <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
              @enderror
            </div>
            <div>
              <label class="block text-sm font-bold text-gray-700 mb-2">Jam Selesai (WIB) <span
                  class="text-red-500">*</span></label>
              <input type="time" name="time_end" value="{{ old('time_end', $program->time_end) }}" required
                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-indigo-500 outline-none transition @error('time_end') border-red-500 @enderror">
              @error('time_end')
                <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
              @enderror
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-bold text-gray-700 mb-2">Nama Pengajar <span
                  class="text-red-500">*</span></label>
              <input type="text" name="teacher" value="{{ old('teacher', $program->teacher) }}" required
                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-indigo-500 outline-none transition @error('teacher') border-red-500 @enderror">
              @error('teacher')
                <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
              @enderror
            </div>
            <div>
              <label class="block text-sm font-bold text-gray-700 mb-2">Biaya / Harga <span
                  class="text-red-500">*</span></label>
              <input type="text" name="price" value="{{ old('price', $program->price) }}" required
                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-indigo-500 outline-none transition @error('price') border-red-500 @enderror">
              @error('price')
                <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
              @enderror
            </div>
          </div>
        </div>

        <div>
          <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi Singkat <span
              class="text-red-500">*</span></label>
          <textarea name="description" rows="3" placeholder="Jelaskan apa yang dipelajari di kelas ini..." required
            class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition @error('description') border-red-500 @enderror">{{ old('description', $program->description) }}</textarea>
          @error('description')
            <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
          @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
          <div>
            <label class="block text-sm font-bold text-gray-700 mb-3">Warna Kartu <span
                class="text-red-500">*</span></label>
            <div class="flex flex-wrap gap-4">
              @foreach (['emerald' => 'Hijau', 'sky' => 'Biru', 'violet' => 'Ungu', 'pink' => 'Pink', 'orange' => 'Orange'] as $color => $label)
                <label class="cursor-pointer group">
                  <input type="radio" name="color_theme" value="{{ $color }}" class="peer sr-only"
                    {{ old('color_theme', $program->color_theme) == $color ? 'checked' : '' }}>
                  <div
                    class="w-12 h-12 rounded-full bg-{{ $color }}-400 border-4 border-white shadow peer-checked:ring-2 peer-checked:ring-offset-2 peer-checked:ring-{{ $color }}-500 transition group-hover:scale-110">
                  </div>
                  <span
                    class="block text-xs text-center mt-1 font-medium text-gray-500 group-hover:text-{{ $color }}-600">{{ $label }}</span>
                </label>
              @endforeach
            </div>
            @error('color_theme')
              <p class="text-red-500 text-xs mt-1 font-medium">Pilih salah satu warna.</p>
            @enderror
          </div>

          <div class="flex items-center gap-3 bg-gray-50 p-4 rounded-xl border border-gray-200">
            <label class="relative inline-flex items-center cursor-pointer">
              <input type="checkbox" name="is_active" value="1" class="sr-only peer"
                {{ $program->is_active ? 'checked' : '' }}>
              <div
                class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600">
              </div>
            </label>
            <div>
              <span class="block text-sm font-bold text-gray-700">Tampilkan Kelas Ini?</span>
              <span class="block text-xs text-gray-500">Jika dimatikan, kelas tidak akan muncul di halaman depan.</span>
            </div>
          </div>
        </div>

        <div class="flex justify-end pt-6 border-t border-gray-100">
          <button type="submit"
            class="bg-indigo-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-indigo-700 transition shadow-lg transform active:scale-95">
            Simpan Perubahan
          </button>
        </div>

      </form>
    </div>
  </div>

@endsection
