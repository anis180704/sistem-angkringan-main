<x-filament-panels::page>
    <style>
        @media print {
            body * {
                visibility: hidden;
            }
            .print-area, .print-area * {
                visibility: visible;
            }
            .print-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
            .no-print {
                display: none !important;
            }
        }

        .qr-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background: white;
            border-radius: 1rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .qr-code-svg {
            max-width: 500px;
            height: auto;
            margin: 2rem 0;
        }
    </style>

    <div class="print-area">
        <div class="qr-container">
            <!-- Title -->
            <h1 class="text-4xl font-black text-gray-900 mb-2">🍽️ ANGKRINGAN</h1>
            
            <!-- Table Number -->
            <div class="text-3xl font-bold text-orange-600 mb-8">
                MEJA #{{ $record->table_number }}
            </div>

            <!-- Instructions -->
            <div class="text-center mb-6 text-gray-600 text-lg font-semibold">
                <p>Scan QR Code dengan smartphone Anda untuk memesan</p>
            </div>

            <!-- QR Code -->
            <div class="my-8 p-4 bg-white border-2 border-gray-300 rounded-lg">
                {!! $this->getQrCode() !!}
            </div>

            <!-- Order URL -->
            <div class="text-center mt-8 text-gray-700 text-sm">
                <p class="font-semibold mb-2">atau kunjungi:</p>
                <p class="break-all font-mono text-xs bg-gray-100 p-3 rounded">
                    {{ $this->getOrderUrl() }}
                </p>
            </div>

            <!-- Footer Info -->
            <div class="mt-12 text-center text-gray-600 text-sm">
                <p>✅ Pesan dengan mudah</p>
                <p>⏱️ Pesanan langsung masuk ke dapur</p>
                <p>🚚 Kami akan mengantarkan ke meja Anda</p>
            </div>

            <!-- Capacity Info -->
            <div class="mt-8 text-center text-gray-500 text-xs">
                <p>Kapasitas: <strong>{{ $record->capacity }}</strong> orang</p>
                @if($record->location)
                <p>Lokasi: <strong>{{ $record->location }}</strong></p>
                @endif
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="flex gap-4 mt-8 no-print">
        <button 
            onclick="window.print()"
            class="flex-1 inline-flex items-center justify-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg transition"
        >
            🖨️ Cetak QR Code
        </button>

        <a 
            href="{{ $this->getUrl('index') }}"
            class="flex-1 inline-flex items-center justify-center px-6 py-3 bg-gray-600 hover:bg-gray-700 text-white font-bold rounded-lg transition"
        >
            ← Kembali ke Daftar Meja
        </a>
    </div>

    <!-- Info Box -->
    <div class="mt-8 bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg no-print">
        <p class="text-sm text-blue-900 font-semibold">
            💡 <strong>Tips:</strong> Cetak QR code ini dan tempel di meja agar customer bisa scan dan memesan dari tempat duduk mereka!
        </p>
    </div>
</x-filament-panels::page>
