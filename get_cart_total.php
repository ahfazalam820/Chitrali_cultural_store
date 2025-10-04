<?php
require_once './connection.php';
session_start();

function getIPAddress() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        return $_SERVER['REMOTE_ADDR'];
    }
}

$total = 0;
$ip_address = getIPAddress();
$select_cart_items = "SELECT * FROM cart WHERE ip_address = '$ip_address'";
$run_cart_items = mysqli_query($link, $select_cart_items);

while ($cart_item = mysqli_fetch_array($run_cart_items)) {
    $product_id = $cart_item['p_id'];
    $select_product_price = "SELECT p_price FROM new_products WHERE p_id = '$product_id'";
    $run_product_price = mysqli_query($link, $select_product_price);
    while ($product = mysqli_fetch_array($run_product_price)) {
        $total += $product['p_price'];
    }
}

echo json_encode(['total' => $total]);
?>