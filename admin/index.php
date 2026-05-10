<?php
session_start();

// GEMBOK KEAMANAN ADMIN
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../admin_login.php");
    exit();
}

// Perhatikan titik dua (..) karena kita berada di dalam folder admin
require_once '../config/database.php'; 

// PROSES HAPUS PRODUK
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    // Ambil URL gambar untuk dihapus dari folder (opsional, untuk kebersihan server)
    $stmt_img = $conn->prepare("SELECT image_url FROM products WHERE id = ?");
    $stmt_img->execute([$id]);
    $img_data = $stmt_img->fetch(PDO::FETCH_ASSOC);
    
    if ($img_data && file_exists("../" . $img_data['image_url']) && !str_contains($img_data['image_url'], 'http')) {
        unlink("../" . $img_data['image_url']);
    }

    // Hapus dari database
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
    
    header("Location: index.php");
    exit();
}

// Ambil semua produk
$stmt = $conn->prepare("SELECT products.*, categories.name as category_name FROM products LEFT JOIN categories ON products.category_id = categories.id ORDER BY products.id DESC");
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - AnK Store</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans flex">

    <div class="w-64 bg-black text-white min-h-screen p-6 flex flex-col">
        <h2 class="text-2xl font-bold uppercase tracking-wider mb-8">Ank Store Admin</h2>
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

    <div class="flex-1 p-10">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Manajemen Produk</h1>
            <a href="add_product.php" class="bg-blue-600 text-white px-6 py-2 rounded-md font-medium hover:bg-blue-700 transition">+ Tambah Produk Baru</a>
        </div>

        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-800 text-white uppercase text-sm">
                        <th class="p-4">Foto</th>
                        <th class="p-4">Nama Produk</th>
                        <th class="p-4">Kategori</th>
                        <th class="p-4">Harga</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach($products as $row): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="p-4">
                            <img src="<?php echo str_contains($row['image_url'], 'http') ? $row['image_url'] : '../' . $row['image_url']; ?>" alt="Foto" class="w-16 h-16 object-cover rounded">
                        </td>
                        <td class="p-4 font-medium text-gray-900"><?php echo htmlspecialchars($row['name']); ?></td>
                        <td class="p-4 text-gray-500"><?php echo $row['category_name']; ?></td>
                        <td class="p-4">Rp <?php echo number_format($row['price'], 0, ',', '.'); ?></td>
                        <td class="p-4 text-center">
                            <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="bg-yellow-500 text-white px-3 py-1 rounded text-sm hover:bg-yellow-600 mr-2 transition">Edit</a>
                            <a href="index.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus produk ini?');" class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600 transition">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>