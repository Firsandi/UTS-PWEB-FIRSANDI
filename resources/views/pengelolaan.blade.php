@extends('layouts.app')

@section('title', 'Pengelolaan')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

  <!-- Header -->
  <header class="bg-white rounded-lg shadow-sm p-5 flex items-center justify-between">
    <div>
      <h1 class="text-2xl font-semibold text-gray-900">Pengelolaan</h1>
      <p class="text-sm text-gray-500">Statistik kehadiran per kelas dan jadwal mingguan</p>
    </div>
    <div class="text-sm text-teal-700 bg-teal-50 px-3 py-1 rounded-md">Ringkasan Mingguan</div>
  </header>

  <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Ringkasan Kehadiran (final) -->
    <aside class="lg:col-span-1 bg-white rounded-lg shadow-sm p-5">
      <h3 class="text-sm font-medium text-gray-800 mb-4">Ringkasan Kehadiran</h3>

      @php
        $totalHadir = collect($kehadiranKelas)->sum('hadir');
        $totalSakit = collect($kehadiranKelas)->sum('sakit');
        $totalIjin  = collect($kehadiranKelas)->sum('ijin');
        $totalAlpha = collect($kehadiranKelas)->sum('alpha');
        $grandTotal = $totalHadir + $totalSakit + $totalIjin + $totalAlpha ?: 1;
        $pct = fn($n) => round($n / $grandTotal * 100);
        // kelas terbaik + terburuk
        $sorted = collect($kehadiranKelas)->sortByDesc('persentase');
        $best = $sorted->first();
        $worst = $sorted->last();
      @endphp

      <div class="space-y-4">
        <div>
          <div class="flex items-center justify-between text-xs text-gray-600">
            <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-emerald-500"></span> Hadir</span>
            <span class="font-semibold text-gray-900">{{ $totalHadir }} ({{ $pct($totalHadir) }}%)</span>
          </div>
          <div class="w-full h-2 bg-gray-100 rounded mt-2 overflow-hidden">
            <div class="h-2 bg-emerald-500" style="width: {{ $pct($totalHadir) }}%"></div>
          </div>
        </div>

        <div>
          <div class="flex items-center justify-between text-xs text-gray-600">
            <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-orange-400"></span> Sakit</span>
            <span class="font-semibold text-gray-900">{{ $totalSakit }} ({{ $pct($totalSakit) }}%)</span>
          </div>
          <div class="w-full h-2 bg-gray-100 rounded mt-2 overflow-hidden">
            <div class="h-2 bg-orange-400" style="width: {{ $pct($totalSakit) }}%"></div>
          </div>
        </div>

        <div>
          <div class="flex items-center justify-between text-xs text-gray-600">
            <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-sky-400"></span> Izin</span>
            <span class="font-semibold text-gray-900">{{ $totalIjin }} ({{ $pct($totalIjin) }}%)</span>
          </div>
          <div class="w-full h-2 bg-gray-100 rounded mt-2 overflow-hidden">
            <div class="h-2 bg-sky-400" style="width: {{ $pct($totalIjin) }}%"></div>
          </div>
        </div>

        <div>
          <div class="flex items-center justify-between text-xs text-gray-600">
            <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-red-500"></span> Alpha</span>
            <span class="font-semibold text-gray-900">{{ $totalAlpha }} ({{ $pct($totalAlpha) }}%)</span>
          </div>
          <div class="w-full h-2 bg-gray-100 rounded mt-2 overflow-hidden">
            <div class="h-2 bg-red-500" style="width: {{ $pct($totalAlpha) }}%"></div>
          </div>
        </div>
      </div>

      <div class="mt-6 text-xs text-gray-500">Total catatan: {{ $grandTotal }}</div>

      <!-- Highlight terbaik & terburuk -->
      <div class="mt-5 grid grid-cols-1 gap-3">
        <div class="p-3 bg-indigo-50 rounded">
          <div class="text-xs text-gray-600">Kelas Terbaik</div>
          <div class="font-medium text-gray-900">{{ $best['kelas'] ?? '-' }} • {{ $best['mata_kuliah'] ?? '-' }}</div>
          <div class="text-xs text-gray-600">{{ number_format($best['persentase'] ?? 0,2) }}% hadir</div>
        </div>

        <div class="p-3 bg-red-50 rounded">
          <div class="text-xs text-gray-600">Kelas Perlu Perhatian</div>
          <div class="font-medium text-gray-900">{{ $worst['kelas'] ?? '-' }} • {{ $worst['mata_kuliah'] ?? '-' }}</div>
          <div class="text-xs text-gray-600">{{ number_format($worst['persentase'] ?? 0,2) }}% hadir</div>
        </div>
      </div>
    </aside>

    <!-- Daftar kartu kehadiran -->
    <div class="lg:col-span-2 space-y-4">
      @foreach($kehadiranKelas as $k)
      <div data-mata-kuliah="{{ $k['mata_kuliah'] }}" data-kelas="{{ $k['kelas'] }}"
           class="bg-white rounded-lg shadow-sm p-4 flex items-center gap-4">
        <div class="flex-shrink-0">
          <div class="w-12 h-12 rounded-full flex items-center justify-center text-white font-bold"
               style="background: linear-gradient(135deg,#0ea5a4,#6366f1);">
            {{ strtoupper($k['kelas']) }}
          </div>
        </div>

        <div class="flex-1">
          <div class="flex items-start justify-between">
            <div>
              <p class="text-sm font-semibold text-gray-900 leading-tight">{{ $k['mata_kuliah'] }}</p>
              <p class="text-xs text-gray-500 mt-1">{{ $k['jenis'] }} • <span class="font-medium text-gray-700">{{ number_format($k['persentase'],2) }}%</span></p>
            </div>

            <div class="flex items-center gap-2 text-xs">
              <div class="px-2 py-1 rounded-full bg-emerald-50 text-emerald-700">H {{ $k['hadir'] }}</div>
              <div class="px-2 py-1 rounded-full bg-orange-50 text-orange-700">S {{ $k['sakit'] }}</div>
              <div class="px-2 py-1 rounded-full bg-sky-50 text-sky-700">I {{ $k['ijin'] }}</div>
              <div class="px-2 py-1 rounded-full bg-red-50 text-red-700">A {{ $k['alpha'] }}</div>
            </div>
          </div>

          <div class="mt-3">
            <div class="w-full h-2 bg-gray-100 rounded overflow-hidden">
              <div class="h-2 rounded" style="width: {{ $k['persentase'] }}%; background: linear-gradient(90deg,#10b981,#6366f1);"></div>
            </div>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </section>

  <!-- Jadwal -->
  <section class="bg-white rounded-lg shadow-sm p-5">
    <div class="flex items-center justify-between mb-3">
      <h2 class="text-lg font-medium text-gray-800">Jadwal Mingguan</h2>
      <a href="{{ route('dashboard') }}" class="text-sm text-indigo-600 hover:underline">Kembali ke Dashboard</a>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-sm text-left text-gray-600">
        <thead class="bg-gray-50 text-gray-700">
          <tr>
            <th class="py-2 px-3">Hari</th>
            <th class="py-2 px-3">Mata Kuliah</th>
            <th class="py-2 px-3">Jam</th>
            <th class="py-2 px-3">Ruangan</th>
            <th class="py-2 px-3">Jenis</th>
          </tr>
        </thead>
        <tbody>
          @foreach($jadwalMingguan as $j)
          <tr class="border-b">
            <td class="py-2 px-3 text-gray-700">{{ $j['hari'] }}</td>
            <td class="py-2 px-3">{{ $j['mata_kuliah'] }}</td>
            <td class="py-2 px-3">{{ $j['jam'] }}</td>
            <td class="py-2 px-3">{{ $j['ruang'] }}</td>
            <td class="py-2 px-3">
              <span class="text-xs px-2 py-0.5 rounded-md {{ $j['jenis'] === 'Praktikum' ? 'bg-emerald-50 text-emerald-700' : 'bg-indigo-50 text-indigo-700' }}">
                {{ $j['jenis'] }}
              </span>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>

  <div class="text-center text-xs text-gray-400">© 2025 Class Management</div>
</div>
@endsection
