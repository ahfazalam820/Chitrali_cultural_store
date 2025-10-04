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

function getCartItems($link, $ip_address) {
    $query = "SELECT * FROM cart WHERE ip_address = '$ip_address'";
    $result = mysqli_query($link, $query);
    if (!$result) {
        error_log("Failed to get cart items: " . mysqli_error($link));
    }
    return $result;
}

function getProductDetails($link, $product_id) {
    $query = "SELECT * FROM new_products WHERE p_id = '$product_id'";
    $result = mysqli_query($link, $query);
    if (!$result) {
        error_log("Failed to get product details: " . mysqli_error($link));
    }
    return mysqli_fetch_assoc($result);
}

function generateMiniCartHTML($cart_items, $link) {
    $mini_cart_html = '';
    $total = 0;

    while ($item = mysqli_fetch_assoc($cart_items)) {
        $product_id = $item['p_id'];
        $product_details = getProductDetails($link, $product_id);
        $price = $product_details['p_price'];
        $total += $price;

        $mini_cart_html .= '<li class="product-info">
            <div class="p-left">
                <a href="#" class="remove_link"></a>
                <a href="MoreOnProduct.php?product_id=' . $product_details['p_id'] . '">
                    <img class="img-responsive" src="Admin/Product_images/' . $product_details['p_image_01'] . '" alt="Product">
                </a>
            </div>
            <div class="p-right">
                <p class="p-name">
                    <span style="display: inline-block;float: left">' . $product_details['p_title'] . '</span>
                    <a href="#" class="delete-link" data-id="' . $product_details['p_id'] . '" style="display: inline-block;float: right;color: red;font-weight: bold">x</a>
                </p><br>
                <p class="product-price">Rs: ' . $product_details['p_price'] . '</p>
                <p>Qty: 1</p>
            </div>
        </li>';
    }

    return ['html' => $mini_cart_html, 'total' => $total, 'count' => mysqli_num_rows($cart_items)];
}

$action = $_POST['action'];
$ip_address = getIPAddress();
$response = [];

if ($action === 'add') {
    $product_id = $_POST['product_id'];
    $add_to_cart = "INSERT INTO cart (p_id, ip_address) VALUES ('$product_id', '$ip_address')";
    if (mysqli_query($link, $add_to_cart)) {
        $response['message'] = 'Product added to cart';
    } else {
        $response['message'] = 'Done' ;
    }
} elseif ($action === 'remove') {
    $product_id = $_POST['product_id'];
    $remove_from_cart = "DELETE FROM cart WHERE p_id = '$product_id' AND ip_address = '$ip_address'";
    if (mysqli_query($link, $remove_from_cart)) {
        $response['message'] = 'Product removed from cart';
    } else {
        $response['message'] = 'Failed to remove product: ' . mysqli_error($link);
    }
}

$cart_items = getCartItems($link, $ip_address);
$cart_data = generateMiniCartHTML($cart_items, $link);
$response = array_merge($response, $cart_data);

echo json_encode($response);
?>