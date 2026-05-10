<?php
session_start();
require_once 'config/database.php';

if (isset($_POST['register'])) {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    // Mengenkripsi password demi keamanan
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Cek apakah email sudah terdaftar
    $stmt_check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt_check->execute([$email]);
    if ($stmt_check->rowCount() > 0) {
        $error = "Email sudah terdaftar. Silakan gunakan email lain atau login.";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'customer')");
        $stmt->execute([$name, $email, $password]);
        header("Location: login.php?success=1");
        exit();
    }
}
include 'includes/header.php';
?>
<div class="flex justify-center items-center mt-16 mb-24">
    <div class="bg-white p-8 rounded-lg shadow-sm border w-full max-w-md">
        <h2 class="text-2xl font-bold text-center mb-6 uppercase">Daftar Akun AnK Store</h2>
        <?php if(isset($error)): ?><div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm"><?php echo $error; ?></div><?php endif; ?>
        
        <form method="POST" action="">
            <div class="mb-4">
                <label class="block text-sm font-bold mb-2">Nama Lengkap</label>
                <input type="text" name="name" required class="w-full px-3 py-2 border rounded-md focus:ring-1 focus:ring-black outline-none">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-bold mb-2">Email</label>
                <input type="email" name="email" required class="w-full px-3 py-2 border rounded-md focus:ring-1 focus:ring-black outline-none">
            </div>
            <div class="mb-6">
                <label class="block text-sm font-bold mb-2">Password</label>
                <input type="password" name="password" required class="w-full px-3 py-2 border rounded-md focus:ring-1 focus:ring-black outline-none">
            </div>
            <button type="submit" name="register" class="w-full bg-black text-white font-bold py-3 rounded-md hover:bg-gray-800 uppercase">Daftar Sekarang</button>
        </form>
        <p class="text-center mt-4 text-sm text-gray-600">Sudah punya akun? <a href="login.php" class="text-black font-bold underline">Masuk di sini</a></p>
    </div>
</div>
<?php include 'includes/footer.php'; ?>