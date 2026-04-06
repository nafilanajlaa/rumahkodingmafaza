<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Formulir Pendaftaran - Rumah Koding Mafaza</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Inter', sans-serif;
    }
  </style>
</head>

<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col">

  <nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
    <div class="max-w-4xl mx-auto px-6 py-4 flex justify-between items-center">
      <a href="{{ url('/') }}"
        class="flex items-center gap-2 text-indigo-700 font-bold hover:bg-indigo-50 px-3 py-2 rounded-lg transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
        Kembali ke Beranda
      </a>
      <div class="hidden md:block text-gray-400 text-sm font-medium">
        Formulir Pendaftaran Online
      </div>
    </div>
  </nav>

  <div class="flex-grow py-12 px-6">
    <div class="max-w-3xl mx-auto">

      @if (session('success_register'))
        <div class="bg-white border border-green-100 rounded-3xl p-8 md:p-12 text-center shadow-xl shadow-green-100/50">
          <div
            class="w-20 h-20 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-6 animate-bounce">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
            </svg>
          </div>

          <h2 class="text-3xl font-bold text-gray-800 mb-2">Pendaftaran Berhasil!</h2>
          <p class="text-gray-600 mb-4 text-lg">
            Terima kasih, data pendaftaran <span
              class="font-bold text-gray-900">{{ session('success_register')['name'] }}</span> telah kami terima.
          </p>

          {{-- TAMBAHAN: Info Email --}}
          @if (session('success_register')['email'])
            <div
              class="inline-flex items-center gap-2 bg-blue-50 text-blue-700 px-4 py-2 rounded-lg mb-8 text-sm font-medium border border-blue-100">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                </path>
              </svg>
              Bukti pendaftaran telah dikirim ke: <strong>{{ session('success_register')['email'] }}</strong>
            </div>
          @endif

          <div class="bg-gray-50 p-6 rounded-2xl border border-gray-200 inline-block w-full max-w-sm mx-auto mb-8">
            <p class="text-xs text-gray-500 uppercase font-bold tracking-wider mb-2">Kode Registrasi Anda</p>
            <div class="flex items-center justify-center gap-3">
              <span class="text-4xl font-mono font-bold text-indigo-600 tracking-wider select-all">
                {{ session('success_register')['code'] }}
              </span>
            </div>
            <p class="text-xs text-red-500 mt-2 font-medium">*Harap simpan kode ini untuk cek status pendaftaran</p>
          </div>

          <div class="flex flex-col md:flex-row justify-center gap-4">
            <a href="{{ url('/') }}"
              class="px-8 py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">
              Kembali ke Beranda
            </a>
          </div>
        </div>
      @else
        <div class="text-center mb-10">
          <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-4 tracking-tight">
            Bergabung Bersama Kami! 🚀
          </h1>
          <p class="text-gray-500 text-lg max-w-xl mx-auto">
            Lengkapi formulir di bawah ini untuk mendaftarkan putra/putri Anda di kelas koding & robotik terbaik.
          </p>
        </div>

        <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden">

          <div class="bg-indigo-50 px-8 py-6 border-b border-indigo-100 flex items-start gap-4">
            <div class="bg-indigo-100 p-2 rounded-lg text-indigo-600 mt-1 hidden md:block">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                </path>
              </svg>
            </div>
            <div>
              <h3 class="font-bold text-lg text-indigo-900">Data Pendaftaran</h3>
              <p class="text-indigo-700/80 text-sm leading-relaxed">
                Kolom bertanda bintang (<span class="text-red-500 font-bold">*</span>) wajib diisi.
              </p>
            </div>
          </div>

          @if ($errors->any())
            <div class="mx-8 mt-8 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg">
              <div class="flex">
                <div class="flex-shrink-0">
                  <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd"
                      d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                      clip-rule="evenodd" />
                  </svg>
                </div>
                <div class="ml-3">
                  <h3 class="text-sm font-bold text-red-800">Mohon perbaiki kesalahan berikut:</h3>
                </div>
              </div>
            </div>
          @endif

          <form action="{{ route('registration.store') }}" method="POST" enctype="multipart/form-data"
            class="p-8 md:p-10 space-y-8">
            @csrf

            <div class="space-y-4">
              <label class="block text-sm font-bold text-gray-700 uppercase tracking-wide">
                Pilih Program Kelas <span class="text-red-500">*</span>
              </label>
              <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                  <svg class="h-5 w-5 text-gray-400 group-focus-within:text-indigo-500 transition" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                    </path>
                  </svg>
                </div>
                <select name="program_id"
                  class="w-full pl-11 pr-4 py-4 rounded-xl border border-gray-300 bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition appearance-none font-semibold cursor-pointer text-gray-700 @error('program_id') border-red-500 @enderror">
                  <option value="" disabled selected>-- Pilih Kelas yang Diminati --</option>
                  @foreach ($programs as $program)
                    <option value="{{ $program->id }}" {{ request('program') == $program->id ? 'selected' : '' }}>
                      {{ $program->title }} ({{ $program->age_group }}) - Biaya: Rp {{ $program->price }}
                    </option>
                  @endforeach
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-gray-500">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                  </svg>
                </div>
              </div>
              @error('program_id')
                <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
              @enderror
            </div>

            <hr class="border-gray-100">

            <div class="space-y-6">
              <h4 class="text-base font-bold text-gray-800 flex items-center gap-2">
                <span
                  class="bg-gray-100 text-gray-600 w-6 h-6 rounded-full flex items-center justify-center text-xs">1</span>
                Data Siswa
              </h4>

              <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="md:col-span-2">
                  <label class="block text-sm font-medium text-gray-600 mb-2">
                    Nama Lengkap Anak <span class="text-red-500">*</span>
                  </label>
                  <input type="text" name="student_name" value="{{ old('student_name') }}"
                    class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition placeholder-gray-300 @error('student_name') border-red-500 @enderror"
                    placeholder="Sesuai Akta Kelahiran">
                  @error('student_name')
                    <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                  @enderror
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-600 mb-2">
                    Usia (Tahun) <span class="text-red-500">*</span>
                  </label>
                  <input type="number" name="age" value="{{ old('age') }}"
                    class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition placeholder-gray-300 @error('age') border-red-500 @enderror"
                    placeholder="Contoh: 8">
                  @error('age')
                    <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                  @enderror
                </div>
              </div>
            </div>

            <div class="space-y-6">
              <h4 class="text-base font-bold text-gray-800 flex items-center gap-2">
                <span
                  class="bg-gray-100 text-gray-600 w-6 h-6 rounded-full flex items-center justify-center text-xs">2</span>
                Data Orang Tua / Wali
              </h4>

              <div>
                <label class="block text-sm font-medium text-gray-600 mb-2">
                  Nama Orang Tua <span class="text-red-500">*</span>
                </label>
                <input type="text" name="parent_name" value="{{ old('parent_name') }}"
                  class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition placeholder-gray-300 @error('parent_name') border-red-500 @enderror"
                  placeholder="Nama Ayah / Ibu">
                @error('parent_name')
                  <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                @enderror
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                  <label class="block text-sm font-medium text-gray-600 mb-2">
                    Nomor WhatsApp Aktif <span class="text-red-500">*</span>
                  </label>
                  <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                      <span class="text-gray-500 font-bold text-sm">+62</span>
                    </div>
                    <input type="text" name="whatsapp" value="{{ old('whatsapp') }}"
                      class="w-full pl-12 pr-4 py-3 rounded-xl border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition placeholder-gray-300 @error('whatsapp') border-red-500 @enderror"
                      placeholder="81234567890">
                  </div>
                  @error('whatsapp')
                    <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                  @enderror
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-600 mb-2">
                    Alamat Email <span class="text-red-500">*</span>
                  </label>
                  <input type="email" name="email" value="{{ old('email') }}"
                    class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition placeholder-gray-300 @error('email') border-red-500 @enderror"
                    placeholder="email@contoh.com">

                  <p class="text-xs text-gray-400 mt-1">Data pendaftaran akan dikirim lewat email.</p>

                  @error('email')
                    <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                  @enderror
                </div>
              </div>
            </div>

            <div class="bg-indigo-50/50 p-6 rounded-2xl border border-indigo-100 space-y-4">
              <h4 class="text-base font-bold text-indigo-900 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                </svg>
                Upload Bukti Pembayaran <span class="text-red-500">*</span>
              </h4>

              <p class="text-sm text-gray-600 leading-relaxed">
                Silakan transfer biaya pendaftaran sesuai harga kelas yang dipilih ke rekening berikut:<br>
                <span class="font-bold text-gray-800">BSI 1234-5678-90 a.n Rumah Koding Mafaza</span>
              </p>

              <div class="mt-2">
                <label for="payment_proof" class="block w-full cursor-pointer group">
                  <div
                    class="flex items-center gap-4 p-4 bg-white border-2 border-dashed border-indigo-200 rounded-xl group-hover:border-indigo-400 transition relative">
                    <div
                      class="w-10 h-10 bg-indigo-50 rounded-full flex items-center justify-center text-indigo-500 group-hover:bg-indigo-100 group-hover:text-indigo-600 transition flex-shrink-0">
                      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                      </svg>
                    </div>
                    <div class="flex-grow min-w-0">
                      <span id="file-label-text" class="block text-sm font-semibold text-gray-700 truncate">
                        Klik untuk upload bukti transfer
                      </span>
                      <span class="block text-xs text-gray-400">Format: JPG, PNG (Maks. 2MB)</span>
                    </div>
                  </div>
                  <input type="file" id="payment_proof" name="payment_proof" accept="image/*" class="hidden">
                </label>
              </div>
              @error('payment_proof')
                <p class="text-red-500 text-xs mt-2 font-medium">{{ $message }}</p>
              @enderror
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-600 mb-2">Catatan Tambahan (Opsional)</label>
              <textarea name="note" rows="3"
                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition placeholder-gray-300"
                placeholder="Tuliskan jika anak memiliki kebutuhan khusus atau catatan lainnya...">{{ old('note') }}</textarea>
            </div>

            <div class="pt-4">
              <button type="submit"
                class="w-full bg-indigo-600 text-white font-bold text-lg py-4 rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-200 transition transform active:scale-[0.99] flex items-center justify-center gap-2">
                Kirim Pendaftaran
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6">
                  </path>
                </svg>
              </button>
              <p class="text-center text-xs text-gray-400 mt-4">
                Dengan mendaftar, Anda menyetujui kebijakan privasi data kami.
              </p>
            </div>

          </form>
        </div>
      @endif

    </div>
  </div>

  <footer class="bg-white border-t border-gray-200 py-8 text-center mt-auto">
    <p class="text-gray-500 text-sm font-medium">&copy; 2026 Rumah Koding Mafaza. All rights reserved.</p>
  </footer>

  <script>
    const fileInput = document.getElementById('payment_proof');
    const fileLabelText = document.getElementById('file-label-text');

    fileInput.addEventListener('change', function() {
      if (this.files && this.files.length > 0) {
        fileLabelText.textContent = this.files[0].name;
        fileLabelText.classList.remove('text-gray-700');
        fileLabelText.classList.add('text-indigo-700', 'font-bold');
      } else {
        fileLabelText.textContent = 'Klik untuk upload bukti transfer';
        fileLabelText.classList.remove('text-indigo-700', 'font-bold');
        fileLabelText.classList.add('text-gray-700');
      }
    });
  </script>

</body>

</html>
