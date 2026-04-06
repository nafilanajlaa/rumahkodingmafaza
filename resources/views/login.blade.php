@extends('layouts.app')

@section('title', 'Login Admin')

@section('content')

  <section class="bg-animasi-gradasi min-h-screen flex items-center justify-center p-6 relative overflow-hidden">

    <div class="absolute top-10 left-10 opacity-20 text-white animate-float-slow">
      <svg class="w-32 h-32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
      </svg>
    </div>
    <div class="absolute bottom-10 right-10 opacity-20 text-white animate-float-medium">
      <svg class="w-40 h-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
          d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
      </svg>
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
    </style>

    <div
      class="bg-white/95 backdrop-blur-sm p-8 md:p-10 rounded-3xl shadow-2xl w-full max-w-md relative z-10 border border-white/50">

      <div class="text-center mb-6">
        <h1 class="text-2xl font-extrabold text-primary mb-2">Selamat Datang</h1>
        <p class="text-gray-500 text-sm">Masuk untuk mengelola data website</p>
      </div>

      @if ($errors->any())
        <div class="mb-6 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r shadow-sm text-sm" role="alert">
          <p class="font-bold">Gagal Masuk!</p>
          <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('login') }}" method="POST" class="space-y-5">
        @csrf

        <div>
          <label class="block text-sm font-bold text-gray-700 mb-2 ml-1">Username</label>
          <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
              </svg>
            </div>

            <input type="text" name="username" value="{{ old('username') }}" placeholder="Masukkan username" required
              class="w-full pl-12 pr-4 py-3 rounded-xl border-2 outline-none transition font-medium bg-gray-50 focus:bg-white
                           @error('username') border-red-500 focus:border-red-500 text-red-900 placeholder-red-300 @else border-gray-100 focus:border-primary text-gray-700 @enderror">
          </div>
          @error('username')
            <p class="text-red-500 text-xs font-semibold mt-1 ml-1">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label class="block text-sm font-bold text-gray-700 mb-2 ml-1">Password</label>
          <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                </path>
              </svg>
            </div>

            <input type="password" name="password" placeholder="••••••••" required
              class="w-full pl-12 pr-4 py-3 rounded-xl border-2 outline-none transition font-medium bg-gray-50 focus:bg-white
                           @error('password') border-red-500 focus:border-red-500 text-red-900 placeholder-red-300 @else border-gray-100 focus:border-primary text-gray-700 @enderror">
          </div>
          @error('password')
            <p class="text-red-500 text-xs font-semibold mt-1 ml-1">{{ $message }}</p>
          @enderror
        </div>

        <button type="submit"
          class="w-full bg-primary text-white py-4 rounded-xl font-bold text-lg hover:bg-indigo-800 transition shadow-lg transform active:scale-95 flex justify-center items-center gap-2 group">
          Masuk Dashboard
          <svg class="w-5 h-5 group-hover:translate-x-1 transition" fill="none" stroke="currentColor"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
          </svg>
        </button>

      </form>

      <div class="mt-8 text-center">
        <a href="{{ url('/') }}"
          class="text-sm text-gray-400 hover:text-primary transition flex items-center justify-center gap-1">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
          </svg>
          Kembali ke Beranda
        </a>
      </div>
    </div>
  </section>

@endsection
