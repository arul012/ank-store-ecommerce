<?php
session_start();

// GEMBOK KEAMANAN ADMIN
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../admin_login.php");
    exit();
}

require_once '../config/database.php';

// Pastikan ada ID yang dikirim
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

// Ambil data produk yang akan diedit
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("Produk tidak ditemukan.");
}

// Ambil data kategori untuk pilihan dropdown
$stmt_cats = $conn->query("SELECT * FROM categories");
$categories = $stmt_cats->fetchAll(PDO::FETCH_ASSOC);

// PROSES UPDATE DATA
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    
    // Cek apakah admin mengunggah gambar baru
    if (!empty($_FILES["image"]["name"])) {
        // Logika jika ada gambar baru
        $target_dir = "../assets/images/products/";
        $file_extension = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
        $new_filename = uniqid("reclays_") . "." . $file_extension; 
        $target_file = $target_dir . $new_filename;
        $db_image_path = "assets/images/products/" . $new_filename;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            // Hapus gambar lama dari folder jika ada (kecuali link eksternal dummy)
            if (file_exists("../" . $product['image_url']) && !str_contains($product['image_url'], 'http')) {
                unlink("../" . $product['image_url']);
            }

            // Update database termasuk gambar baru
            $stmt_update = $conn->prepare("UPDATE products SET category_id=?, name=?, description=?, price=?, image_url=? WHERE id=?");
            $stmt_update->execute([$category_id, $name, $description, $price, $db_image_path, $id]);
        } else {
            $error = "Gagal mengunggah gambar baru.";
        }
    } else {
        // Logika jika gambar TIDAK diubah (update teks saja)
        $stmt_update = $conn->prepare("UPDATE products SET category_id=?, name=?, description=?, price=? WHERE id=?");
        $stmt_update->execute([$category_id, $name, $description, $price, $id]);
    }

    if (!isset($error)) {
        header("Location: index.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk - Admin AnK Store</title>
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
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Produk</h1>

            <?php if(isset($error)): ?>
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="" method="POST" enctype="multipart/form-data">
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Nama Produk</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-2 focus:ring-black focus:outline-none">
                </div>

                <div class="flex gap-4 mb-4">
                    <div class="w-1/2">
                        <label class="block text-gray-700 font-medium mb-2">Kategori</label>
                        <select name="category_id" required class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-2 focus:ring-black focus:outline-none bg-white">
                            <?php foreach($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" <?php echo ($cat['id'] == $product['category_id']) ? 'selected' : ''; ?>>
                                    <?php echo $cat['name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="w-1/2">
                        <label class="block text-gray-700 font-medium mb-2">Harga (Rp)</label>
                        <input type="number" name="price" value="<?php echo $product['price']; ?>" required class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-2 focus:ring-black focus:outline-none">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Deskripsi Produk</label>
                    <textarea name="description" rows="5" required class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-2 focus:ring-black focus:outline-none"><?php echo htmlspecialchars($product['description']); ?></textarea>
                </div>

                <div class="mb-8">
                    <label class="block text-gray-700 font-medium mb-2">Foto Produk (Biarkan kosong jika tidak ingin mengubah foto)</label>
                    <div class="flex items-center gap-4 mb-3">
                        <img src="<?php echo str_contains($product['image_url'], 'http') ? $product['image_url'] : '../' . $product['image_url']; ?>" alt="Preview" class="w-20 h-20 object-cover rounded border">
                        <input type="file" name="image" accept="image/*" class="w-full border border-gray-300 rounded px-4 py-2">
                    </div>
                </div>

                <div class="flex gap-4">
                    <button type="submit" name="submit" class="bg-black text-white px-6 py-2 rounded font-medium hover:bg-gray-800 transition">Update Produk</button>
                    <a href="index.php" class="bg-gray-200 text-gray-800 px-6 py-2 rounded font-medium hover:bg-gray-300 transition">Batal</a>
                </div>

            </form>
        </div>
    </div>

</body>
</html>