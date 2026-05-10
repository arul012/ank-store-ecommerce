<?php 
require_once 'config/database.php';
include 'includes/header.php'; 

// 1. Mengambil data KATEGORI untuk menu filter
$stmt_cats = $conn->query("SELECT * FROM categories ORDER BY id ASC");
$categories = $stmt_cats->fetchAll(PDO::FETCH_ASSOC);

// 2. Mengecek apakah ada kategori yang sedang dipilih (diklik oleh user)
$active_category = isset($_GET['category']) ? $_GET['category'] : '';

// 3. Menyesuaikan Query Produk berdasarkan filter
if (!empty($active_category)) {
    $stmt = $conn->prepare("SELECT products.*, categories.name as category_name FROM products LEFT JOIN categories ON products.category_id = categories.id WHERE products.category_id = ? ORDER BY products.id DESC");
    $stmt->execute([$active_category]);
} else {
    $stmt = $conn->prepare("SELECT products.*, categories.name as category_name FROM products LEFT JOIN categories ON products.category_id = categories.id ORDER BY products.id DESC");
    $stmt->execute();
}
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="relative bg-black text-white py-32 overflow-hidden">
    <div class="absolute inset-0 opacity-40 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-gray-800 via-black to-black"></div>
    
    <div class="relative z-10 max-w-4xl mx-auto text-center px-4">
        <p class="text-sm tracking-[0.3em] text-gray-400 uppercase mb-4 font-semibold">Official Reseller Brand Reclays</p>
        <h1 class="text-5xl md:text-7xl font-extrabold mb-6 tracking-tight">Welcome to AnK Store.</h1>
        <p class="text-lg text-gray-300 mb-10 font-light max-w-2xl mx-auto">Temukan gaya terbaikmu dengan koleksi pilihan kami. Kualitas premium, desain timeless, dan 100% original.</p>
        <a href="#katalog" class="inline-block bg-white text-black px-10 py-4 rounded-full text-sm font-bold uppercase tracking-widest hover:bg-gray-200 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">Eksplor Sekarang</a>
    </div>
</div>

<div id="katalog" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-24 mb-24">
    <div class="text-center mb-16">
        <h2 class="text-3xl font-bold uppercase tracking-widest text-gray-900">Koleksi Kami</h2>
        <div class="w-16 h-1 bg-black mx-auto mt-4"></div>
    </div>
    
    <div class="flex flex-wrap justify-center gap-2 md:gap-4 mb-16">
        <a href="index.php#katalog" class="px-6 py-2 rounded-full text-sm font-medium transition-all duration-300 <?php echo empty($active_category) ? 'bg-black text-white shadow-md' : 'bg-transparent text-gray-500 hover:text-black hover:bg-gray-100'; ?>">
            Semua Koleksi
        </a>
        
        <?php foreach($categories as $cat): ?>
            <a href="index.php?category=<?php echo $cat['id']; ?>#katalog" class="px-6 py-2 rounded-full text-sm font-medium transition-all duration-300 <?php echo ($active_category == $cat['id']) ? 'bg-black text-white shadow-md' : 'bg-transparent text-gray-500 hover:text-black hover:bg-gray-100'; ?>">
                <?php echo htmlspecialchars($cat['name']); ?>
            </a>
        <?php endforeach; ?>
    </div>
    
    <?php if(count($products) > 0): ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-8 gap-y-16">
            <?php foreach($products as $row): ?>
            <div class="group block">
                <div class="relative w-full aspect-[4/5] rounded-xl overflow-hidden bg-gray-100 mb-5">
                    <a href="product.php?id=<?php echo $row['id']; ?>">
                        <img src="<?php echo $row['image_url']; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" class="w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-105">
                    </a>
                    
                    <div class="absolute inset-x-0 bottom-0 p-4 opacity-0 group-hover:opacity-100 transition-all duration-300 translate-y-4 group-hover:translate-y-0">
                        <a href="product.php?id=<?php echo $row['id']; ?>" class="block w-full bg-white/95 backdrop-blur-sm text-black text-center py-3 rounded-lg font-bold text-sm uppercase tracking-wider hover:bg-black hover:text-white transition-colors shadow-lg">
                            Lihat Detail
                        </a>
                    </div>
                </div>
                
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-widest mb-1.5"><?php echo $row['category_name']; ?></p>
                    <h3 class="text-base font-semibold text-gray-900 mb-1 group-hover:text-gray-600 transition-colors">
                        <a href="product.php?id=<?php echo $row['id']; ?>">
                            <?php echo htmlspecialchars($row['name']); ?>
                        </a>
                    </h3>
                    <p class="font-bold text-lg text-black">Rp <?php echo number_format($row['price'], 0, ',', '.'); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-24 bg-gray-50 rounded-2xl border border-dashed border-gray-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
            </svg>
            <h3 class="text-xl font-medium text-gray-900 mb-2">Koleksi Kosong</h3>
            <p class="text-gray-500">Koleksi untuk kategori ini akan segera hadir.</p>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>