<nav x-data="{ open: false }" class="fixed left-0 top-0 h-screen w-64  bg-slate-200 hidden md:flex">
    <!-- Primary Navigation Menu -->
    <div class="h-full px-4 py-6 ">
        <div class="flex flex-col h-full">
            <div class="flex flex-col">
                <!-- Logo / Nama App -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="font-bold text-lg text-gray-800 W-64">
                        <img src="{{ asset('images/logo.png') }}" class="h-20 w-auto ">

                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="flex flex-col space-y-4 border-">
                    
                    <!-- Link Transaksi Baru -->
                    <x-nav-link  :href="url('/dashboard')" :active="request()->is('dashboard') && !request()->is('dashboard/riwayat*')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    <!-- Link Transaksi Baru -->
                    <x-nav-link  :href="url('/transaksi')" :active="request()->is('transaksi') && !request()->is('transaksi/riwayat*')">
                        {{ __('Kasir') }}
                    </x-nav-link>

                    <!-- Link Riwayat Transaksi (Fitur No. 2) -->
                    <x-nav-link :href="url('/transaksi/riwayat')" :active="request()->is('transaksi/riwayat*')">
                        {{ __('Riwayat Transaksi') }}
                    </x-nav-link>

                    @if(Auth::user()->role === 'admin')
                    <!-- Link Data Produk -->
                    <x-nav-link :href="url('/produk')" :active="request()->is('produk*')">
                        {{ __('Data Produk') }}
                    </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="mt-6 pt-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <!-- NAMA USER SEMENTARA / DARI AUTH -->
                            <div>{{ Auth::user()->name ?? 'Kasir' }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault();
                                                this.closest('form').submit();"
                                class="text-red-600 font-semibold">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>
</nav>

<nav class="sticky  top-0 z-20 bg-slate-200 shadow-md md:hidden">
 <div class="flex justify-between px-4 py-2">
  <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="font-bold text-lg text-gray-800 W-64">
                        <img src="{{ asset('images/logo.png') }}" class="h-20 w-auto ">
                    </a>
                </div>

 <details class="relative">
    <summary class="list-none mt-3 px-2 py-2 bg-black text-white rounded-lg">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" title="Menu">
  <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
</svg>

    </summary>

    <nav class="absolute right-0 mt-2 w-52 space-y-1 rounded-xl border p-2 border-slate-200 bg-white z-50">
        <div class="mb-2 p-3 border-b-2 font-bold">Halo,{{ Auth::user()->name }}</div>
        <a href="{{ route('dashboard') }}" class="block px-3 py-4  transition hover:-translate-y-1 hover:bg-slate-400 rounded-md">Dashboard</a>
        <a href="{{ route('transaksi.index') }}" class="block px-3 py-4 transition hover:-translate-y-1 hover:bg-slate-400  rounded-md">Kasir</a>
        <a href="{{ route('transaksi.riwayat') }}" class="block px-3 py-4 transition hover:-translate-y-1 hover:bg-slate-400 rounded-md">Riwayat</a>

         @if(Auth::user()->role === 'admin') 
          <a href="{{ route('produk.index') }}" class="block px-3 py-4 transition hover:-translate-y-1 hover:bg-slate-400 rounded-md">Produk</a>
        @endif
          <hr>
        <form action="{{ route('logout') }}" method="post">
            @csrf
            <button class="right-0 ml-3 py-2 border-slate-400 text-red-600">log out</button>
        </form>
    </nav>

 </details>
 </div>

</nav>