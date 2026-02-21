<?php
session_start();
$con = mysqli_connect("localhost","root","","icecream");
if (!$con) {
  die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  if (isset($_POST['purchase'])) {
    // Ensure an orders table exists to group items
    $createOrders = "CREATE TABLE IF NOT EXISTS orders (
      id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
      created_at DATETIME,
      status VARCHAR(50)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    mysqli_query($con, $createOrders);

    // Create a new order record and get its id
    $ins = "INSERT INTO orders (created_at, status) VALUES (NOW(), 'pending')";
    if (!mysqli_query($con, $ins)) {
      echo "<script>alert('Could not create order'); window.location.href='index.php';</script>";
      exit;
    }
    $order_id = mysqli_insert_id($con);

    // Insert each cart item into user_order with the new order id
    $query1 = "INSERT INTO user_order (order_id, Item_name, Price, Quantity) VALUES (?,?,?,?)";
    $stmt = mysqli_prepare($con, $query1);
    if ($stmt) {
      mysqli_stmt_bind_param($stmt, "isii", $order_id, $Item_name, $Price, $Quantity);
      if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $values) {
          $Item_name = $values['Item_name'];
          $Price = $values['Price'];
          $Quantity = $values['Quantity'];
          mysqli_stmt_execute($stmt);
        }
      }

      // Redirect to bill page to collect city & pincode (do not destroy cart yet)
      header('Location: bill.php?order_id=' . $order_id);
      exit;
    } else {
      echo "<script>alert('SQL Prepare Error'); window.location.href='index.php';</script>";
      exit;
    }
  }
}

?>