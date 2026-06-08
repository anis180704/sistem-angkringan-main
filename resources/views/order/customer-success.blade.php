<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Diterima - Angkringan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .success-card {
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .checkmark {
            width: 80px;
            height: 80px;
            margin: 0 auto;
            animation: scaleIn 0.5s ease-out;
        }

        @keyframes scaleIn {
            from {
                transform: scale(0);
            }
            to {
                transform: scale(1);
            }
        }
    </style>
</head>
<body>
    <div class="container mx-auto px-4">
        <div class="success-card bg-white rounded-3xl shadow-2xl max-w-md mx-auto p-8">
            <!-- Success Icon -->
            <div class="text-6xl text-center mb-6">✅</div>

            <!-- Title -->
            <h1 class="text-3xl font-black text-center text-green-600 mb-2">
                Pesanan Diterima!
            </h1>

            <p class="text-center text-gray-600 font-semibold mb-6">
                Pesanan Anda telah berhasil masuk ke sistem kami
            </p>

            <!-- Order Details -->
            <div class="bg-gray-50 rounded-2xl p-6 mb-6 space-y-4">
                <div class="border-b pb-3">
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Nomor Pesanan</p>
                    <p class="text-2xl font-black text-gray-900">#{{ $order->id }}</p>
                </div>

                <div class="border-b pb-3">
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Pelanggan</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $order->customer_name }}</p>
                </div>

                <div class="border-b pb-3">
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Meja Nomor</p>
                    <p class="text-lg font-semibold text-orange-600">{{ $order->table_number }}</p>
                </div>

                <div class="border-b pb-3">
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Total Pesanan</p>
                    <p class="text-xl font-black text-green-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                </div>

                <div>
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Item Pesanan</p>
                    <div class="space-y-2">
                        @foreach($order->items as $item)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-700 font-semibold">{{ $item->product->name }}</span>
                            <span class="text-gray-600">
                                <strong>{{ $item->quantity }}x</strong> 
                                Rp {{ number_format($item->price, 0, ',', '.') }}
                            </span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Info Box -->
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg mb-6">
                <p class="text-sm text-blue-900 font-semibold">
                    💡 <strong>Pesanan Anda sedang disiapkan.</strong> Staf kami akan segera mengantarkan ke meja Anda. Terima kasih telah bersabar!
                </p>
            </div>

            <!-- Countdown Timer -->
            <div class="text-center mb-6">
                <p class="text-xs text-gray-600 mb-2">Kembali ke menu dalam</p>
                <div class="text-3xl font-black text-orange-600" id="countdown">10</div>
            </div>

            <!-- Action Buttons -->
            <a href="{{ route('customer-order.index') }}?table={{ $order->table_number }}" class="block w-full bg-orange-600 hover:bg-orange-700 text-white font-bold py-4 rounded-xl text-center transition mb-3">
                🛒 Lanjut Berbelanja
            </a>

            <a href="#" onclick="window.print()" class="block w-full bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-3 rounded-xl text-center transition">
                🖨️ Cetak Struk
            </a>
        </div>
    </div>

    <script>
        let count = 10;
        const countdownEl = document.getElementById('countdown');

        const timer = setInterval(() => {
            count--;
            countdownEl.textContent = count;

            if (count === 0) {
                clearInterval(timer);
                window.location.href = "{{ route('customer-order.index') }}?table={{ $order->table_number }}";
            }
        }, 1000);
    </script>
</body>
</html>
