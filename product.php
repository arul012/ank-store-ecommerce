<?php
// Memanggil koneksi database
require_once 'config/database.php';

// Memeriksa apakah ada parameter 'id' di URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Mengambil data produk spesifik beserta nama kategorinya
    $stmt = $conn->prepare("SELECT products.*, categories.name as category_name FROM products LEFT JOIN categories ON products.category_id = categories.id WHERE products.id = ? LIMIT 1");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    // Jika id produk tidak ditemukan di database
    if (!$product) {
        die("<div class='text-center mt-20 text-2xl font-bold'>Produk tidak ditemukan.</div>");
    }
} else {
    // Jika user mengakses product.php tanpa ID
    header("Location: index.php");
    exit();
}

// Memanggil Header
include 'includes/header.php';
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 mb-24">
    <a href="index.php" class="text-gray-500 hover:text-black mb-8 inline-flex items-center transition-colors">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
        </svg>
        Kembali ke Katalog
    </a>
    
    <div class="flex flex-col md:flex-row gap-12">
        <div class="md:w-1/2">
            <div class="bg-gray-100 rounded-lg overflow-hidden shadow-sm">
                <img src="<?php echo $product['image_url']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="w-full h-auto object-cover hover:scale-105 transition-transform duration-500">
            </div>
        </div>
        
        <div class="md:w-1/2 flex flex-col justify-center">
            <p class="text-sm text-gray-500 uppercase tracking-widest mb-2"><?php echo htmlspecialchars($product['category_name']); ?></p>
            
            <h1 class="text-4xl font-bold mb-4 text-gray-900"><?php echo htmlspecialchars($product['name']); ?></h1>
            
            <p class="text-2xl font-semibold text-black mb-6">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></p>
            
            <div class="mb-8">
                <h3 class="text-lg font-medium mb-3 border-b pb-2">Deskripsi Produk</h3>
                <p class="text-gray-600 leading-relaxed text-justify">
                    <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                </p>
            </div>
            
            <form action="cart.php" method="POST">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                
                <div class="mb-8">
                    <div class="flex justify-between items-center mb-3">
                        <h3 class="text-sm font-medium text-gray-900">Pilih Ukuran</h3>
                        <span class="text-sm text-gray-500 underline cursor-pointer hover:text-black">Panduan Ukuran</span>
                    </div>
                    
                    <div class="grid grid-cols-4 gap-4">
                        <label class="cursor-pointer">
                            <input type="radio" name="size" value="S" class="peer sr-only" required>
                            <div class="rounded-md border border-gray-300 py-3 text-center peer-checked:border-black peer-checked:bg-black peer-checked:text-white hover:bg-gray-50 transition-colors">S</div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="size" value="M" class="peer sr-only">
                            <div class="rounded-md border border-gray-300 py-3 text-center peer-checked:border-black peer-checked:bg-black peer-checked:text-white hover:bg-gray-50 transition-colors">M</div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="size" value="L" class="peer sr-only">
                            <div class="rounded-md border border-gray-300 py-3 text-center peer-checked:border-black peer-checked:bg-black peer-checked:text-white hover:bg-gray-50 transition-colors">L</div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="size" value="XL" class="peer sr-only">
                            <div class="rounded-md border border-gray-300 py-3 text-center peer-checked:border-black peer-checked:bg-black peer-checked:text-white hover:bg-gray-50 transition-colors">XL</div>
                        </label>
                    </div>
                </div>
                
                <div class="flex gap-4 mb-4">
                    <div class="w-1/4">
                        <input type="number" name="quantity" value="1" min="1" class="w-full border border-gray-300 rounded-md py-4 px-4 text-center focus:outline-none focus:ring-2 focus:ring-black">
                    </div>
                    <button type="submit" name="add_to_cart" class="w-3/4 bg-black text-white font-bold uppercase tracking-wider py-4 rounded-md hover:bg-gray-800 transition-colors flex justify-center items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        Tambah ke Keranjang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php 
// Memanggil Footer
include 'includes/footer.php'; 
?>