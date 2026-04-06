@extends('layouts.admin')

@section('title', 'Kelola Profil Lembaga')

@section('content')

  <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">

    <div class="mb-6">
      <h2 class="text-xl font-bold text-gray-800">Edit Informasi "Tentang Kami"</h2>
      <p class="text-sm text-gray-500">Data ini akan tampil di halaman depan website.</p>
    </div>

    @if (session('success'))
      <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-r">
        {{ session('success') }}
      </div>
    @endif

    <form action="{{ route('profile.update') }}" method="POST" class="space-y-6">
      @csrf
      @method('PUT')

      <div>
        <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi Singkat <span
            class="text-red-500">*</span></label>
        <textarea name="description" rows="4" required
          class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">{{ old('description', $profile->description ?? '') }}</textarea>
        <p class="text-xs text-gray-400 mt-1">Teks yang muncul di bawah judul "Tentang Kami".</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block text-sm font-bold text-indigo-700 mb-2">Visi <span class="text-red-500">*</span></label>
          <textarea name="vision" rows="6" required
            class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">{{ old('vision', $profile->vision ?? '') }}</textarea>
        </div>

        <div>
          <label class="block text-sm font-bold text-emerald-700 mb-2">Misi <span class="text-red-500">*</span></label>
          <textarea name="mission" rows="6" required
            class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none transition font-medium text-gray-700 bg-white"
            placeholder="Tulis misi poin per poin...">{{ old('mission', $profile->mission ?? '') }}</textarea>
          <p class="text-xs text-gray-500 mt-1">
            <strong>Tips:</strong> Cukup tekan <strong>Enter</strong> untuk membuat poin baru. Tidak perlu mengetik simbol
            angka atau titik.
          </p>
        </div>
      </div>

      <div class="flex justify-end pt-4 border-t border-gray-100">
        <button type="submit"
          class="bg-indigo-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-indigo-700 transition shadow-lg flex items-center gap-2 transform active:scale-95">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
          </svg>
          Simpan Perubahan
        </button>
      </div>

    </form>
  </div>

@endsection
