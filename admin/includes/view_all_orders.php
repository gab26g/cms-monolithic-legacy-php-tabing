<?php


if (isset($_GET['view_order'])) {
    
    $the_order_id = $_GET['view_order'];

    $query = "SELECT orders.*, users.user_name, users.user_email 
              FROM orders 
              JOIN users ON orders.user_id = users.user_id 
              WHERE orders.order_id = $the_order_id";
    
    $result = mysqli_query($connection, $query);
    $order_data = mysqli_fetch_assoc($result);

    if ($order_data) {
        echo "<h2>Viewing Order #{$order_data['order_id']}</h2>";
        echo "<div class='well'>";
        echo "<p><strong>Purchased By:</strong> {$order_data['user_name']}</p>";
        echo "<p><strong>Customer Email:</strong> {$order_data['user_email']}</p>";
        echo "<p><strong>Order Date:</strong> {$order_data['order_date']}</p>";
        echo "</div>";
        
        echo "<h4>Product Breakdown</h4>";
        echo "<table class='table table-bordered table-hover'>
                <thead>
                    <tr class='active'>
                        <th>Product Name</th>
                        <th>Quantity</th>
                        <th>Unit Price</th>
                        <th>Total Cost</th>
                    </tr>
                </thead>
                <tbody>";
        

        $item_query = "SELECT order_items.*, products.name
                       FROM order_items 
                       JOIN products ON order_items.product_id = products.product_id 
                       WHERE order_items.order_id = $the_order_id";
        
        $item_result = mysqli_query($connection, $item_query);
        
        while ($item = mysqli_fetch_assoc($item_result)) {
            $subtotal = $item['quantity'] * $item['price'];
            echo "<tr>
                    <td>{$item['name']}</td>
                    <td>{$item['quantity']}</td>
                    <td>\${$item['price']}</td>
                    <td>\${$subtotal}</td>
                  </tr>";
        }
        
        echo "</tbody>
                <tfoot>
                    <tr class='info'>
                        <td colspan='3' align='right'><strong>Grand Total:</strong></td>
                        <td><strong>\${$order_data['total_amount']}</strong></td>
                    </tr>
                </tfoot>
              </table>";
              
        echo "<a href='orders.php' class='btn btn-default'>&larr; Return to Order List</a>";
    }

} else {
 
    ?>
    <table class="table table-bordered table-hover">
        <thead>
            <tr>
                <th>Name</th>
                <th>Total Price</th>
                <th>View Details</th>
            </tr>
        </thead>
        <tbody>
            <?php
         
            $query = "SELECT orders.order_id, orders.total_amount, users.user_name 
                      FROM orders 
                      JOIN users ON orders.user_id = users.user_id";
            $all_orders = mysqli_query($connection, $query);
            
            while ($row = mysqli_fetch_assoc($all_orders)) {
                $order_id = $row['order_id'];
                $customer_name = $row['user_name'];
                $total = $row['total_amount'];

                echo "<tr>
                        <td>{$customer_name}</td>
                        <td>\${$total}</td>
                        <td>
                            <a class='btn btn-primary' href='orders.php?view_order={$order_id}'>
                                <i class='fa fa-eye'></i> View Order
                            </a>
                        </td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>
    <?php
}
?>