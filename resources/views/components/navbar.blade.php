<nav class="bg-white border-b border-gray-200">
  <div class="container mx-auto px-4 py-3 flex justify-between items-center">
    <div class="font-bold text-lg text-gray-800">Class Management</div>

    @php
      $userQuery = urlencode($username ?? request()->query('username') ?? '');
      $qs = $userQuery ? "?username={$userQuery}" : '';
    @endphp

    <div class="flex items-center gap-6 text-sm">
      <a href="{{ route('dashboard') }}{{ $qs }}" class="text-gray-700 hover:text-blue-700">Dashboard</a>
      <a href="{{ route('pengelolaan') }}{{ $qs }}" class="text-gray-700 hover:text-blue-700">Pengelolaan</a>
      <a href="{{ route('profile') }}{{ $qs }}" class="text-gray-700 hover:text-blue-700">Profile</a>
      <a href="{{ route('login') }}" class="px-3 py-1 bg-gray-800 text-white rounded hover:bg-gray-900">Logout</a>
    </div>
  </div>
</nav>
