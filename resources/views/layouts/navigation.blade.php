<nav class="bg-white shadow-md px-6 py-4 flex justify-between items-center">
    <!-- Logo / Title -->
    <div class="font-bold text-lg text-gray-800">
        Galeri Pameran
    </div>

    <!-- Menu -->
    <div class="space-x-4 text-sm flex items-center">

        <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600">
            Home
        </a>

        <a href="{{ route('kalender.pameran') }}" class="text-gray-700 hover:text-blue-600">
            Kalender
        </a>

        {{-- JIKA BELUM LOGIN --}}
        @guest
            <a href="{{ route('login') }}"
               class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">
                Login
            </a>
        @endguest

        {{-- JIKA SUDAH LOGIN --}}
        @auth
            <span class="text-gray-600">
                {{ Auth::user()->name }}
            </span>

            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit"
                        class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                    Logout
                </button>
            </form>
        @endauth

    </div>
</nav>
