<?php 
include 'config.php';
if(!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kitchen Display - Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="admin-dashboard">
    <header>
        <div class="container">
            <h1>🍳 Kitchen Display System</h1>
            <div class="header-actions">
                <span class="admin-name">Admin</span>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </header>

    <main class="container">
        <div class="orders-container">
            <h2>Daftar Pesanan</h2>
            <div class="filter-tabs">
                <button class="filter-btn active" data-status="all">Semua</button>
                <button class="filter-btn" data-status="pending">Pending</button>
                <button class="filter-btn" data-status="proses">Proses</button>
                <button class="filter-btn" data-status="selesai">Selesai</button>
            </div>
            <div id="ordersList" class="orders-list">
                <?php
                $result = $conn->query("
                    SELECT o.*, oi.menu_id, oi.quantity, oi.harga, m.nama, m.gambar 
                    FROM orders o 
                    JOIN order_items oi ON o.id = oi.order_id 
                    JOIN menu m ON oi.menu_id = m.id 
                    ORDER BY o.created_at DESC
                ");
                
                $orders = [];
                while($row = $result->fetch_assoc()) {
                    $orders[$row['id']]['order'] = [
                        'id' => $row['id'],
                        'meja' => $row['meja'],
                        'total' => $row['total_harga'],
                        'status' => $row['status'],
                        'created_at' => $row['created_at']
                    ];
                    $orders[$row['id']]['items'][] = [
                        'nama' => $row['nama'],
                        'quantity' => $row['quantity'],
                        'harga' => $row['harga']
                    ];
                }

                foreach($orders as $orderId => $orderData):
                    $order = $orderData['order'];
                    $items = $orderData['items'];
                ?>
                <div class="order-card" data-status="<?= $order['status'] ?>">
                    <div class="order-header">
                        <div>
                            <h3>Pesanan #<?= $orderId ?></h3>
                            <p>Meja: <?= $order['meja'] ?> | <?= date('H:i', strtotime($order['created_at'])) ?></p>
                        </div>
                        <div class="order-status">
                            <span class="status-badge status-<?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span>
                        </div>
                    </div>
                    <div class="order-items">
                        <?php foreach($items as $item): ?>
                        <div class="order-item">
                            <span><?= $item['nama'] ?></span>
                            <span><?= $item['quantity'] ?>x</span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="order-actions">
                        <?php if($order['status'] == 'pending'): ?>
                            <button class="action-btn process-btn" data-id="<?= $orderId ?>">Proses</button>
                        <?php elseif($order['status'] == 'proses'): ?>
                            <button class="action-btn complete-btn" data-id="<?= $orderId ?>">Selesai</button>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </main>

    <script>
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                
                const status = this.dataset.status;
                document.querySelectorAll('.order-card').forEach(card => {
                    if(status === 'all' || card.dataset.status === status) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });

        document.querySelectorAll('.process-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                updateOrderStatus(this.dataset.id, 'proses');
            });
        });

        document.querySelectorAll('.complete-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                updateOrderStatus(this.dataset.id, 'selesai');
            });
        });

        function updateOrderStatus(orderId, status) {
            fetch('order_handler.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `update_status=1&order_id=${orderId}&status=${status}`
            }).then(() => location.reload());
        }
    </script>
</body>
</html>