<?php
// Ambil data dari API
$api_url = "https://ecommerce.routemisr.com/api/v1/products";
$response = file_get_contents($api_url);

// Decode JSON ke array PHP
$data = json_decode($response, true);

// Ambil list produk
$products = $data['data'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dopy Coffee - Produk</title>
    <style>
        body {
            font-family: Arial;
            background: #f5f5f5;
        }
        .container {
            width: 90%;
            margin: auto;
        }
        .card {
            width: 23%;
            background: white;
            padding: 15px;
            margin: 1%;
            float: left;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            border-radius: 10px;
            height: 450px;
            overflow: hidden;
        }
        .card img {
            width: 100%;
            height: 200px;
            object-fit: contain;
        }
        .title {
            font-size: 16px;
            font-weight: bold;
            margin: 10px 0 5px;
        }
        .category, .brand {
            font-size: 12px;
            color: #666;
            margin: 2px 0;
        }
        .price {
            color: green;
            font-weight: bold;
            font-size: 18px;
        }
        .stock {
            color: orange;
            font-size: 12px;
        }
        .sold {
            color: blue;
            font-size: 12px;
        }
        .desc {
            font-size: 12px;
            color: #555;
            line-height: 1.3;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Produk Dopy Coffee (API)</h2>

    <?php foreach($products as $product): ?>
        <div class="card">
<img src="<?= $product['imageCover'] ?>" alt="<?= htmlspecialchars($product['title']) ?>">
            <div class="title"><?= htmlspecialchars($product['title']) ?></div>
            <div class="category"><?= htmlspecialchars($product['category']['name'] ?? 'N/A') ?></div>
            <div class="brand"><?= htmlspecialchars($product['brand']['name'] ?? 'N/A') ?></div>
            <div class="price">Rp <?= number_format($product['price']) ?></div>
            <div class="stock">Stock: <?= $product['stock'] ?? 0 ?></div>
            <div class="sold">Terjual: <?= $product['sold'] ?? 0 ?></div>
            <div class="desc"><?= htmlspecialchars(substr($product['description'] ?? '', 0, 100)) ?>...</div>
        </div>
    <?php endforeach; ?>

    <div style="clear: both;"></div>
</div>

</body>
</html>