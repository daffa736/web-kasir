<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran</title>
    @vite('resources/css/app.css')
</head>

<body onload="window.print()" class="min-h-screen bg-slate-100 p-4 text-slate-800 print:min-h-0 print:bg-white print:p-0">
    <main class="mx-auto w-full max-w-sm rounded-lg bg-white p-5 shadow print:w-[58mm] print:max-w-none print:rounded-none print:p-2 print:shadow-none">
        <header class="mb-4 text-center">
            <h1 class="text-xl font-bold">KEDAI ABI</h1>
            <p class="mt-1 text-sm text-slate-600">Jl. Kanu Sae</p>
            <p class="text-sm text-slate-600">Telp: 085*********</p>
        </header>

        <section class="space-y-2 border-y border-dashed border-slate-300 py-3 text-sm">
            <div class="flex justify-between gap-3">
                <span>No. Nota</span>
                <span class="text-right font-medium">{{ $transaksi->kode_transaksi }}</span>
            </div>
            <div class="flex justify-between gap-3">
                <span>Tanggal</span>
                <span class="text-right">{{ $transaksi->created_at->format('d/m/Y H:i') }}</span>
            </div>
        </section>

        <section class="space-y-3 py-4">
            @foreach ($transaksi->detailTransaksi as $detail)
                <div class="text-sm">
                    <p class="font-medium">{{ $detail->produk->produk }}</p>
                    <div class="mt-1 flex justify-between gap-3 text-slate-600">
                        <span>{{ $detail->qty }} x Rp {{ number_format($detail->produk->harga, 0, ',', '.') }}</span>
                        <span class="text-right font-medium text-slate-800">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                    </div>
                </div>
            @endforeach
        </section>

        <section class="space-y-2 border-t border-dashed border-slate-300 py-3 text-sm">
            <div class="flex justify-between gap-3 font-bold">
                <span>Total</span>
                <span>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between gap-3">
                <span>Bayar</span>
                <span>Rp {{ number_format($transaksi->bayar, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between gap-3">
                <span>Kembalian</span>
                <span>Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</span>
            </div>
        </section>

        <footer class="border-t border-dashed border-slate-300 pt-3 text-center text-sm">
            <p class="font-semibold">Terima kasih sudah berbelanja!</p>
            <p class="mt-1 text-slate-600">Barang yang sudah dibeli tidak dapat ditukar atau dikembalikan.</p>
        </footer>

        <div class="mt-5 flex gap-2 print:hidden">
            <button type="button" onclick="window.print()"
                class="flex-1 rounded-md bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">
                Cetak Lagi
            </button>
            <button type="button" onclick="window.close()"
                class="flex-1 rounded-md border border-slate-300 px-4 py-2 text-sm font-medium hover:bg-slate-50">
                Tutup
            </button>
        </div>
    </main>
</body>

</html>
