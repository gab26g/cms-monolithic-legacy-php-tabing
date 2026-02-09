<?php
include "includes/db.php";
include "includes/header.php";
include "includes/navigation.php";
require_once __DIR__ . '/admin/includes/ecommerce/Order.php';
require_once __DIR__ . '/admin/includes/ecommerce/OrderItem.php';

// 1. Load PHPMailer 
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php';

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    die("The cart is empty");
}
if (!isset($_SESSION['user_id'])) {
    die("Missing customer ID");
}

$user_id = $_SESSION['user_id'];
$cart = $_SESSION['cart'];

// 2. FETCH CUSTOMER INFO
$query = "SELECT user_name, user_email FROM users WHERE user_id = {$user_id}";
$select_user = mysqli_query($connection, $query);
$user_data = mysqli_fetch_assoc($select_user);
$customer_name = $user_data['user_name'];
$customer_email = $user_data['user_email'];

// 3. DATABASE LOGIC 
$total_amount = 0;
foreach ($cart as $item) {
    $total_amount += ($item['price'] * $item['quantity']);
}

$order = new Order($connection);
$order->create($user_id, $total_amount);
$order_id = $order->getOrderId();

$order_items_html = ""; 

foreach ($cart as $item) {
    $orderItem = new OrderItem($connection);
    $orderItem->create(
        $order_id,
        $item['product_id'],
        $item['quantity'],
        $item['price']
    );

    $subtotal = $item['price'] * $item['quantity'];
    $order_items_html .= "
        <tr>
            <td style='padding: 8px; border: 1px solid #ddd;'>{$item['name']}</td>
            <td style='padding: 8px; border: 1px solid #ddd;'>{$item['quantity']}</td>
            <td style='padding: 8px; border: 1px solid #ddd;'>\${$item['price']}</td>
            <td style='padding: 8px; border: 1px solid #ddd;'>\${$subtotal}</td>
        </tr>";
}


$mail = new PHPMailer(true);

try {

    $mail->isSMTP();
    $mail->Host       = 'sandbox.smtp.mailtrap.io';
    $mail->SMTPAuth   = true;
    $mail->Port       = 2525;
    $mail->Username   = '5ba4544fc66f7b'; 
    $mail->Password   = '18fcd91a0ad27d';

    $mail->setFrom('no-reply@yourstore.com', 'PHP Store Confirmation');
    $mail->addAddress($customer_email, $customer_name);

    $mail->isHTML(true);
    $mail->Subject = "Order Confirmation #{$order_id}";
    
    $mail->Body = "
        <div style='font-family: Arial, sans-serif; color: #333;'>
            <h2>Thank you for your order, {$customer_name}!</h2>
            <p>Your order <strong>#{$order_id}</strong> has been received and we are processing it!</p>
            
            <h3>Order Summary</h3>
            <table style='width: 100%; border-collapse: collapse;'>
                <thead>
                    <tr style='background-color: #f2f2f2;'>
                        <th style='padding: 8px; border: 1px solid #ab3c3c; text-align: left;'>Product</th>
                        <th style='padding: 8px; border: 1px solid #ab3c3c; text-align: left;'>Quantity</th>
                        <th style='padding: 8px; border: 1px solid #ab3c3c; text-align: left;'>Price</th>
                        <th style='padding: 8px; border: 1px solid #ab3c3c; text-align: left;'>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    {$order_items_html}
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan='3' style='padding: 8px; text-align: right;'><strong>Total:</strong></td>
                        <td style='padding: 8px; border: 1px solid #ddd;'><strong>\${$total_amount}</strong></td>
                    </tr>
                </tfoot>
            </table>
            <br>
            <p><strong>Customer ID:</strong> {$user_id}</p>
        </div>
    ";

    $mail->send();
} catch (Exception $e) {
    error_log("Email could not be sent. Mailer Error: {$mail->ErrorInfo}");
}

unset($_SESSION['cart']);
?>

<div class="container text-center" style="margin-top: 50px;">
    <h1 class="display-4">Order Complete!</h1>
    <p class="lead">Check your email for the order confirmation.</p>
    <a href="index.php" class="btn btn-primary">Return to Shop</a>
</div>