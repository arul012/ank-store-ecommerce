<?php
session_start();

// GEMBOK KEAMANAN ADMIN
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../admin_login.php");
    exit();
}

require_once '../config/database.php';

if (!isset($_GET['id'])) {
    header("Location: orders.php");
    exit();
}

$order_id = $_GET['id'];

// Ambil data utama pesanan
$stmt_order = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt_order->execute([$order_id]);
$order = $stmt_order->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die("Pesanan tidak ditemukan.");
}

// Ambil detail baju yang dibeli
$stmt_items = $conn->prepare("
    SELECT order_items.*, products.name as product_name, products.image_url 
    FROM order_items 
    JOIN products ON order_items.product_id = products.id 
    WHERE order_items.order_id = ?
");
$stmt_items->execute([$order_id]);
$items = $stmt_items->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pesanan #ORD-<?php echo str_pad($order_id, 5, "0", STR_PAD_LEFT); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans p-10">

    <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-sm p-8">
        <div class="flex justify-between items-center border-b pb-4 mb-6">
            <h1 class="text-2xl font-bold">Detail Pesanan <span class="text-blue-600">#ORD-<?php echo str_pad($order_id, 5, "0", STR_PAD_LEFT); ?></span></h1>
            <a href="orders.php" class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-black transition">Kembali</a>
        </div>

        <div class="grid grid-cols-2 gap-8 mb-8">
            <div class="bg-gray-50 p-4 rounded border">
                <h3 class="font-bold text-gray-700 border-b pb-2 mb-3">Informasi Pelanggan</h3>
                <p><strong>Nama:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
                <p><strong>No. HP:</strong> <?php echo htmlspecialchars($order['customer_phone']); ?></p>
                <p><strong>Alamat:</strong> <?php echo nl2br(htmlspecialchars($order['customer_address'])); ?></p>
            </div>
            <div class="bg-gray-50 p-4 rounded border">
                <h3 class="font-bold text-gray-700 border-b pb-2 mb-3">Status Transaksi</h3>
                <p><strong>Tanggal:</strong> <?php echo date('d M Y, H:i', strtotime($order['order_date'])); ?></p>
                <p><strong>Metode Pembayaran:</strong> <?php echo $order['payment_method']; ?></p>
                <p><strong>Status Pembayaran:</strong> <span class="font-bold text-<?php echo $order['payment_status'] == 'Paid' ? 'green' : 'yellow'; ?>-600"><?php echo $order['payment_status']; ?></span></p>
                <p><strong>Status Pengiriman:</strong> <span class="font-bold"><?php echo $order['shipping_status']; ?></span></p>
            </div>
        </div>

        <h3 class="font-bold text-xl mb-4">Daftar Barang Dibeli</h3>
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-100">
                    <th class="p-3 border-b">Produk</th>
                    <th class="p-3 border-b text-center">Ukuran</th>
                    <th class="p-3 border-b text-center">Qty</th>
                    <th class="p-3 border-b text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($items as $item): ?>
                <tr>
                    <td class="p-3 border-b flex items-center gap-4">
                        <img src="<?php echo str_contains($item['image_url'], 'http') ? $item['image_url'] : '../' . $item['image_url']; ?>" alt="Foto" class="w-12 h-12 object-cover rounded">
                        <span class="font-medium"><?php echo htmlspecialchars($item['product_name']); ?></span>
                    </td>
                    <td class="p-3 border-b text-center font-bold"><?php echo $item['size']; ?></td>
                    <td class="p-3 border-b text-center"><?php echo $item['quantity']; ?></td>
                    <td class="p-3 border-b text-right font-medium">Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <div class="text-right mt-6">
            <h2 class="text-2xl font-bold">Total: Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></h2>
        </div>
    </div>

</body>
</html>