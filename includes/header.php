<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Logika AUTO-LOGIN (Fitur Ingat Saya menggunakan Cookie)
if (!isset($_SESSION['user_id']) && isset($_COOKIE['auto_login_id'])) {
    // Memastikan koneksi database tersedia di header
    if(!isset($conn)) { require_once __DIR__ . '/../config/database.php'; }
    
    $stmt_auto = $conn->prepare("SELECT id, name FROM users WHERE id = ?");
    $stmt_auto->execute([$_COOKIE['auto_login_id']]);
    $user_auto = $stmt_auto->fetch(PDO::FETCH_ASSOC);
    
    if ($user_auto) {
        $_SESSION['user_id'] = $user_auto['id'];
        $_SESSION['user_name'] = $user_auto['name'];
    }
}

// Menghitung total keranjang
$cart_count = 0;
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AnK Store. - Official Online Store</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen selection:bg-black selection:text-white">

<nav class="bg-white/90 backdrop-blur-md border-b border-gray-100 sticky top-0 z-50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20"> <div class="flex items-center">
                <a href="index.php" class="text-2xl font-extrabold tracking-widest text-black uppercase hover:opacity-70 transition-opacity">AnK Store.</a>
            </div>
            <div class="flex items-center space-x-8"> <a href="index.php" class="text-sm font-semibold text-gray-500 hover:text-black uppercase tracking-widest transition-colors">Katalog</a>
                
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="history.php" class="text-sm font-semibold text-gray-500 hover:text-black uppercase tracking-widest transition-colors">Riwayat</a>
                    <div class="border-l border-gray-200 pl-8 flex items-center gap-5">
                        <a href="profile.php" class="text-sm font-bold text-black hover:text-gray-500 transition-colors flex items-center gap-2 group">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 group-hover:text-black transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Halo, <?php echo explode(' ', $_SESSION['user_name'])[0]; ?>
                        </a>
                        <a href="logout.php" class="text-[10px] font-bold text-gray-500 border border-gray-200 hover:border-black hover:text-black hover:bg-gray-50 px-3 py-1.5 rounded-full uppercase tracking-widest transition-all">Keluar</a>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="text-sm font-semibold text-black border-b border-transparent hover:border-black transition-colors uppercase tracking-widest">Masuk / Daftar</a>
                <?php endif; ?>

                <div class="border-l border-gray-200 pl-8">
                    <a href="cart.php" class="relative text-gray-400 hover:text-black transition-colors flex items-center group">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 transform group-hover:scale-110 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        <?php if ($cart_count > 0): ?>
                            <span class="absolute -top-1.5 -right-2.5 bg-black text-white text-[10px] font-bold h-5 w-5 rounded-full flex items-center justify-center border-2 border-white shadow-sm">
                                <?php echo $cart_count; ?>
                            </span>
                        <?php endif; ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</nav>
<main class="flex-grow">