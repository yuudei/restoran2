<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Order Restoran</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>🍽️ Restoran Lezat</h1>
            <div class="header-actions">
                <select id="tableSelect" class="table-selector">
                    <option value="">Pilih Meja</option>
                    <?php for($i=1; $i<=20; $i++) echo "<option value='$i'>Meja $i</option>"; ?>
                </select>
                <a href="admin_login.php" class="admin-btn">Admin</a>
            </div>
        </div>
    </header>

    <main class="container">
        <section class="menu-section">
            <div class="category-tabs">
                <button class="tab-btn active" data-category="all">Semua</button>
                <button class="tab-btn" data-category="makanan">Makanan</button>
                <button class="tab-btn" data-category="minuman">Minuman</button>
                <button class="tab-btn" data-category="dessert">Dessert</button>
            </div>

            <div class="menu-grid" id="menuGrid">
                <?php
                $result = $conn->query("SELECT * FROM menu ORDER BY kategori, nama");
                while($row = $result->fetch_assoc()):
                ?>
                <div class="menu-item" data-category="<?= $row['kategori'] ?>">
                    <img src="images/<?= $row['gambar'] ?>" 
                         alt="<?= $row['nama'] ?>" 
                         onerror="this.src='https://picsum.photos/seed/<?= $row['id'] ?>/300/200.jpg'">
                    <div class="menu-info">
                        <h3><?= $row['nama'] ?></h3>
                        <p class="price">Rp <?= number_format($row['harga'], 0) ?></p>
                        <button class="add-to-cart" 
                                data-id="<?= $row['id'] ?>"
                                data-nama="<?= $row['nama'] ?>"
                                data-harga="<?= $row['harga'] ?>">
                            + Tambah
                        </button>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </section>

        <section class="cart-section">
            <div class="cart-container">
                <h2>Keranjang</h2>
                <div id="cartItems" class="cart-items"></div>
                <div class="cart-summary">
                    <div class="total">
                        <strong>Total: Rp <span id="totalPrice">0</span></strong>
                    </div>
                    <button id="checkoutBtn" class="checkout-btn" disabled>Pesan Sekarang</button>
                </div>
            </div>
        </section>
    </main>

    <div id="notification" class="notification"></div>

    <script src="script.js"></script>
</body>
</html>