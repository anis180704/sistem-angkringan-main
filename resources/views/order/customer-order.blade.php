<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Makanan - Angkringan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body {
            background: linear-gradient(135deg, #f97316 0%, #fb923c 100%);
            min-height: 100vh;
        }

        .product-card {
            transition: all 0.3s;
            cursor: pointer;
            border-radius: 1.25rem;
            border: 2px solid transparent;
            background: white;
            overflow: hidden;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 30px rgba(249, 115, 22, 0.3);
            border-color: #f97316;
        }

        .product-card:active {
            transform: scale(0.98);
        }

        @media (max-width: 768px) {
            body {
                padding: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container mx-auto px-4 py-6">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-black text-white mb-2">🍽️ ANGKRINGAN</h1>
            <p class="text-white/90 text-lg font-semibold">Klik Menu untuk Pesan</p>
            @if($tableNumber)
            <div class="text-yellow-200 font-bold text-xl mt-3">
                🪑 Meja #{{ $tableNumber }}
            </div>
            @endif
        </div>

        <!-- Search -->
        <div class="mb-6 max-w-2xl mx-auto">
            <input 
                type="text" 
                id="search" 
                placeholder="🔍 Cari menu..."
                class="w-full px-4 py-3 rounded-xl text-base font-semibold border-2 border-white focus:outline-none focus:ring-2 focus:ring-orange-300"
            >
        </div>

        <!-- Category Filter -->
        <div class="flex flex-wrap gap-2 mb-8 justify-center">
            <button 
                class="category-filter px-4 py-2 bg-white font-bold rounded-full text-orange-600 active"
                data-category="all"
            >
                Semua Menu
            </button>
            @foreach($categories as $cat)
            <button 
                class="category-filter px-4 py-2 bg-white/80 font-semibold rounded-full text-gray-700 hover:bg-white transition"
                data-category="{{ $cat }}"
            >
                {{ ucfirst($cat) }}
            </button>
            @endforeach
        </div>

        <!-- Loading Indicator -->
        <div id="loadingIndicator" class="text-center text-white mb-4" style="display: none;">
            <div class="inline-block">
                <div class="animate-spin inline-block w-8 h-8 border-4 border-white border-t-orange-600 rounded-full"></div>
                <p class="mt-2 font-semibold">⏳ Memproses pesanan...</p>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 max-w-6xl mx-auto" id="productsContainer">
            @forelse($products as $product)
            <div 
                class="product-card p-3 transform hover:scale-105" 
                onclick="orderNow({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }}, event)"
            >
                @if($product->image_url)
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-32 object-cover rounded-lg mb-2">
                @else
                <div class="w-full h-32 bg-gray-200 rounded-lg mb-2 flex items-center justify-center">
                    <span class="text-2xl">🍽️</span>
                </div>
                @endif

                <h3 class="font-bold text-sm text-gray-900 line-clamp-2 mb-1">{{ $product->name }}</h3>
                <p class="text-lg font-black text-orange-600">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                <span class="text-xs font-semibold text-gray-500 mt-1 inline-block bg-gray-100 px-2 py-1 rounded">{{ ucfirst($product->type) }}</span>
            </div>
            @empty
            <div class="col-span-full text-center py-12">
                <p class="text-white text-lg font-semibold">Menu tidak ditemukan</p>
            </div>
            @endforelse
        </div>
    </div>

    <script>
        const tableNumber = '{{ $tableNumber ?? "" }}';
        
        // Setup axios to include CSRF token
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
        if (csrfToken) {
            axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken;
        }

        // Order immediately when clicked
        function orderNow(productId, productName, productPrice, event) {
            if (!tableNumber) {
                alert('❌ Nomor meja tidak ditemukan. Scan QR code dengan benar!');
                return;
            }

            event.preventDefault();
            document.getElementById('loadingIndicator').style.display = 'block';

            const items = [{
                product_id: productId,
                quantity: 1
            }];

            axios.post('{{ route("customer-order.store") }}', {
                customer_name: 'Guest',
                table_number: tableNumber,
                items: items
            })
            .then(response => {
                if (response.data.success) {
                    // Show success message
                    alert(response.data.message);
                    // Redirect to success page
                    window.location.href = `/order/success/${response.data.order_id}`;
                }
            })
            .catch(error => {
                document.getElementById('loadingIndicator').style.display = 'none';
                alert('❌ ' + (error.response?.data?.message || 'Terjadi kesalahan'));
            });
        }

        // Search functionality
        document.getElementById('search').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            document.querySelectorAll('#productsContainer > div').forEach(card => {
                const dataProductId = card.getAttribute('onclick');
                // Simple search by showing/hiding - need better approach
                card.style.display = 'block';
            });
        });

        // Category filter
        document.querySelectorAll('.category-filter').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.category-filter').forEach(b => {
                    b.classList.remove('active', 'bg-white', 'text-orange-600');
                    b.classList.add('bg-white/80', 'text-gray-700');
                });
                this.classList.add('active', 'bg-white', 'text-orange-600');
                this.classList.remove('bg-white/80', 'text-gray-700');
            });
        });
    </script>
</body>
</html>

