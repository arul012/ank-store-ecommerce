<?php
session_start();
require_once 'config/database.php';

// Pastikan hanya user yang sudah login yang bisa mengakses halaman ini
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Mengambil riwayat pesanan khusus untuk user yang sedang login, diurutkan dari yang terbaru
$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 mb-24">
    <h1 class="text-3xl font-bold mb-2 uppercase">Riwayat Pesanan</h1>
    <p class="text-gray-500 mb-8">Lacak status pesanan dan lihat riwayat belanja Anda di sini.</p>

    <?php if(count($orders) > 0): ?>
        <div class="space-y-6">
            <?php foreach($orders as $order): ?>
                <div class="bg-white border rounded-lg shadow-sm overflow-hidden">
                    <div class="bg-gray-50 px-6 py-4 border-b flex flex-col md:flex-row md:justify-between md:items-center gap-4">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Dipesan pada <?php echo date('d M Y, H:i', strtotime($order['order_date'])); ?></p>
                            <h3 class="font-bold text-lg">Order <span class="text-blue-600">#ORD-<?php echo str_pad($order['id'], 5, "0", STR_PAD_LEFT); ?></span></h3>
                        </div>
                        
                        <div>
                            <?php 
                                $status_bg = 'bg-gray-200 text-gray-800'; // Default Menunggu
                                if ($order['shipping_status'] == 'Diproses') $status_bg = 'bg-yellow-100 text-yellow-800 border border-yellow-200';
                                if ($order['shipping_status'] == 'Dikirim') $status_bg = 'bg-blue-100 text-blue-800 border border-blue-200';
                                if ($order['shipping_status'] == 'Selesai') $status_bg = 'bg-green-100 text-green-800 border border-green-200';
                            ?>
                            <span class="px-4 py-2 rounded-full text-sm font-bold <?php echo $status_bg; ?>">
                                Status: <?php echo $order['shipping_status']; ?>
                            </span>
                        </div>
                    </div>

                    <div class="p-6 flex flex-col md:flex-row justify-between items-center gap-6">
                        <div class="w-full md:w-2/3 grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Total Belanja</p>
                                <p class="font-bold text-xl">Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Metode Pembayaran</p>
                                <p class="font-medium"><?php echo $order['payment_method']; ?></p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Status Pembayaran</p>
                                <?php if($order['payment_status'] == 'Paid'): ?>
                                    <p class="font-bold text-green-600 flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                        Lunas
                                    </p>
                                <?php else: ?>
                                    <p class="font-bold text-yellow-600">Pending</p>
                                <?php endif; ?>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Penerima</p>
                                <p class="font-medium truncate"><?php echo htmlspecialchars($order['customer_name']); ?></p>
                            </div>
                        </div>

                        <div class="w-full md:w-1/3 flex justify-end">
                            <a href="print_receipt.php?id=<?php echo $order['id']; ?>" target="_blank" class="w-full md:w-auto text-center border-2 border-black text-black px-6 py-3 rounded-md font-bold hover:bg-black hover:text-white transition uppercase text-sm">
                                Lihat / Cetak Struk
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-16 text-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
            </svg>
            <h2 class="text-2xl font-bold mb-2">Belum ada pesanan</h2>
            <p class="text-gray-500 mb-6">Anda belum pernah melakukan transaksi di toko kami.</p>
            <a href="index.php" class="bg-black text-white px-8 py-3 rounded-md font-medium hover:bg-gray-800 transition">Mulai Belanja</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>