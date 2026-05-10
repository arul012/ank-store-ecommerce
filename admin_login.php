<?php
session_start();

// Jika admin sudah login, langsung arahkan ke dashboard admin
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin/index.php");
    exit();
}

// ==========================================
// KREDENSIAL ADMIN (Hardcoded)
// Silakan ubah username dan password ini sesuai keinginan Anda
$admin_username = "admin";
$admin_password = "password123";
// ==========================================

if (isset($_POST['login_admin'])) {
    $input_user = $_POST['username'];
    $input_pass = $_POST['password'];

    if ($input_user === $admin_username && $input_pass === $admin_password) {
        // Buat sesi khusus admin
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin/index.php");
        exit();
    } else {
        $error = "Username atau Password Admin salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin - Reclays</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-900 flex justify-center items-center min-h-screen">
    
    <div class="bg-white p-10 rounded-lg shadow-2xl w-full max-w-md">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold tracking-tighter text-black uppercase mb-2">RECLAYS.</h1>
            <p class="text-sm text-gray-500 font-medium">Administrator Portal</p>
        </div>

        <?php if(isset($error)): ?>
            <div class="bg-red-100 text-red-700 p-3 rounded mb-6 text-sm text-center font-medium"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-5">
                <label class="block text-sm font-bold text-gray-700 mb-2">Username</label>
                <input type="text" name="username" required class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-black outline-none bg-gray-50">
            </div>
            <div class="mb-8">
                <label class="block text-sm font-bold text-gray-700 mb-2">Password</label>
                <input type="password" name="password" required class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-black outline-none bg-gray-50">
            </div>
            <button type="submit" name="login_admin" class="w-full bg-black text-white font-bold py-3 rounded-md hover:bg-gray-800 uppercase tracking-wide transition-colors">
                Login Dashboard
            </button>
        </form>
        
        <div class="mt-6 text-center border-t pt-4">
            <a href="login.php" class="text-sm text-gray-500 hover:text-black transition-colors">← Kembali ke Login Pelanggan</a>
        </div>
    </div>

</body>
</html>