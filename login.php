<?php
session_start();
require_once 'config/database.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND role = 'customer'");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verifikasi password yang dienkripsi
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        // Jika centang "Ingat Saya", buat cookie berlaku 30 hari
        if (isset($_POST['remember'])) {
            setcookie('auto_login_id', $user['id'], time() + (86400 * 30), "/"); 
        }

        // === PENINGKATAN UX: Redirect Pintar ===
        // Jika user login karena disuruh dari halaman checkout, kembalikan ke checkout
        if (isset($_GET['msg']) && $_GET['msg'] == 'checkout') {
            header("Location: checkout.php");
        } else {
            // Jika login normal, arahkan ke beranda
            header("Location: index.php");
        }
        exit();
        // ======================================
    } else {
        $error = "Email atau password salah!";
    }
}
include 'includes/header.php';
?>
<div class="flex justify-center items-center mt-16 mb-24">
    <div class="bg-white p-8 rounded-lg shadow-sm border w-full max-w-md">
        <h2 class="text-2xl font-bold text-center mb-6 uppercase">Masuk</h2>
        
        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'checkout'): ?>
            <div class="bg-blue-50 text-blue-700 border border-blue-200 p-3 rounded mb-6 text-sm text-center">
                Silakan Masuk atau Daftar terlebih dahulu untuk melanjutkan ke Pembayaran.
            </div>
        <?php endif; ?>
        <?php if(isset($_GET['success'])): ?><div class="bg-green-100 text-green-700 p-3 rounded mb-4 text-sm">Pendaftaran berhasil! Silakan masuk.</div><?php endif; ?>
        <?php if(isset($error)): ?><div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm"><?php echo $error; ?></div><?php endif; ?>
        
        <form method="POST" action="">
            <div class="mb-4">
                <label class="block text-sm font-bold mb-2">Email</label>
                <input type="email" name="email" required class="w-full px-3 py-2 border rounded-md focus:ring-1 focus:ring-black outline-none">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-bold mb-2">Password</label>
                <input type="password" name="password" required class="w-full px-3 py-2 border rounded-md focus:ring-1 focus:ring-black outline-none">
            </div>
            <div class="mb-6 flex items-center">
                <input type="checkbox" name="remember" id="remember" class="mr-2 cursor-pointer">
                <label for="remember" class="text-sm cursor-pointer select-none">Ingat Saya (Auto-Login)</label>
            </div>
            <button type="submit" name="login" class="w-full bg-black text-white font-bold py-3 rounded-md hover:bg-gray-800 uppercase">Masuk</button>
        </form>
        
        <p class="text-center mt-4 text-sm text-gray-600">Belum punya akun? <a href="register.php<?php echo isset($_GET['msg']) && $_GET['msg'] == 'checkout' ? '?msg=checkout' : ''; ?>" class="text-black font-bold underline">Daftar di sini</a></p>
        
        <div class="mt-8 pt-4 border-t border-gray-200 text-center">
            <a href="admin_login.php" class="text-xs font-bold text-gray-400 hover:text-black uppercase tracking-wider transition-colors">
                Masuk sebagai Administrator
            </a>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>