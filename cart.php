<?php
session_start();
require_once 'config/database.php';

// Inisialisasi keranjang jika belum ada
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// 1. PROSES TAMBAH KE KERANJANG (Menerima data dari product.php)
if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    // Validasi ukuran, default ke 'M' jika entah bagaimana kosong
    $size = isset($_POST['size']) ? $_POST['size'] : 'M'; 
    $quantity = (int)$_POST['quantity'];

    // Membuat ID unik untuk keranjang (Kombinasi ID Produk dan Ukuran)
    // Supaya kalau beli baju ID 1 ukuran S dan baju ID 1 ukuran L, datanya terpisah.
    $cart_key = $product_id . '_' . $size;

    // Jika produk dengan ukuran tersebut sudah ada di keranjang, tambah kuantitasnya
    if (isset($_SESSION['cart'][$cart_key])) {
        $_SESSION['cart'][$cart_key]['quantity'] += $quantity;
    } else {
        // Jika belum ada, buat item baru di keranjang
        $_SESSION['cart'][$cart_key] = [
            'product_id' => $product_id,
            'size' => $size,
            'quantity' => $quantity
        ];
    }
    
    // Redirect ke halaman cart untuk mencegah pengiriman ulang form saat di-refresh
    header("Location: cart.php");
    exit();
}

// 2. PROSES HAPUS ITEM DARI KERANJANG
if (isset($_GET['remove'])) {
    $cart_key_to_remove = $_GET['remove'];
    if (isset($_SESSION['cart'][$cart_key_to_remove])) {
        unset($_SESSION['cart'][$cart_key_to_remove]);
    }
    header("Location: cart.php");
    exit();
}

// Memanggil Header
include 'includes/header.php';
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 mb-24">
    <h1 class="text-3xl font-bold mb-8 uppercase">Keranjang Belanja</h1>

    <?php if (empty($_SESSION['cart'])): ?>
        <div class="bg-gray-50 border border-gray-200 rounded-lg p-12 text-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
            </svg>
            <h2 class="text-xl font-semibold mb-2">Keranjang Anda masih kosong</h2>
            <p class="text-gray-500 mb-6">Sepertinya Anda belum menambahkan produk apapun dari Reclays.</p>
            <a href="index.php" class="bg-black text-white px-6 py-3 rounded-md font-medium hover:bg-gray-800 transition-colors">Mulai Belanja</a>
        </div>
    <?php else: ?>
        <div class="flex flex-col lg:flex-row gap-10">
            <div class="lg:w-2/3">
                <div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 text-gray-500 text-sm uppercase tracking-wider">
                                <th class="p-4 font-medium">Produk</th>
                                <th class="p-4 font-medium text-center">Ukuran</th>
                                <th class="p-4 font-medium text-center">Jumlah</th>
                                <th class="p-4 font-medium text-right">Subtotal</th>
                                <th class="p-4"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php 
                            $grand_total = 0;
                            foreach ($_SESSION['cart'] as $cart_key => $item): 
                                // Ambil detail produk dari database berdasarkan ID di session
                                $stmt = $conn->prepare("SELECT name, price, image_url FROM products WHERE id = ?");
                                $stmt->execute([$item['product_id']]);
                                $product = $stmt->fetch(PDO::FETCH_ASSOC);

                                if ($product):
                                    $subtotal = $product['price'] * $item['quantity'];
                                    $grand_total += $subtotal;
                            ?>
                            <tr class="hover:bg-gray-50">
                                <td class="p-4">
                                    <div class="flex items-center gap-4">
                                        <img src="<?php echo $product['image_url']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="w-16 h-16 object-cover rounded-md">
                                        <div>
                                            <p class="font-semibold text-gray-900"><?php echo htmlspecialchars($product['name']); ?></p>
                                            <p class="text-sm text-gray-500">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4 text-center font-medium"><?php echo $item['size']; ?></td>
                                <td class="p-4 text-center"><?php echo $item['quantity']; ?></td>
                                <td class="p-4 text-right font-semibold text-gray-900">Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                                <td class="p-4 text-center">
                                    <a href="cart.php?remove=<?php echo $cart_key; ?>" class="text-red-500 hover:text-red-700" title="Hapus">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                            <?php 
                                endif;
                            endforeach; 
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="lg:w-1/3">
                <div class="bg-gray-50 rounded-lg p-6 border border-gray-200">
                    <h2 class="text-lg font-bold mb-4 uppercase">Ringkasan Pesanan</h2>
                    <div class="flex justify-between mb-3 text-gray-600">
                        <span>Total Harga Barang</span>
                        <span>Rp <?php echo number_format($grand_total, 0, ',', '.'); ?></span>
                    </div>
                    <div class="flex justify-between mb-6 text-gray-600">
                        <span>Biaya Pengiriman</span>
                        <span>Dihitung di Checkout</span>
                    </div>
                    <div class="border-t border-gray-300 pt-4 mb-6 flex justify-between items-center">
                        <span class="font-bold text-lg">Total</span>
                        <span class="font-bold text-2xl text-black">Rp <?php echo number_format($grand_total, 0, ',', '.'); ?></span>
                    </div>
                    <a href="checkout.php" class="block w-full bg-black text-white text-center font-bold py-4 rounded-md hover:bg-gray-800 transition-colors uppercase tracking-wide">
                        Lanjut ke Pembayaran
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>