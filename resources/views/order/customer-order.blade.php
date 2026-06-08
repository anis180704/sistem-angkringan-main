<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Makanan - Angkringan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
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

        .product-card.selected {
            border-color: #f97316;
            background: #fff7ed;
        }

        .qty-badge {
            position: absolute;
            top: 0.5rem;
            right: 0.5rem;
            background: #f97316;
            color: white;
            border-radius: 999px;
            width: 2rem;
            height: 2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            box-shadow: 0 4px 12px rgba(249, 115, 22, 0.4);
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem;
            background: #f3f4f6;
            border-radius: 0.75rem;
            margin-bottom: 0.5rem;
        }

        .cart-item .qty-controls {
            display: flex;
            gap: 0.25rem;
            align-items: center;
        }

        .cart-item .qty-controls button {
            width: 1.5rem;
            height: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            border: none;
            border-radius: 0.375rem;
            cursor: pointer;
            font-weight: bold;
            color: #f97316;
        }

        .cart-item .qty-controls button:hover {
            background: #f97316;
            color: white;
        }

        @media (max-width: 768px) {
            body {
                padding: 0.5rem;
            }
            .main-container {
                flex-direction: column;
            }
            .cart-sidebar {
                order: -1;
                margin-bottom: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="container mx-auto px-4 py-6">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-black text-white mb-2">🍽️ ANGKRINGAN</h1>
            <p class="text-white/90 text-lg">Pesan Makanan & Minuman dari Meja Anda</p>
        </div>

        <div class="flex flex-col md:flex-row gap-6 main-container">
            <!-- Main Content -->
            <div class="flex-1">
                <!-- Search & Filter -->
                <div class="mb-6 space-y-4">
                    <input 
                        type="text" 
                        id="search" 
                        placeholder="🔍 Cari menu..."
                        class="w-full px-4 py-3 rounded-xl text-base font-semibold border-2 border-white focus:outline-none focus:ring-2 focus:ring-orange-300"
                    >

                    <div class="flex flex-wrap gap-2">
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
                </div>

                <!-- Table Info & Warning -->
                <div class="bg-white/95 backdrop-blur rounded-2xl p-4 mb-6 border-2 border-yellow-400">
                    <div class="flex items-center gap-3">
                        <span class="text-3xl">⚠️</span>
                        <div>
                            <p class="font-bold text-gray-900">Meja: <span id="tableDisplay" class="text-orange-600">{{ $tableNumber ?? 'Tidak diketahui' }}</span></p>
                            <p class="text-xs text-gray-600">Pastikan nomor meja sudah benar sebelum memesan</p>
                        </div>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3" id="productsContainer">
                    @forelse($products as $product)
                    <div class="product-card relative p-3" data-product-id="{{ $product->id }}" data-product-name="{{ $product->name }}" data-product-price="{{ $product->price }}">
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

            <!-- Cart Sidebar -->
            <div class="cart-sidebar w-full md:w-80">
                <div class="bg-white rounded-2xl p-5 shadow-2xl sticky top-4">
                    <div class="flex items-center justify-between mb-4 pb-3 border-b-2 border-orange-200">
                        <h2 class="text-xl font-black text-gray-900">🛒 Keranjang</h2>
                        <span class="bg-orange-600 text-white px-3 py-1 rounded-full text-sm font-bold" id="cartCount">0</span>
                    </div>

                    <div class="space-y-3 max-h-80 overflow-y-auto mb-4" id="cartItems">
                        <div class="text-center text-gray-500 py-8">
                            <p class="text-sm font-semibold">Keranjang kosong</p>
                        </div>
                    </div>

                    <div class="border-t-2 border-gray-200 pt-4 mb-4">
                        <div class="flex justify-between items-center mb-3">
                            <span class="text-gray-700 font-semibold">Total:</span>
                            <span class="text-2xl font-black text-orange-600" id="totalPrice">Rp 0</span>
                        </div>
                    </div>

                    <input 
                        type="text" 
                        id="customerName" 
                        placeholder="Nama Anda (opsional)"
                        class="w-full px-3 py-2 border-2 border-gray-200 rounded-lg mb-3 text-sm focus:outline-none focus:border-orange-600"
                    >

                    <button 
                        id="submitOrder"
                        class="w-full bg-orange-600 hover:bg-orange-700 text-white font-black py-4 rounded-xl transition text-lg shadow-lg active:scale-95"
                    >
                        ✅ Pesan Sekarang
                    </button>

                    <button 
                        id="clearCart"
                        class="w-full mt-2 bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2 rounded-lg transition"
                    >
                        🗑️ Bersihkan Keranjang
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let cart = {};
        const tableNumber = '{{ $tableNumber ?? "" }}';

        // Add to cart
        document.querySelectorAll('.product-card').forEach(card => {
            card.addEventListener('click', function() {
                const productId = this.dataset.productId;
                const productName = this.dataset.productName;
                const productPrice = parseFloat(this.dataset.productPrice);

                if (cart[productId]) {
                    cart[productId].qty++;
                } else {
                    cart[productId] = {
                        name: productName,
                        price: productPrice,
                        qty: 1
                    };
                }

                this.classList.add('selected');
                updateCart();
            });
        });

        // Update cart display
        function updateCart() {
            let total = 0;
            let itemCount = 0;
            const cartHTML = [];

            Object.keys(cart).forEach(productId => {
                const item = cart[productId];
                const subtotal = item.price * item.qty;
                total += subtotal;
                itemCount += item.qty;

                cartHTML.push(`
                    <div class="cart-item">
                        <div class="flex-1">
                            <p class="font-semibold text-sm text-gray-900">${item.name}</p>
                            <p class="text-xs text-gray-600">Rp ${(item.price).toLocaleString('id-ID')}</p>
                        </div>
                        <div class="qty-controls">
                            <button onclick="decrementCart(${productId})">−</button>
                            <span class="w-8 text-center font-bold text-gray-900">${item.qty}</span>
                            <button onclick="incrementCart(${productId})">+</button>
                        </div>
                        <button onclick="removeCart(${productId})" class="ml-2 text-red-500 font-bold hover:text-red-700">✕</button>
                    </div>
                `);
            });

            document.getElementById('cartCount').textContent = itemCount;
            document.getElementById('cartItems').innerHTML = cartHTML.length > 0 
                ? cartHTML.join('') 
                : '<div class="text-center text-gray-500 py-8"><p class="text-sm font-semibold">Keranjang kosong</p></div>';
            document.getElementById('totalPrice').textContent = 'Rp ' + total.toLocaleString('id-ID');
        }

        // Cart actions
        function incrementCart(productId) {
            cart[productId].qty++;
            updateCart();
        }

        function decrementCart(productId) {
            if (cart[productId].qty > 1) {
                cart[productId].qty--;
            } else {
                removeCart(productId);
            }
            updateCart();
        }

        function removeCart(productId) {
            delete cart[productId];
            document.querySelector(`[data-product-id="${productId}"]`).classList.remove('selected');
            updateCart();
        }

        // Clear cart
        document.getElementById('clearCart').addEventListener('click', function() {
            if (Object.keys(cart).length > 0 && confirm('Yakin ingin membersihkan keranjang?')) {
                cart = {};
                document.querySelectorAll('.product-card').forEach(card => card.classList.remove('selected'));
                updateCart();
            }
        });

        // Submit order
        document.getElementById('submitOrder').addEventListener('click', async function() {
            if (Object.keys(cart).length === 0) {
                alert('❌ Pilih minimal 1 menu untuk memesan!');
                return;
            }

            if (!tableNumber) {
                alert('❌ Nomor meja tidak ditemukan. Scan QR code dengan benar!');
                return;
            }

            this.disabled = true;
            this.textContent = '⏳ Memproses...';

            const items = Object.keys(cart).map(productId => ({
                product_id: productId,
                quantity: cart[productId].qty
            }));

            try {
                const response = await axios.post('{{ route("customer-order.store") }}', {
                    customer_name: document.getElementById('customerName').value || 'Guest',
                    table_number: tableNumber,
                    items: items,
                    _token: '{{ csrf_token() }}'
                });

                if (response.data.success) {
                    alert(response.data.message);
                    window.location.href = `{{ route('customer-order.success', '') }}/${response.data.order_id}`;
                }
            } catch (error) {
                alert('❌ ' + (error.response?.data?.message || 'Terjadi kesalahan'));
                this.disabled = false;
                this.textContent = '✅ Pesan Sekarang';
            }
        });

        // Search functionality
        document.getElementById('search').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            document.querySelectorAll('.product-card').forEach(card => {
                const name = card.dataset.productName.toLowerCase();
                card.style.display = name.includes(searchTerm) ? '' : 'none';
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

                const category = this.dataset.category;
                document.querySelectorAll('.product-card').forEach(card => {
                    // Implement category filter if needed
                });
            });
        });
    </script>
</body>
</html>
