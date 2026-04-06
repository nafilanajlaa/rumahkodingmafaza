@extends('layouts.admin')

@section('title', 'Kelola Galeri')

@section('content')

  <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-8">
    <h2 class="text-xl font-bold text-gray-800 mb-4">Upload Foto Kegiatan Baru</h2>

    @if (session('success'))
      <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded-r" role="alert">
        <p>{{ session('success') }}</p>
      </div>
    @endif
    @if ($errors->any())
      <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded-r">
        <ul>
          @foreach ($errors->all() as $error)
            <li>- {{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('galleries.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-6">
      @csrf

      <div class="flex flex-col md:flex-row gap-6 items-start">

        <div class="w-full md:w-2/3 space-y-4">
          <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Judul Foto (Opsional)</label>
            <input type="text" name="title" placeholder="Contoh: Kegiatan Coding Dasar"
              class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">
          </div>

          <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Pilih Foto <span
                class="text-red-500">*</span></label>
            <input type="file" name="image" id="imageInput" accept="image/*" onchange="previewImage(event)" required
              class="w-full px-4 py-2 rounded-xl border border-gray-300 bg-gray-50 focus:border-indigo-500 outline-none file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition cursor-pointer">
            <p class="text-xs text-gray-500 mt-2">Format: JPG, PNG, GIF. Maks: 2MB.</p>
          </div>
        </div>

        <div class="w-full md:w-1/3 flex justify-center items-center">
          <div id="previewContainer"
            class="hidden w-full h-48 border-2 border-dashed border-gray-300 rounded-xl flex items-center justify-center overflow-hidden bg-gray-50 relative">
            <img id="imagePreview" src="" alt="Preview" class="w-full h-full object-cover">
            <div
              class="absolute inset-0 bg-black/50 flex items-center justify-center text-white text-xs opacity-0 hover:opacity-100 transition">
              Preview Upload
            </div>
          </div>
          <div id="placeholderPreview"
            class="w-full h-48 border-2 border-dashed border-gray-300 rounded-xl flex flex-col items-center justify-center text-gray-400 bg-gray-50">
            <svg class="w-10 h-10 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
              </path>
            </svg>
            <span class="text-sm">Preview akan muncul di sini</span>
          </div>
        </div>
      </div>

      <div class="flex justify-end border-t border-gray-100 pt-4">
        <button type="submit"
          class="bg-indigo-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-indigo-700 transition shadow-lg flex items-center gap-2 transform active:scale-95">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
          </svg>
          Simpan Foto
        </button>
      </div>
    </form>
  </div>

  <h3 class="text-lg font-bold text-gray-700 mb-4">Daftar Foto Tersimpan</h3>
  <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
    @forelse($galleries as $gallery)
      <div
        class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden group relative hover:shadow-md transition">

        <div class="h-48 overflow-hidden cursor-pointer relative"
          onclick="openModal('{{ asset('storage/' . $gallery->image_path) }}', '{{ $gallery->title }}')">
          <img src="{{ asset('storage/' . $gallery->image_path) }}" alt="{{ $gallery->title }}"
            class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500">
          <div
            class="absolute inset-0 bg-black/30 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path>
            </svg>
          </div>
        </div>

        <div class="p-4 flex justify-between items-center bg-white relative z-10 border-t border-gray-50">
          <span class="text-sm font-medium text-gray-600 truncate pr-2 w-3/4" title="{{ $gallery->title }}">
            {{ $gallery->title ?? 'Tanpa Judul' }}
          </span>

          <form action="{{ route('galleries.destroy', $gallery->id) }}" method="POST"
            onsubmit="return confirm('Yakin ingin menghapus foto ini?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-red-400 hover:text-red-600 p-2 rounded-full hover:bg-red-50 transition"
              title="Hapus Foto">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                </path>
              </svg>
            </button>
          </form>
        </div>
      </div>
    @empty
      <div class="col-span-full text-center py-16 bg-white rounded-2xl border border-dashed border-gray-200">
        <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
          </path>
        </svg>
        <p class="text-gray-500 font-medium">Belum ada foto di galeri.</p>
        <p class="text-gray-400 text-sm">Silakan upload foto kegiatan baru di atas.</p>
      </div>
    @endforelse
  </div>

  <div id="imageModal"
    class="fixed inset-0 z-50 hidden bg-black/90 backdrop-blur-sm flex items-center justify-center p-4 transition-opacity duration-300">
    <button onclick="closeModal()"
      class="absolute top-6 right-6 text-white/70 hover:text-white focus:outline-none transition">
      <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
      </svg>
    </button>

    <div class="relative max-w-5xl w-full max-h-screen flex flex-col items-center">
      <img id="modalImage" src="" alt="Full Size"
        class="max-w-full max-h-[85vh] rounded-lg shadow-2xl object-contain ring-4 ring-white/10">
      <p id="modalTitle" class="text-white mt-4 text-lg font-medium tracking-wide bg-black/50 px-4 py-2 rounded-full">
      </p>
    </div>
  </div>

  <script>
    // --- Fungsi Preview Upload ---
    function previewImage(event) {
      const input = event.target;
      const previewContainer = document.getElementById('previewContainer');
      const placeholder = document.getElementById('placeholderPreview');
      const imagePreview = document.getElementById('imagePreview');

      if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function(e) {
          imagePreview.src = e.target.result;
          previewContainer.classList.remove('hidden'); // Tampilkan gambar
          placeholder.classList.add('hidden'); // Sembunyikan placeholder
        }

        reader.readAsDataURL(input.files[0]);
      }
    }

    // --- Fungsi Buka Modal ---
    function openModal(imageSrc, title) {
      const modal = document.getElementById('imageModal');
      const modalImg = document.getElementById('modalImage');
      const modalTitle = document.getElementById('modalTitle');

      modalImg.src = imageSrc;
      modalTitle.innerText = title || ''; // Kosongkan jika tidak ada judul

      modal.classList.remove('hidden');
    }

    // --- Fungsi Tutup Modal ---
    function closeModal() {
      const modal = document.getElementById('imageModal');
      modal.classList.add('hidden');
      setTimeout(() => {
        document.getElementById('modalImage').src = ''; // Reset src agar tidak flash saat dibuka lagi
      }, 200);
    }

    // Tutup modal jika klik di area kosong (luar gambar)
    document.getElementById('imageModal').addEventListener('click', function(e) {
      if (e.target === this) {
        closeModal();
      }
    });

    // Tutup modal dengan tombol ESC
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        closeModal();
      }
    });
  </script>

@endsection
