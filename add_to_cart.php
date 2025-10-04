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

if (isset($_GET['add_cart'])) {
    $product_id = $_GET['add_cart'];
    $ip_address = getIPAddress();

    $check_product = "SELECT * FROM cart WHERE ip_address = '$ip_address' AND p_id = '$product_id'";
    $run_check = mysqli_query($link, $check_product);

    if (mysqli_num_rows($run_check) > 0) {
        echo "Done";
    } else {
        $insert_product = "INSERT INTO cart (p_id, ip_address) VALUES ('$product_id', '$ip_address')";
        $run_insert = mysqli_query($link, $insert_product);

        if ($run_insert) {
            echo "Product added to cart successfully.";
        } else {
            echo "Failed to add product to cart.";
        }
    }
}
?>