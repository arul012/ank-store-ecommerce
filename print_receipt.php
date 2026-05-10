<?php
// Memanggil koneksi database
require_once 'config/database.php';

// Memanggil autoload library Dompdf dari folder vendor
require 'vendor/autoload.php';

// Import class Dompdf
use Dompdf\Dompdf;

// Pastikan ada ID pesanan yang dikirimkan via URL
if (!isset($_GET['id'])) {
    die("ID Pesanan tidak valid.");
}

$order_id = $_GET['id'];

// 1. Ambil data pesanan utama dari tabel orders
$stmt_order = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt_order->execute([$order_id]);
$order = $stmt_order->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die("Pesanan tidak ditemukan.");
}

// 2. Ambil data barang yang dibeli dari tabel order_items (di-JOIN dengan products untuk ambil nama baju)
$stmt_items = $conn->prepare("
    SELECT oi.*, p.name as product_name 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = ?
");
$stmt_items->execute([$order_id]);
$items = $stmt_items->fetchAll(PDO::FETCH_ASSOC);

// 3. Merancang desain Struk menggunakan HTML & CSS Murni
// Kita simpan seluruh HTML di dalam variabel $html
$html = '
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pesanan - AnK Store</title>
    <style>
        body {
            font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
            color: #333;
            font-size: 14px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .header p {
            margin: 5px 0 0 0;
            color: #666;
        }
        .customer-info {
            margin-bottom: 20px;
        }
        .customer-info table {
            width: 100%;
        }
        .customer-info td {
            padding: 3px 0;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .items-table th {
            background-color: #f4f4f4;
            border-bottom: 1px solid #ddd;
            padding: 10px;
            text-align: left;
            text-transform: uppercase;
            font-size: 12px;
        }
        .items-table td {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .total-row th, .total-row td {
            border-top: 2px solid #000;
            font-size: 16px;
            font-weight: bold;
            padding-top: 15px;
        }
        .footer {
            text-align: center;
            margin-top: 40px;
            font-size: 12px;
            color: #888;
            border-top: 1px dashed #ccc;
            padding-top: 20px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>AnK Store.</h1>
        <p>Official Online Store</p>
    </div>

    <div class="customer-info">
        <table>
            <tr>
                <td width="150"><strong>No. Pesanan</strong></td>
                <td>: #ORD-' . str_pad($order["id"], 5, "0", STR_PAD_LEFT) . '</td>
                <td width="100"><strong>Tanggal</strong></td>
                <td>: ' . date("d M Y H:i", strtotime($order["order_date"])) . '</td>
            </tr>
            <tr>
                <td><strong>Nama Pelanggan</strong></td>
                <td>: ' . htmlspecialchars($order["customer_name"]) . '</td>
                <td><strong>Metode</strong></td>
                <td>: ' . $order["payment_method"] . '</td>
            </tr>
            <tr>
                <td><strong>No. HP</strong></td>
                <td colspan="3">: ' . htmlspecialchars($order["customer_phone"]) . '</td>
            </tr>
            <tr>
                <td valign="top"><strong>Alamat</strong></td>
                <td colspan="3">: ' . nl2br(htmlspecialchars($order["customer_address"])) . '</td>
            </tr>
        </table>
    </div>

    <table class="items-table">
        <thead>
            <tr>
                <th>Produk</th>
                <th class="text-center">Ukuran</th>
                <th class="text-center">Qty</th>
                <th class="text-right">Harga</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>';

        foreach ($items as $item) {
            $html .= '
            <tr>
                <td>' . htmlspecialchars($item["product_name"]) . '</td>
                <td class="text-center">' . $item["size"] . '</td>
                <td class="text-center">' . $item["quantity"] . '</td>
                <td class="text-right">Rp ' . number_format($item["price"], 0, ",", ".") . '</td>
                <td class="text-right">Rp ' . number_format($item["subtotal"], 0, ",", ".") . '</td>
            </tr>';
        }

$html .= '
            <tr class="total-row">
                <td colspan="4" class="text-right">TOTAL PEMBAYARAN:</td>
                <td class="text-right">Rp ' . number_format($order["total_amount"], 0, ",", ".") . '</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p>Terima kasih telah berbelanja di AnK Store.</p>
        <p>Harap simpan struk ini sebagai bukti pembelian yang sah.</p>
    </div>

</body>
</html>
';

// 4. Proses pembuatan PDF menggunakan Dompdf
$dompdf = new Dompdf();

// Masukkan desain HTML ke Dompdf
$dompdf->loadHtml($html);

// Atur ukuran kertas dan orientasi (A4, portrait)
$dompdf->setPaper('A4', 'portrait');

// Render HTML menjadi PDF
$dompdf->render();

// 5. Output file PDF ke Browser 
// Gunakan attachment => false agar PDF terbuka di tab baru, bukan langsung ter-download
// Ubah menjadi attachment => true jika ingin langsung terunduh.
$dompdf->stream("Struk_AnK_Store_ORD-" . $order['id'] . ".pdf", ["Attachment" => false]);

?>