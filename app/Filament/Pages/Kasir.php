<?php

namespace App\Filament\Pages;

use App\Models\Product;
use App\Models\Order;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Width;
use Illuminate\Support\Facades\DB;

class Kasir extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $navigationLabel = 'Pesanan';
    protected static ?string $title = 'Pesanan';

    protected string $view = 'filament.pages.kasir';

    public $search = '';
    public $cart = [];
    public $customerName = '';
    public $tableNumber = '';
    // 1. Tambahkan properti untuk kategori aktif
    public $activeCategory = 'Semua';

    public function getMaxContentWidth(): Width | string | null
    {
        return Width::Full;
    }

    // 2. Fungsi untuk mengubah kategori saat tombol diklik
    public function setCategory($category)
    {
        $this->activeCategory = $category;
    }

    public function addToCart($productId)
    {
        $product = Product::find($productId);
        
        if (isset($this->cart[$productId])) {
            $this->cart[$productId]['qty']++;
        } else {
            $this->cart[$productId] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'qty' => 1,
                'image' => $product->image_url,
            ];
        }
    }

    public function removeItem($productId)
    {
        unset($this->cart[$productId]);
    }

    public function getTotalProperty()
    {
        return collect($this->cart)->sum(fn($item) => $item['price'] * $item['qty']);
    }

    public function checkout()
    {
        if (empty($this->cart)) {
            Notification::make()
                ->title('⚠️ Keranjang Kosong')
                ->body('Pilih minimal 1 menu untuk melanjutkan pesanan')
                ->danger()
                ->send();
            return;
        }

        if (!trim($this->customerName) || !trim($this->tableNumber)) {
            Notification::make()
                ->title('⚠️ Data Tidak Lengkap')
                ->body('Harap isi nama pelanggan dan nomor meja')
                ->danger()
                ->send();
            return;
        }

        try {
            DB::transaction(function () {
                $order = Order::create([
                    'customer_name' => $this->customerName,
                    'table_number' => $this->tableNumber,
                    'total_price' => $this->total,
                    'status' => 'pending',
                    'payment_status' => 'unpaid',
                    'payment_method' => 'cash',
                    'completed_at' => now(),
                ]);

                foreach ($this->cart as $item) {
                    $order->items()->create([
                        'product_id' => $item['id'],
                        'quantity' => $item['qty'],
                        'price' => $item['price'],
                    ]);
                }

                // Clear cart setelah berhasil
                $this->cart = [];
                $this->customerName = '';
                $this->tableNumber = '';

                Notification::make()
                    ->title('✅ Pesanan Berhasil Dibuat!')
                    ->body("Order #{$order->id} untuk {$order->customer_name} (Meja {$order->table_number}) telah masuk ke sistem admin dengan total Rp " . number_format($order->total_price, 0, ',', '.'))
                    ->success()
                    ->send();
            });
        } catch (\Exception $e) {
            Notification::make()
                ->title('❌ Terjadi Kesalahan')
                ->body('Gagal menyimpan pesanan: ' . $e->getMessage())
                ->danger()
                ->send();
        }
    }

    // 3. Perbarui pengambilan data agar mendukung filter kategori
    protected function getViewData(): array
    {
        $query = Product::query();

        if ($this->search) {
            $query->where('name', 'like', "%{$this->search}%");
        }

        if ($this->activeCategory !== 'Semua') {
            // Pastikan kolom di database kamu namanya 'category'
            $query->where('type', $this->activeCategory);
        }

        return [
            'products' => $query
                ->select(['id', 'name', 'price', 'type', 'description', 'image', 'images', 'model_3d'])
                ->simplePaginate(36)
                ->withQueryString(),
            // Daftar kategori yang akan muncul sebagai tombol
            'categories' => ['Semua', 'makanan', 'minuman', 'snack'],
        ];
    }
    // Fungsi untuk menambah jumlah qty
public function incrementQty($productId)
{
    if (isset($this->cart[$productId])) {
        $this->cart[$productId]['qty']++;
    }
}

// Fungsi untuk mengurangi jumlah qty
public function decrementQty($productId)
{
    if (isset($this->cart[$productId])) {
        if ($this->cart[$productId]['qty'] > 1) {
            $this->cart[$productId]['qty']--;
        } else {
            // Jika qty tinggal 1 dan dikurangi, maka hapus dari keranjang
            $this->removeItem($productId);
        }
    }
}
}
