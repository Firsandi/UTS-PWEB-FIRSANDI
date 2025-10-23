{{-- resources/views/login.blade.php --}}
@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-b from-teal-600 to-indigo-600 py-12">
  <div class="w-full max-w-md mx-auto">
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
      <div class="px-6 py-6">
        <div class="flex items-center gap-3 mb-4">
          <div class="w-12 h-12 rounded-full flex items-center justify-center text-white font-bold"
               style="background: linear-gradient(135deg,#0ea5a4,#6366f1);">
            CM
          </div>
          <div>
            <h1 class="text-lg font-semibold text-gray-900">Class Management</h1>
            <p class="text-xs text-gray-500">Masuk untuk melihat dashboard dan pengelolaan</p>
          </div>
        </div>

        <form method="GET" action="{{ route('dashboard') }}" class="space-y-4" autocomplete="off" aria-label="Form login">
          <div>
            <label for="username" class="block text-xs font-medium text-gray-600 mb-1">Username</label>
            <input id="username" name="username" type="text" required
                   class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-teal-200"
                   placeholder="masukkan username" />
          </div>

          <div>
            <label for="password" class="block text-xs font-medium text-gray-600 mb-1">Password</label>
            <div class="relative">
              <input id="password" name="password" type="password" required
                     class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-teal-200"
                     placeholder="masukkan password" />
              <button type="button" id="togglePwd"
                      class="absolute right-2 top-1/2 -translate-y-1/2 text-xs text-gray-500 focus:outline-none"
                      aria-label="Toggle password visibility">Show</button>
            </div>
          </div>

          <div class="flex items-center text-xs text-gray-600">
            <label class="flex items-center gap-2">
              <input type="checkbox" name="remember" class="h-4 w-4 rounded border-gray-300">
              <span>Ingat saya</span>
            </label>
          </div>

          <div>
            <button type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 rounded-md text-white font-medium"
                    style="background: linear-gradient(90deg,#0ea5a4,#6366f1);">
              Masuk
            </button>
          </div>
        </form>

        
      </div>

      <div class="bg-gray-50 px-6 py-3 text-center text-xs text-gray-500">
        © 2025 Class Management
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
  document.getElementById('togglePwd')?.addEventListener('click', function(){
    const p = document.getElementById('password');
    if (!p) return;
    if (p.type === 'password') { p.type = 'text'; this.textContent = 'Hide'; }
    else { p.type = 'password'; this.textContent = 'Show'; }
  });
</script>
@endpush
@endsection
