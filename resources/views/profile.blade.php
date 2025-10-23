@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<div class="max-w-3xl mx-auto py-8">

  <!-- Header -->
  <header class="bg-white rounded-xl shadow p-6 flex items-center gap-6">
    <div class="w-20 h-20 rounded-full flex items-center justify-center text-white text-2xl font-bold"
         style="background: linear-gradient(135deg,#0ea5a4,#6366f1);">
      {{ strtoupper(substr($username ?? 'U', 0, 1)) }}
    </div>

    <div class="flex-1">
      <h1 class="text-2xl font-semibold text-gray-900">{{ $username ?? 'Pengguna' }}</h1>
      <p class="text-sm text-gray-500">Informasi akun</p>
    </div>

    <div class="text-sm text-right">
      <a href="{{ route('dashboard') }}?username={{ urlencode($username) }}" class="inline-block px-3 py-1 rounded-md bg-gradient-to-r from-teal-600 to-indigo-600 text-white text-sm">Dashboard</a>
    </div>
  </header>

  <!-- Informasi Akun -->
  <section class="mt-6 bg-white rounded-xl shadow p-6">
    <h2 class="text-lg font-medium text-gray-800 mb-4">Informasi Akun</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm text-gray-700">
      <div>
        <div class="text-xs text-gray-500">Username</div>
        <div class="font-semibold text-gray-900">{{ $username ?? '-' }}</div>
      </div>

      <div>
        <div class="text-xs text-gray-500">Role</div>
        <div class="font-semibold text-gray-900">Mahasiswa</div>
      </div>

      <div>
        <div class="text-xs text-gray-500">Fakultas</div>
        <div class="font-semibold text-gray-900">Ilmu Komputer</div>
      </div>

      <div>
        <div class="text-xs text-gray-500">Program Studi</div>
        <div class="font-semibold text-gray-900">S1 Teknologi Informasi</div>
      </div>
    </div>

    <div class="mt-6">
      <form action="{{ route('login') }}" method="GET" class="inline">
        <button type="submit" class="px-4 py-2 rounded-md bg-red-600 text-white text-sm">Logout</button>
      </form>
    </div>
  </section>

  <div class="text-center text-xs text-gray-400 mt-6">© 2025 Class Management</div>
</div>
@endsection
