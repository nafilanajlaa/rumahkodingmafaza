@extends('layouts.admin')

@section('title', 'Kelola Pendaftar')

@section('content')

  {{-- HEADER & PENCARIAN --}}
  <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
    <div>
      <h2 class="text-xl font-bold text-gray-800">Data Pendaftar Masuk</h2>
      <p class="text-sm text-gray-500">Kelola data & verifikasi bukti bayar.</p>
    </div>

    <form action="{{ route('registrations.index') }}" method="GET" class="relative w-full md:w-72">
      <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
        </svg>
      </div>
      <input type="text" name="search" value="{{ request('search') }}"
        class="block w-full pl-10 pr-4 py-2 border border-gray-300 rounded-xl leading-5 bg-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition duration-150 ease-in-out"
        placeholder="Cari Nama, Kode, atau Email...">
    </form>
  </div>

  @if (session('success'))
    <div
      class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-r shadow-sm flex justify-between items-center">
      <span>{{ session('success') }}</span>
      <button onclick="this.parentElement.remove()" class="text-green-700 font-bold">&times;</button>
    </div>
  @endif

  <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left text-gray-600">
        <thead class="bg-gray-50 text-gray-500 uppercase text-xs font-bold tracking-wider">
          <tr>
            <th class="px-6 py-4">Kode & Tanggal</th>
            <th class="px-6 py-4">Data Anak</th>
            <th class="px-6 py-4">Program</th>
            <th class="px-6 py-4">Kontak Ortu</th>
            <th class="px-6 py-4 text-center">Status</th>
            <th class="px-6 py-4 text-center">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          @forelse($registrations as $reg)
            <tr class="hover:bg-gray-50 transition duration-150">

              {{-- 1. Kode --}}
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="font-mono font-bold text-indigo-600 text-base">{{ $reg->registration_code }}</div>
                <div class="text-xs text-wrap text-gray-400 mt-1">{{ $reg->created_at->translatedFormat('D d M Y, H:i') }}
                  WIB</div>
              </td>

              {{-- 2. Data Anak --}}
              <td class="px-6 py-4">
                <div class="font-bold text-gray-800">{{ $reg->student_name }}</div>
                <div class="text-xs text-gray-500">{{ $reg->age }} Tahun</div>
              </td>

              {{-- 3. Program (UPDATED: Tanpa Pill, Teks Biasa) --}}
              <td class="px-6 py-4">
                @if ($reg->program)
                  {{-- Teks biasa tapi tebal dan berwarna --}}
                  <div class="font-bold text-indigo-700 mb-1 leading-snug">
                    {{ $reg->program->title }}
                  </div>
                @else
                  <span class="text-red-500 text-xs italic font-bold">Program dihapus</span>
                @endif

                {{-- Link Bukti Bayar --}}
                @if ($reg->payment_proof)
                  <a href="{{ asset('storage/' . $reg->payment_proof) }}" target="_blank"
                    class="inline-flex items-center gap-1 text-xs font-bold text-blue-600 hover:text-blue-800 hover:underline">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                      </path>
                    </svg>
                    Cek Bukti Bayar
                  </a>
                @else
                  <span class="text-xs text-red-400">Tidak ada bukti</span>
                @endif
              </td>

              {{-- 4. Kontak Ortu (UPDATED: WA Clickable) --}}
              <td class="px-6 py-4 text-sm max-w-[200px]">
                <div class="font-bold text-gray-700 truncate" title="{{ $reg->parent_name }}">{{ $reg->parent_name }}
                </div>

                {{-- WhatsApp Link --}}
                <div class="flex items-center gap-2 text-gray-500 mt-1 group">
                  <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                    </path>
                  </svg>

                  {{-- Logika mengubah 08xx jadi 628xx --}}
                  @php
                    $waNum = preg_replace('/^0/', '62', $reg->whatsapp);
                  @endphp

                  <a href="https://wa.me/{{ $waNum }}" target="_blank"
                    class="truncate hover:text-green-600 hover:underline font-medium transition" title="Chat WhatsApp">
                    {{ $reg->whatsapp }}
                  </a>

                  <svg
                    class="w-3 h-3 text-gray-300 group-hover:text-green-500 opacity-0 group-hover:opacity-100 transition"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                  </svg>
                </div>

                <div class="flex items-center gap-2 text-gray-500 mt-1">
                  <svg class="w-4 h-4 text-blue-400 flex-shrink-0" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                    </path>
                  </svg>
                  <span class="truncate" title="{{ $reg->email }}">{{ $reg->email }}</span>
                </div>
              </td>

              {{-- 5. Status --}}
              <td class="px-6 py-4 text-center">
                @if ($reg->status == 'pending')
                  <span
                    class="px-3 py-1 rounded-full text-xs font-bold bg-yellow-100 text-yellow-800 border border-yellow-200">Menunggu</span>
                @elseif($reg->status == 'accepted')
                  <span
                    class="px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800 border border-green-200">Diterima</span>
                @else
                  <span
                    class="px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800 border border-red-200">Ditolak</span>
                @endif
              </td>

              {{-- 6. Aksi --}}
              <td class="px-6 py-4 text-center">
                <div class="flex justify-center items-center gap-2">

                  {{-- TOMBOL DETAIL --}}
                  <button
                    onclick='openDetailModal(@json($reg), "{{ $reg->payment_proof ? asset('storage/' . $reg->payment_proof) : '' }}")'
                    class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition flex items-center justify-center border border-blue-200"
                    title="Lihat Detail">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                      </path>
                    </svg>
                  </button>

                  @if ($reg->status != 'accepted')
                    <form action="{{ route('registrations.update', $reg->id) }}" method="POST"
                      onsubmit="return confirm('Terima siswa ini?');">
                      @csrf @method('PUT')
                      <input type="hidden" name="status" value="accepted">
                      <button type="submit"
                        class="w-8 h-8 rounded-full bg-green-50 text-green-600 hover:bg-green-600 hover:text-white transition flex items-center justify-center border border-green-200"
                        title="Terima">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                          </path>
                        </svg>
                      </button>
                    </form>
                  @endif

                  @if ($reg->status != 'rejected')
                    <button onclick="openRejectModal('{{ $reg->id }}', '{{ $reg->student_name }}')"
                      class="w-8 h-8 rounded-full bg-red-50 text-red-600 hover:bg-red-600 hover:text-white transition flex items-center justify-center border border-red-200"
                      title="Tolak">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                      </svg>
                    </button>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center py-12 text-gray-400">
                <div class="flex flex-col items-center justify-center">
                  <svg class="w-12 h-12 mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                  </svg>
                  <p>Tidak ada data ditemukan.</p>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  {{-- MODAL DETAIL DATA --}}
  <div id="detailModal"
    class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl overflow-hidden flex flex-col max-h-[90vh]">

      {{-- Header Modal --}}
      <div class="bg-gray-50 px-6 py-4 border-b border-gray-100 flex justify-between items-center">
        <div>
          <h3 class="text-lg font-bold text-gray-800">Detail Pendaftaran</h3>
          <p class="text-xs text-gray-500 font-mono" id="modalCode">RKM-XXXXX</p>
        </div>
        <button onclick="closeDetailModal()" class="text-gray-400 hover:text-gray-600">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>

      {{-- Body Modal (Scrollable) --}}
      <div class="p-6 overflow-y-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

          {{-- Kolom Kiri: Data Teks --}}
          <div class="space-y-6">
            <div>
              <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Informasi Siswa</h4>
              <div class="bg-gray-50 p-4 rounded-xl space-y-3">
                <div>
                  <span class="block text-xs text-gray-500">Nama Lengkap</span>
                  <span class="font-bold text-gray-800 text-lg" id="modalName">-</span>
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <span class="block text-xs text-gray-500">Usia</span>
                    <span class="font-semibold text-gray-800" id="modalAge">-</span>
                  </div>
                  <div>
                    <span class="block text-xs text-gray-500">Program</span>
                    <span class="font-semibold text-indigo-600" id="modalProgram">-</span>
                  </div>
                </div>
              </div>
            </div>

            <div>
              <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Kontak Orang Tua</h4>
              <ul class="space-y-3">
                <li class="flex items-start gap-3">
                  <div class="bg-indigo-50 p-2 rounded-lg text-indigo-600"><svg class="w-4 h-4" fill="none"
                      stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg></div>
                  <div>
                    <span class="block text-xs text-gray-500">Nama Orang Tua</span>
                    <span class="font-semibold text-gray-800" id="modalParent">-</span>
                  </div>
                </li>
                <li class="flex items-start gap-3">
                  <div class="bg-green-50 p-2 rounded-lg text-green-600"><svg class="w-4 h-4" fill="none"
                      stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                      </path>
                    </svg></div>
                  <div>
                    <span class="block text-xs text-gray-500">WhatsApp</span>
                    <span class="font-semibold text-gray-800" id="modalWA">-</span>
                  </div>
                </li>
                <li class="flex items-start gap-3">
                  <div class="bg-blue-50 p-2 rounded-lg text-blue-600"><svg class="w-4 h-4" fill="none"
                      stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                      </path>
                    </svg></div>
                  <div>
                    <span class="block text-xs text-gray-500">Email</span>
                    <span class="font-semibold text-gray-800 break-all" id="modalEmail">-</span>
                  </div>
                </li>
              </ul>
            </div>

            <div>
              <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Catatan Tambahan</h4>
              <div class="bg-yellow-50 p-3 rounded-xl border border-yellow-100 text-sm text-yellow-800 italic"
                id="modalNote">
                Tidak ada catatan.
              </div>
            </div>

            {{-- Status Rejection jika ada --}}
            <div id="modalRejectionArea" class="hidden">
              <h4 class="text-xs font-bold text-red-400 uppercase tracking-wider mb-2">Alasan Penolakan</h4>
              <div class="bg-red-50 p-3 rounded-xl border border-red-100 text-sm text-red-800 font-bold"
                id="modalRejectionNote"></div>
            </div>
          </div>

          {{-- Kolom Kanan: Bukti Bayar --}}
          <div class="space-y-2">
            <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider">Bukti Pembayaran</h4>
            <div
              class="border-2 border-dashed border-gray-200 rounded-xl p-2 bg-gray-50 flex items-center justify-center min-h-[300px]">
              <img id="modalProofImg" src="" alt="Bukti Bayar"
                class="max-w-full h-auto rounded-lg shadow-sm hidden">
              <div id="modalNoProof" class="text-gray-400 text-sm hidden flex-col items-center">
                <svg class="w-10 h-10 mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                  </path>
                </svg>
                Tidak ada bukti pembayaran
              </div>
            </div>
            <div class="text-center mt-2">
              <a id="modalDownloadBtn" href="#" target="_blank"
                class="text-indigo-600 text-sm font-bold hover:underline hidden">
                Buka Gambar Ukuran Penuh &rarr;
              </a>
            </div>
          </div>

        </div>
      </div>

      {{-- Footer Modal --}}
      <div class="bg-gray-50 px-6 py-4 border-t border-gray-100 flex justify-end">
        <button onclick="closeDetailModal()"
          class="px-6 py-2 bg-gray-200 text-gray-700 font-bold rounded-lg hover:bg-gray-300 transition">Tutup</button>
      </div>
    </div>
  </div>

  {{-- MODAL TOLAK --}}
  <div id="rejectModal"
    class="fixed inset-0 z-50 hidden bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6">
      <h3 class="text-lg font-bold text-red-600 mb-4">Tolak Pendaftaran</h3>
      <p class="text-sm text-gray-600 mb-4">Tolak siswa <span id="studentNameDisplay" class="font-bold"></span>?</p>
      <form id="rejectForm" method="POST">
        @csrf @method('PUT')
        <input type="hidden" name="status" value="rejected">
        <textarea name="rejection_note" rows="3"
          class="w-full px-3 py-2 border border-gray-300 rounded-xl mb-4 focus:ring-2 focus:ring-red-200 focus:border-red-400 outline-none"
          placeholder="Alasan penolakan..." required></textarea>
        <div class="flex justify-end gap-3">
          <button type="button" onclick="closeRejectModal()"
            class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg font-bold hover:bg-gray-200 transition">Batal</button>
          <button type="submit"
            class="px-4 py-2 bg-red-600 text-white rounded-lg font-bold hover:bg-red-700 transition">Tolak</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    // --- DETAIL MODAL LOGIC ---
    function openDetailModal(data, proofUrl) {
      // Isi Data Teks
      document.getElementById('modalCode').innerText = data.registration_code;
      document.getElementById('modalName').innerText = data.student_name;
      document.getElementById('modalAge').innerText = data.age + " Tahun";
      document.getElementById('modalProgram').innerText = data.program ? data.program.title : 'Program Dihapus';
      document.getElementById('modalParent').innerText = data.parent_name;
      document.getElementById('modalWA').innerText = data.whatsapp;
      document.getElementById('modalEmail').innerText = data.email;

      const noteEl = document.getElementById('modalNote');
      if (data.note) {
        noteEl.innerText = '"' + data.note + '"';
        noteEl.classList.remove('text-gray-400', 'italic');
      } else {
        noteEl.innerText = "Tidak ada catatan tambahan.";
        noteEl.classList.add('text-gray-400', 'italic');
      }

      // Rejection Note Logic
      const rejectArea = document.getElementById('modalRejectionArea');
      if (data.status === 'rejected' && data.rejection_note) {
        rejectArea.classList.remove('hidden');
        document.getElementById('modalRejectionNote').innerText = data.rejection_note;
      } else {
        rejectArea.classList.add('hidden');
      }

      // Logic Gambar
      const img = document.getElementById('modalProofImg');
      const noProof = document.getElementById('modalNoProof');
      const downloadBtn = document.getElementById('modalDownloadBtn');

      if (proofUrl) {
        img.src = proofUrl;
        img.classList.remove('hidden');
        noProof.classList.add('hidden');

        downloadBtn.href = proofUrl;
        downloadBtn.classList.remove('hidden');
      } else {
        img.classList.add('hidden');
        noProof.classList.remove('hidden');
        noProof.style.display = 'flex';
        downloadBtn.classList.add('hidden');
      }

      document.getElementById('detailModal').classList.remove('hidden');
    }

    function closeDetailModal() {
      document.getElementById('detailModal').classList.add('hidden');
    }

    // --- REJECT MODAL LOGIC ---
    function openRejectModal(id, name) {
      document.getElementById('studentNameDisplay').innerText = name;
      let url = "{{ route('registrations.update', ':id') }}".replace(':id', id);
      document.getElementById('rejectForm').action = url;
      document.getElementById('rejectModal').classList.remove('hidden');
    }

    function closeRejectModal() {
      document.getElementById('rejectModal').classList.add('hidden');
    }
  </script>
@endsection
