<?php
include 'config.php';

if($_POST['action'] == 'checkout') {
    $meja = $_POST['meja'];
    $items = json_decode($_POST['items'], true);
    $total = 0;
    
    foreach($items as $item) {
        $total += $item['harga'] * $item['quantity'];
    }
    
    $conn->query("INSERT INTO orders (meja, total_harga) VALUES ($meja, $total)");
    $order_id = $conn->insert_id;
    
    foreach($items as $item) {
        $conn->query("INSERT INTO order_items (order_id, menu_id, quantity, harga) 
                     VALUES ($order_id, {$item['id']}, {$item['quantity']}, {$item['harga']})");
    }
    
    echo json_encode(['success' => true, 'order_id' => $order_id]);
}

if(isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    $conn->query("UPDATE orders SET status = '$status' WHERE id = $order_id");
}
?>                                                                                                                                                      