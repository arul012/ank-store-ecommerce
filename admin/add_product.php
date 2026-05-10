<?php
session_start();

// GEMBOK KEAMANAN ADMIN
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../admin_login.php");
    exit();
}

require_once '../config/database.php';

// Ambil data kategori untuk pilihan dropdown
$stmt_cats = $conn->query("SELECT * FROM categories");
$categories = $stmt_cats->fetchAll(PDO::FETCH_ASSOC);

// PROSES SIMPAN DATA
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    
    // Logika Upload Gambar
    $target_dir = "../assets/images/products/";
    $file_extension = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
    // Mengubah nama file menjadi unik agar tidak bentrok
    $new_filename = uniqid("reclays_") . "." . $file_extension; 
    $target_file = $target_dir . $new_filename;
    
    // Simpan path ke database tanpa '../' agar bisa dibaca dari index luar
    $db_image_path = "assets/images/products/" . $new_filename;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        // Jika upload berhasil, simpan data ke database
        $stmt = $conn->prepare("INSERT INTO products (category_id, name, description, price, image_url) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$category_id, $name, $description, $price, $db_image_path]);
        
        header("Location: index.php");
        exit();
    } else {
        $error = "Gagal mengunggah gambar. Pastikan folder assets/images/products sudah dibuat.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk - AnK Store Reclays</title>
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

    <div class="flex-1 p-10">
        <div class="max-w-2xl bg-white rounded-lg shadow-sm p-8">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Tambah Produk Baru</h1>

            <?php if(isset($error)): ?>
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="" method="POST" enctype="multipart/form-data">
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Nama Produk</label>
                    <input type="text" name="name" required class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-2 focus:ring-black focus:outline-none">
                </div>

                <div class="flex gap-4 mb-4">
                    <div class="w-1/2">
                        <label class="block text-gray-700 font-medium mb-2">Kategori</label>
                        <select name="category_id" required class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-2 focus:ring-black focus:outline-none bg-white">
                            <option value="">Pilih Kategori...</option>
                            <?php foreach($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="w-1/2">
                        <label class="block text-gray-700 font-medium mb-2">Harga (Rp)</label>
                        <input type="number" name="price" required class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-2 focus:ring-black focus:outline-none">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Deskripsi Produk</label>
                    <textarea name="description" rows="5" required class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-2 focus:ring-black focus:outline-none"></textarea>
                </div>

                <div class="mb-8">
                    <label class="block text-gray-700 font-medium mb-2">Foto Produk</label>
                    <input type="file" name="image" accept="image/*" required class="w-full border border-gray-300 rounded px-4 py-2">
                </div>

                <div class="flex gap-4">
                    <button type="submit" name="submit" class="bg-black text-white px-6 py-2 rounded font-medium hover:bg-gray-800 transition">Simpan Produk</button>
                    <a href="index.php" class="bg-gray-200 text-gray-800 px-6 py-2 rounded font-medium hover:bg-gray-300 transition">Batal</a>
                </div>

            </form>
        </div>
    </div>

</body>
</html>