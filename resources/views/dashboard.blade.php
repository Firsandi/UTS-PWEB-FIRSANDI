{{-- resources/views/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

  <!-- Header -->
  <header class="bg-white rounded-xl shadow p-6 flex items-center justify-between">
    <div>
      <h1 class="text-2xl font-semibold text-gray-900">Selamat datang, {{ $username }}</h1>
      <p class="text-sm text-gray-500">Ringkasan singkat aktivitas akademikmu.</p>
    </div>
    <div class="text-right">
      <div class="text-sm text-teal-700 bg-teal-50 px-5 py-1 pl-5 rounded">{{ $hariIndo ?? $hariIni }}</div>
      <a href="{{ route('profile') }}?username={{ urlencode($username) }}" class="inline-block mt-3 px-4 py-2 bg-gradient-to-r from-teal-600 to-indigo-600 text-white rounded hover:opacity-95 text-sm">Lihat Profile</a>    </div>
  </header>

  <!-- Main area: Jadwal hari ini + Quick actions -->
  <main class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Jadwal hari ini (kolom kiri, lebar 2) -->
    <section class="md:col-span-2 bg-white rounded-xl shadow p-6">
      <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-medium text-gray-800">Jadwal hari ini</h2>
        <a href="{{ route('pengelolaan') }}" class="text-sm text-teal-600 hover:underline">Lihat semua</a>
      </div>

      @if(!empty($jadwalHariIni) && count($jadwalHariIni) > 0)
        <ul class="space-y-3">
          @foreach($jadwalHariIni as $j)
            @php
              [$start, $end] = array_map('trim', explode('-', $j['jam']));
              $now = date('H:i');
              $ongoing = ($now >= $start && $now <= $end);
            @endphp
            <li class="flex items-start gap-4 p-4 rounded-lg border {{ $ongoing ? 'border-emerald-200 bg-emerald-50' : 'border-gray-100 bg-white' }}">
              <div class="w-10 h-10 flex items-center justify-center rounded-full bg-indigo-100 text-indigo-700 font-semibold">
                {{ strtoupper(substr($j['mata_kuliah'],0,1)) }}
              </div>
              <div class="flex-1">
                <div class="flex items-center justify-between">
                  <p class="font-medium text-gray-800">{{ $j['mata_kuliah'] }}</p>
                  @if($ongoing)
                    <span class="text-xs text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded">Sedang berlangsung</span>
                  @endif
                </div>
                <p class="text-sm text-gray-600">{{ $j['jam'] }} • {{ $j['ruang'] }}</p>
                <div class="mt-2">
                  @if($j['jenis'] === 'Praktikum')
                    <span class="text-xs bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded">Praktikum</span>
                  @else
                    <span class="text-xs bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded">Kuliah</span>
                  @endif
                </div>
              </div>
            </li>
          @endforeach
        </ul>
      @else
        <p class="text-sm text-gray-500">Tidak ada jadwal untuk hari ini.</p>
      @endif

      <!-- Ringkasan Mingguan sederhana -->
      @if(!empty($ringkasanMingguan))
      <div class="mt-6 bg-gray-50 rounded p-4">
        <h3 class="text-sm font-medium text-gray-800 mb-2">Ringkasan Mingguan (jumlah sesi per hari)</h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-sm text-gray-700">
          @foreach($ringkasanMingguan as $hari => $count)
            <div class="px-3 py-2 bg-white rounded shadow-sm">
              <div class="text-xs text-gray-500">{{ $hari }}</div>
              <div class="font-semibold text-gray-900">{{ $count }}</div>
            </div>
          @endforeach
        </div>
      </div>
      @endif

    </section>

    <!-- Quick actions (kolom kanan, lebar 1) -->
    <aside class="bg-white rounded-xl shadow p-6 flex flex-col gap-3">
      <h3 class="text-sm font-medium text-gray-800">Tindakan cepat</h3>
      <a href="{{ route('pengelolaan') }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 bg-gradient-to-r from-teal-600 to-indigo-600 text-white rounded hover:opacity-95">
        <span class="text-sm">Lihat Pengelolaan</span>
      </a>
      <a href="{{ route('pengelolaan') }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 bg-gray-100 text-gray-800 rounded hover:bg-gray-200">
        <span class="text-sm">Kehadiran</span>
      </a>

      <div class="mt-auto text-xs text-gray-400">
        Tip: gunakan halaman Pengelolaan untuk melihat statistik lengkap dan jadwal mingguan.
      </div>
    </aside>
  </main>
</div>
@endsection
