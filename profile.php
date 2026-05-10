<?php
session_start();
require_once 'config/database.php';

// Hanya user yang login yang bisa mengakses halaman profil
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// PROSES UPDATE PROFIL
if (isset($_POST['update_profile'])) {
    $name = htmlspecialchars($_POST['name']);
    $phone = htmlspecialchars($_POST['phone']);
    $address = htmlspecialchars($_POST['address']);
    
    $stmt = $conn->prepare("UPDATE users SET name = ?, phone = ?, address = ? WHERE id = ?");
    if ($stmt->execute([$name, $phone, $address, $user_id])) {
        // Update session name agar nama di header langsung berubah jika diedit
        $_SESSION['user_name'] = $name;
        $success_msg = "Profil berhasil diperbarui!";
    } else {
        $error_msg = "Gagal memperbarui profil.";
    }
}

// AMBIL DATA USER TERKINI
$stmt_user = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt_user->execute([$user_id]);
$user = $stmt_user->fetch(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 mb-24">
    <h1 class="text-3xl font-bold mb-2 uppercase">Profil Saya</h1>
    <p class="text-gray-500 mb-8">Kelola informasi data diri dan alamat pengiriman default Anda.</p>

    <?php if(isset($success_msg)): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6"><?php echo $success_msg; ?></div>
    <?php endif; ?>
    <?php if(isset($error_msg)): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6"><?php echo $error_msg; ?></div>
    <?php endif; ?>

    <div class="bg-white rounded-lg shadow-sm border p-8">
        <form action="" method="POST">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Email (Tidak dapat diubah)</label>
                <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled class="w-full px-3 py-2 border rounded-md bg-gray-100 text-gray-500 cursor-not-allowed">
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required class="w-full px-3 py-2 border rounded-md focus:ring-1 focus:ring-black outline-none">
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nomor WhatsApp / HP</label>
                <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" placeholder="Contoh: 08123456789" class="w-full px-3 py-2 border rounded-md focus:ring-1 focus:ring-black outline-none">
            </div>
            
            <div class="mb-8">
                <label class="block text-gray-700 text-sm font-bold mb-2">Alamat Pengiriman Default (Termasuk Kodepos)</label>
                <textarea name="address" rows="4" placeholder="Tuliskan alamat lengkap Anda di sini..." class="w-full px-3 py-2 border rounded-md focus:ring-1 focus:ring-black outline-none"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
            </div>
            
            <button type="submit" name="update_profile" class="bg-black text-white px-8 py-3 rounded-md font-bold hover:bg-gray-800 transition w-full md:w-auto uppercase">
                Simpan Perubahan
            </button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>