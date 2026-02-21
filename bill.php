<?php
include('header.php');

// header.php already calls session_start() and sets $con (DB connection to 'icecream')

$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : (isset($_POST['order_id']) ? intval($_POST['order_id']) : 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_order'])) {
    $order_id = intval($_POST['order_id']);
    $city = isset($_POST['city']) ? trim($_POST['city']) : '';
    $pincode = isset($_POST['pincode']) ? trim($_POST['pincode']) : '';

    if ($order_id && $city !== '' && $pincode !== '') {
        // create order_info table if not exists
        $create = "CREATE TABLE IF NOT EXISTS order_info (
            id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
            order_id INT NOT NULL,
            city VARCHAR(255),
            pincode VARCHAR(50),
            created_at DATETIME
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        mysqli_query($con, $create);

        // insert city and pincode
        $ins = mysqli_prepare($con, "INSERT INTO order_info (order_id, city, pincode, created_at) VALUES (?,?,?,NOW())");
        if ($ins) {
            mysqli_stmt_bind_param($ins, "iss", $order_id, $city, $pincode);
            mysqli_stmt_execute($ins);
            mysqli_stmt_close($ins);

            // update orders status to confirmed if orders table exists
            mysqli_query($con, "UPDATE orders SET status='confirmed' WHERE id=" . intval($order_id));

            // clear cart
            unset($_SESSION['cart']);

            echo "<script>alert('Order information saved. Thank you.'); window.location.href='index.php';</script>";
            exit;
        } else {
            echo "<script>alert('Could not save order information.'); window.location.href='index.php';</script>";
            exit;
        }
    } else {
        echo "<script>alert('Please enter both city and pincode.');</script>";
    }
}

// Try to prefill user data if logged in
$user_name = '';
$user_email = '';
$user_contact = '';
$user_address = '';
if (isset($_SESSION['email'])) {
    $email = mysqli_real_escape_string($con, $_SESSION['email']);
    $q = mysqli_query($con, "SELECT name, email, contact, address FROM registration WHERE email='" . $email . "' LIMIT 1");
    if ($q && mysqli_num_rows($q) > 0) {
        $r = mysqli_fetch_assoc($q);
        $user_name = $r['name'];
        $user_email = $r['email'];
        $user_contact = $r['contact'];
        $user_address = $r['address'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Order Info</title>
</head>
<body>

<div class="container" style="margin-top:40px; margin-bottom:80px;">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header text-center" style="background:#000;color:#fff;">
                    <h4>Order information</h4>
                </div>
                <div class="card-body">
                    <form method="post">
                        <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order_id); ?>">
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label>Name</label>
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($user_name); ?>" readonly>
                            </div>
                            <div class="col-md-4">
                                <label>Email</label>
                                <input type="email" class="form-control" value="<?php echo htmlspecialchars($user_email); ?>" readonly>
                            </div>
                            <div class="col-md-4">
                                <label>Telephone / Local phone</label>
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($user_contact); ?>" readonly>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label>City</label>
                                <input type="text" name="city" class="form-control" placeholder="Enter City" required>
                            </div>
                            <div class="col-md-4">
                                <label>Address</label>
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($user_address); ?>" readonly>
                            </div>
                            <div class="col-md-4">
                                <label>Pincode</label>
                                <input type="text" name="pincode" class="form-control" placeholder="Enter Pincode" required>
                            </div>
                        </div>

                        <div class="text-center">
                            <button type="submit" name="submit_order" class="btn btn-primary">Submit order information</button>
                        </div>
                    </form>
                    <br>
                    <div class="text-center">
                        <a href="index.php" class="btn btn-dark">Next</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
