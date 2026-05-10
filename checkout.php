<?php
session_start();

// === GEMBOK WAJIB LOGIN ===
// Jika user belum login, lempar ke halaman login dengan pesan khusus
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?msg=checkout");
    exit();
}
// ==========================

require_once 'config/database.php';
require_once 'vendor/autoload.php'; // Memanggil library Midtrans

// ==========================================
// KONFIGURASI MIDTRANS
// ==========================================
\Midtrans\Config::$serverKey = 'MASUKKAN_SERVER_KEY_ANDA_DISINI'; 
\Midtrans\Config::$isProduction = false; // Set true jika sudah live
\Midtrans\Config::$isSanitized = true;
\Midtrans\Config::$is3ds = true;
$clientKey = 'MASUKKAN_CLIENT_KEY_ANDA_DISINI';
// ==========================================

if (empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit();
}

$success_order_id = null;
$snapToken = null;

if (isset($_POST['place_order'])) {
    $name = htmlspecialchars($_POST['customer_name']);
    $phone = htmlspecialchars($_POST['customer_phone']);
    $address = htmlspecialchars($_POST['customer_address']);
    $payment_method = $_POST['payment_method'];
    
    $grand_total = 0;
    $items_data = [];
    $midtrans_item_details = []; // Untuk dikirim ke Midtrans
    
    foreach ($_SESSION['cart'] as $cart_key => $item) {
        $stmt = $conn->prepare("SELECT name, price FROM products WHERE id = ?");
        $stmt->execute([$item['product_id']]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($product) {
            $subtotal = $product['price'] * $item['quantity'];
            $grand_total += $subtotal;
            
            $items_data[] = [
                'product_id' => $item['product_id'],
                'size' => $item['size'],
                'quantity' => $item['quantity'],
                'price' => $product['price'],
                'subtotal' => $subtotal
            ];

            // Format item untuk Midtrans
            $midtrans_item_details[] = [
                'id' => $item['product_id'],
                'price' => $product['price'],
                'quantity' => $item['quantity'],
                'name' => substr($product['name'] . ' (' . $item['size'] . ')', 0, 50) // Maks 50 karakter
            ];
        }
    }

    try {
        $conn->beginTransaction();

        // === PENAMBAHAN LOGIKA USER ID ===
        // Karena halaman ini sudah dikunci, kita bisa langsung mengambil user_id dari session
        $user_id = $_SESSION['user_id'];

        $stmt_order = $conn->prepare("INSERT INTO orders (user_id, customer_name, customer_phone, customer_address, total_amount, payment_method) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt_order->execute([$user_id, $name, $phone, $address, $grand_total, $payment_method]);
        // ==================================
        
        $order_id = $conn->lastInsertId();

        $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, product_id, size, quantity, price, subtotal) VALUES (?, ?, ?, ?, ?, ?)");
        foreach ($items_data as $data) {
            $stmt_item->execute([$order_id, $data['product_id'], $data['size'], $data['quantity'], $data['price'], $data['subtotal']]);
        }

        $conn->commit();
        $success_order_id = $order_id;
        
        // JIKA MEMILIH QRIS, MINTA TOKEN KE MIDTRANS
        if ($payment_method == 'QRIS') {
            $transaction_details = [
                'order_id' => 'ORD-' . $order_id . '-' . time(), // Order ID unik
                'gross_amount' => $grand_total,
            ];
            $customer_details = [
                'first_name' => $name,
                'phone' => $phone,
                'billing_address' => ['address' => $address]
            ];
            $transaction = [
                'transaction_details' => $transaction_details,
                'customer_details' => $customer_details,
                'item_details' => $midtrans_item_details
            ];

            // Dapatkan token dari Midtrans
            $snapToken = \Midtrans\Snap::getSnapToken($transaction);
        }

        unset($_SESSION['cart']);

    } catch (Exception $e) {
        $conn->rollBack();
        $error_message = "Kesalahan: " . $e->getMessage();
    }
}

// ==========================================
// AMBIL DATA PROFIL UNTUK AUTO-FILL CHECKOUT
// ==========================================
$default_name = "";
$default_phone = "";
$default_address = "";

if (isset($_SESSION['user_id'])) {
    $stmt_user = $conn->prepare("SELECT name, phone, address FROM users WHERE id = ?");
    $stmt_user->execute([$_SESSION['user_id']]);
    $user_data = $stmt_user->fetch(PDO::FETCH_ASSOC);
    if ($user_data) {
        $default_name = $user_data['name'];
        $default_phone = $user_data['phone'] ?? '';
        $default_address = $user_data['address'] ?? '';
    }
}
// ==========================================

include 'includes/header.php';
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 mb-24">
    <?php if ($success_order_id): ?>
        <div class="bg-green-50 border border-green-200 rounded-lg p-10 text-center max-w-2xl mx-auto shadow-sm">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Pesanan Dibuat!</h1>
            <p class="text-gray-600 mb-6">Nomor Pesanan Anda: <strong>#ORD-<?php echo str_pad($success_order_id, 5, "0", STR_PAD_LEFT); ?></strong></p>
            
            <?php if(isset($snapToken)): ?>
                <p class="text-amber-600 mb-4 font-medium bg-amber-50 p-3 rounded">Selesaikan pembayaran Anda pada pop-up yang muncul. Jika pop-up tidak muncul, klik tombol di bawah.</p>
                <button id="pay-button" class="px-8 py-3 bg-blue-600 text-white rounded-md font-bold mb-4 hover:bg-blue-700 transition">Bayar Sekarang</button>
            <?php endif; ?>

            <div class="flex justify-center gap-4 mt-4">
                <a href="index.php" class="px-6 py-3 bg-gray-200 text-gray-800 rounded-md font-medium hover:bg-gray-300 transition">Kembali ke Beranda</a>
                <a href="print_receipt.php?id=<?php echo $success_order_id; ?>" target="_blank" class="px-6 py-3 bg-black text-white rounded-md font-medium hover:bg-gray-800 transition">Cetak PDF Struk</a>
            </div>
        </div>

    <?php else: ?>
        <h1 class="text-3xl font-bold mb-8 uppercase">Checkout</h1>

        <?php if (isset($error_message)): ?>
            <div class="bg-red-100 text-red-700 px-4 py-3 rounded relative mb-6"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <form action="" method="POST" class="flex flex-col lg:flex-row gap-10">
            <div class="lg:w-2/3">
                <div class="bg-white rounded-lg p-6 border shadow-sm">
                    <h2 class="text-xl font-bold mb-6 border-b pb-2">Informasi Pengiriman</h2>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap</label>
                        <input type="text" name="customer_name" value="<?php echo htmlspecialchars($default_name); ?>" required class="w-full px-3 py-2 border rounded-md focus:ring-1 focus:ring-black outline-none">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">No HP (WhatsApp)</label>
                        <input type="text" name="customer_phone" value="<?php echo htmlspecialchars($default_phone); ?>" required class="w-full px-3 py-2 border rounded-md focus:ring-1 focus:ring-black outline-none">
                    </div>
                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Alamat Lengkap</label>
                        <textarea name="customer_address" rows="3" required class="w-full px-3 py-2 border rounded-md focus:ring-1 focus:ring-black outline-none"><?php echo htmlspecialchars($default_address); ?></textarea>
                    </div>

                    <h2 class="text-xl font-bold mb-6 border-b pb-2 mt-8">Metode Pembayaran</h2>
                    <div class="flex gap-4">
                        <label class="w-1/2 cursor-pointer">
                            <input type="radio" name="payment_method" value="QRIS" class="peer sr-only" checked>
                            <div class="border rounded-md p-4 flex flex-col items-center peer-checked:border-black peer-checked:bg-gray-50">
                                <span class="font-bold text-lg mb-1">QRIS / E-Wallet</span>
                                <span class="text-xs text-gray-500 text-center">Otomatis via Midtrans</span>
                            </div>
                        </label>
                        <label class="w-1/2 cursor-pointer">
                            <input type="radio" name="payment_method" value="Cash" class="peer sr-only">
                            <div class="border rounded-md p-4 flex flex-col items-center peer-checked:border-black peer-checked:bg-gray-50">
                                <span class="font-bold text-lg mb-1">Cash</span>
                                <span class="text-xs text-gray-500 text-center">Konfirmasi manual</span>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <div class="lg:w-1/3">
                <div class="bg-gray-50 rounded-lg p-6 border sticky top-24">
                    <h2 class="text-lg font-bold mb-4 uppercase border-b pb-2">Pesanan Anda</h2>
                    <div class="space-y-4 mb-6">
                        <?php 
                        $grand_total = 0;
                        foreach ($_SESSION['cart'] as $item): 
                            $stmt = $conn->prepare("SELECT name, price FROM products WHERE id = ?");
                            $stmt->execute([$item['product_id']]);
                            $product = $stmt->fetch(PDO::FETCH_ASSOC);
                            if ($product):
                                $subtotal = $product['price'] * $item['quantity'];
                                $grand_total += $subtotal;
                        ?>
                        <div class="flex justify-between text-sm">
                            <div>
                                <p class="font-semibold"><?php echo htmlspecialchars($product['name']); ?></p>
                                <p class="text-gray-500">Ukuran: <?php echo $item['size']; ?> x <?php echo $item['quantity']; ?></p>
                            </div>
                            <p class="font-medium">Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></p>
                        </div>
                        <?php endif; endforeach; ?>
                    </div>
                    <div class="border-t pt-4 mb-6 flex justify-between items-center">
                        <span class="font-bold text-lg">Total</span>
                        <span class="font-bold text-2xl">Rp <?php echo number_format($grand_total, 0, ',', '.'); ?></span>
                    </div>
                    <button type="submit" name="place_order" class="w-full bg-black text-white font-bold py-4 rounded-md hover:bg-gray-800 uppercase">
                        Buat Pesanan
                    </button>
                </div>
            </div>
        </form>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>

<?php if(isset($snapToken)): ?>
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="<?php echo $clientKey; ?>"></script>
<script type="text/javascript">
    // Fungsi untuk memanggil pop-up Snap
    function triggerSnap() {
        window.snap.pay('<?php echo $snapToken; ?>', {
            onSuccess: function(result){
                alert("Pembayaran berhasil!");
            },
            onPending: function(result){
                alert("Menunggu pembayaran. Silakan selesaikan transaksi Anda.");
            },
            onError: function(result){
                alert("Pembayaran gagal!");
            },
            onClose: function(){
                console.log('Pop-up ditutup tanpa menyelesaikan pembayaran');
            }
        });
    }

    // Otomatis munculkan pop-up saat halaman load
    document.addEventListener("DOMContentLoaded", function() {
        triggerSnap();
    });

    // Jika user tidak sengaja menutup pop-up, mereka bisa klik tombol "Bayar Sekarang"
    document.getElementById('pay-button').onclick = function(){
        triggerSnap();
    };
</script>
<?php endif; ?>