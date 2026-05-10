<?php
session_start();

// GEMBOK KEAMANAN ADMIN
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../admin_login.php");
    exit();
}

require_once '../config/database.php';

// PROSES UPDATE STATUS PESANAN
if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $payment_status = $_POST['payment_status'];
    $shipping_status = $_POST['shipping_status'];
    
    $stmt = $conn->prepare("UPDATE orders SET payment_status = ?, shipping_status = ? WHERE id = ?");
    $stmt->execute([$payment_status, $shipping_status, $order_id]);
    
    header("Location: orders.php");
    exit();
}

// AMBIL SEMUA DATA PESANAN (Urutkan dari yang terbaru)
$stmt = $conn->prepare("SELECT * FROM orders ORDER BY order_date DESC");
$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Pesanan - Admin AnK Store</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans flex">

   <div class="w-64 bg-black text-white min-h-screen p-6 flex flex-col">
        <h2 class="text-2xl font-bold uppercase tracking-wider mb-8">AnK Store Admin</h2>
        <ul class="space-y-4 flex-grow">
            <li><a href="index.php" class="block py-2 px-4 hover:bg-gray-800 rounded font-medium transition">Data Produk</a></li>
            <li><a href="orders.php" class="block py-2 px-4 hover:bg-gray-800 rounded font-medium transition">Data Pesanan</a></li>
            <li><a href="../index.php" target="_blank" class="block py-2 px-4 hover:bg-gray-800 rounded transition">Lihat Website</a></li>
        </ul>
        
        <div class="mt-auto pt-8 border-t border-gray-800">
            <a href="logout.php" onclick="return confirm('Yakin ingin keluar dari Dashboard?');" class="block w-full text-center py-2 px-4 bg-red-600 hover:bg-red-700 text-white rounded font-bold transition">
                Logout Admin
            </a>
        </div>
    </div>

    <div class="flex-1 p-10 h-screen overflow-y-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Manajemen Pesanan</h1>

        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-gray-800 text-white uppercase tracking-wide">
                        <th class="p-4">ID Pesanan</th>
                        <th class="p-4">Tanggal & Pelanggan</th>
                        <th class="p-4">Total & Metode</th>
                        <th class="p-4">Status Pembayaran</th>
                        <th class="p-4">Status Pengiriman</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php if(count($orders) > 0): ?>
                        <?php foreach($orders as $row): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="p-4 font-bold">#ORD-<?php echo str_pad($row['id'], 5, "0", STR_PAD_LEFT); ?></td>
                            <td class="p-4">
                                <p class="font-semibold text-gray-900"><?php echo htmlspecialchars($row['customer_name']); ?></p>
                                <p class="text-xs text-gray-500"><?php echo date('d M Y, H:i', strtotime($row['order_date'])); ?></p>
                            </td>
                            <td class="p-4">
                                <p class="font-bold text-black">Rp <?php echo number_format($row['total_amount'], 0, ',', '.'); ?></p>
                                <p class="text-xs text-gray-500 font-medium"><?php echo $row['payment_method']; ?></p>
                            </td>
                            
                            <form action="" method="POST">
                                <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                                
                                <td class="p-4">
                                    <select name="payment_status" class="border rounded px-2 py-1 text-sm <?php echo $row['payment_status'] == 'Paid' ? 'bg-green-100 text-green-800 border-green-200' : 'bg-yellow-100 text-yellow-800 border-yellow-200'; ?>">
                                        <option value="Pending" <?php echo $row['payment_status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="Paid" <?php echo $row['payment_status'] == 'Paid' ? 'selected' : ''; ?>>Lunas (Paid)</option>
                                        <option value="Failed" <?php echo $row['payment_status'] == 'Failed' ? 'selected' : ''; ?>>Gagal</option>
                                    </select>
                                </td>
                                <td class="p-4">
                                    <select name="shipping_status" class="border border-gray-300 rounded px-2 py-1 text-sm bg-white">
                                        <option value="Menunggu" <?php echo $row['shipping_status'] == 'Menunggu' ? 'selected' : ''; ?>>Menunggu</option>
                                        <option value="Diproses" <?php echo $row['shipping_status'] == 'Diproses' ? 'selected' : ''; ?>>Diproses (Packing)</option>
                                        <option value="Dikirim" <?php echo $row['shipping_status'] == 'Dikirim' ? 'selected' : ''; ?>>Dikirim</option>
                                        <option value="Selesai" <?php echo $row['shipping_status'] == 'Selesai' ? 'selected' : ''; ?>>Selesai</option>
                                    </select>
                                </td>
                                <td class="p-4 text-center">
                                    <button type="submit" name="update_status" class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700 transition w-full mb-2">Update</button>
                                    <a href="order_detail.php?id=<?php echo $row['id']; ?>" class="block bg-gray-200 text-gray-800 px-3 py-1 rounded hover:bg-gray-300 transition w-full text-center">Detail Baju</a>
                                </td>
                            </form>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="p-8 text-center text-gray-500">Belum ada pesanan masuk.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>