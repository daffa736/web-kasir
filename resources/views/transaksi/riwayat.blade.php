<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight md:ml-64">
            {{ __('Riwayat Transaksi') }}
        </h2>
    </x-slot>
     <div class="overflow-x-auto mt-6 hidden lg:flex">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b bg-gray-50 text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            <th class="py-3 px-4">Kode Transaksi</th>
                            <th class="py-3 px-4">Total Harga</th>
                            <th class="py-3 px-4">Bayar</th>
                            <th class="py-3 px-4">Kembalian</th>
                            <th class="py-3 px-4">Waktu</th>
                            <th class="py-3 px-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-sm">
                        @forelse($transaksi as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4 font-mono text-gray-600">{{ $item->kode_transaksi }}</td>
                            <td class="py-3 px-4 font-mono text-gray-600">Rp  {{  number_format($item->total_harga, 0, ',', '.') }}</td>
                            <td class="py-3 px-4 font-mono text-green-600">Rp{{  number_format($item->bayar, 0, ',', '.') }}</td>
                            <td class="py-3 px-4 font-semibold text-red-600">Rp {{ number_format($item->kembalian, 0, ',', '.') }}</td>
                            <td class="py-3 px-4 text-gray-500">{{ $item->created_at->format('d/m/Y H:i') }}</td>
                            <td class="py-3 px-4 text-gray-500"><a href="{{ route('transaksi.struk', $item->id) }}" onclick="window.open(this.href, '_blank'); return false;" class="border border-collapse-white bg-black text-white p-2 rounded-md">cetak</a></td>

                        </tr>
                        @empty
                        <tr> 
                            <td colspan="4" class="py-4 text-center text-gray-500">Belum ada transaksi hari ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
    <div class="mt-2 hidden lg:flex justify-end">
        {{ $transaksi->links() }}
    </div>


    <div class="grid grid-cols-1 lg:hidden">
    @forelse ($transaksi as $item)
        <div class="bg-white rounded shadow-md p-4 border-b-4 md:grid-cols-2">
            <p class="flex font-bold justify-between text-md text-gray-700"><span class="text-gray-500">Kode </span>{{ $item->kode_transaksi }}</p>
            <p class="flex font-bold justify-between text-md text-gray-800"><span  class="text-gray-500">Total </span>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</p>
            <p class="flex font-bold justify-between text-md text-green-500"><span class="text-gray-500" >Bayar</span> Rp {{ number_format($item->bayar, 0, ',', '.') }}</p>
            <p class="flex font-bold justify-between text-md text-red-500"><span  class="text-gray-500">Kembalian</span> Rp {{ number_format($item->kembalian, 0, ',', '.') }}</p>
            <p class="flex font-bold justify-between text-md text-gray-700"><span  class="text-gray-500">Waktu</span> {{ $item->created_at->format('d/m/Y H:i') }}</p>

            <a href="{{ route('transaksi.struk', $item->id) }}"
               onclick="window.open(this.href, '_blank'); return false;" 
               class="inline-block mt-3 bg-black text-white p-2 rounded-md">
                Cetak
            </a>
        </div>
    @empty
        <p class="text-gray-500">Belum ada transaksi.</p>
    @endforelse
    
 <div class="mt-4">
        {{ $transaksi->links() }}
    </div>
</div>
</x-app-layout>