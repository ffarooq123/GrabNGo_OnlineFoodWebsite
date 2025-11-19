<!DOCTYPE html>
<html lang="en">
<?php
include("connection/connect.php");
include_once 'product-action.php';
error_reporting(0);
session_start();

if (empty($_SESSION["user_id"])) {
    header('location:login.php');
    exit();
}

if (isset($_POST['submit'])) {

    $item_total = 0;

    // --- INSERT ALL CART ITEMS ---
    foreach ($_SESSION["cart_item"] as $item) {

        $item_total += ($item["price"] * $item["quantity"]);

        $SQL = "INSERT INTO users_orders(u_id, title, quantity, price) 
                VALUES('" . $_SESSION["user_id"] . "', 
                       '" . $item["title"] . "', 
                       '" . $item["quantity"] . "', 
                       '" . $item["price"] . "')";

        mysqli_query($db, $SQL);
    }

    // --- LAST ORDER ID LOOP KE BAAD ---
    $last_order_id = mysqli_insert_id($db);

    // --- USERNAME FETCH ---
    $userQuery = mysqli_query($db, "SELECT username FROM users WHERE u_id='" . $_SESSION["user_id"] . "'");
    $userData = mysqli_fetch_assoc($userQuery);
    $username = $userData['username'];

    // --- RECEIPT INSERT ---
    $receiptSQL = "INSERT INTO receipts (order_id, user_id, username, restaurant_name, total_price, payment_mode)
                   VALUES ('$last_order_id', '" . $_SESSION["user_id"] . "', '$username', 'Sample Restaurant', '$item_total', 'Cash on Delivery')";
    mysqli_query($db, $receiptSQL);

    // --- CLEAR CART ---
    unset($_SESSION["cart_item"]);

    // --- REDIRECT TO RECEIPT ---
    echo "<script>
            alert('Thank you. Your Order has been placed!');
            window.location.href = 'receipt.php?order_id=$last_order_id';
          </script>";
    exit();
}
?>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Checkout</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/font-awesome.min.css" rel="stylesheet">
    <link href="css/animsition.min.css" rel="stylesheet">
    <link href="css/animate.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <div class="site-wrapper">
        <header id="header" class="header-scroll top-header headrom">
            <nav class="navbar navbar-dark">
                <div class="container">
                    <a class="navbar-brand" href="index.php">
                        <img class="img-rounded" src="images/grabngo.png" alt="">
                    </a>
                    <div class="collapse navbar-toggleable-md float-lg-right" id="mainNavbarCollapse">
                        <ul class="nav navbar-nav">
                            <li class="nav-item"> <a class="nav-link active" href="index.php">Home</a> </li>
                            <li class="nav-item"> <a class="nav-link active" href="restaurants.php">Restaurants</a> </li>

                            <?php
                            if (empty($_SESSION["user_id"])) {
                                echo '<li class="nav-item"><a href="login.php" class="nav-link active">Login</a></li>';
                                echo '<li class="nav-item"><a href="registration.php" class="nav-link active">Register</a></li>';
                            } else {
                                echo '<li class="nav-item"><a href="your_orders.php" class="nav-link active">My Orders</a></li>';
                                echo '<li class="nav-item"><a href="logout.php" class="nav-link active">Logout</a></li>';
                            }
                            ?>
                        </ul>
                    </div>
                </div>
            </nav>
        </header>

        <div class="page-wrapper">
            <div class="top-links">
                <div class="container">
                    <ul class="row links">
                        <li class="col-xs-12 col-sm-4 link-item"><span>1</span><a href="restaurants.php">Choose Restaurant</a></li>
                        <li class="col-xs-12 col-sm-4 link-item"><span>2</span><a href="#">Pick Your Favorite Food</a></li>
                        <li class="col-xs-12 col-sm-4 link-item active"><span>3</span><a href="checkout.php">Order and Pay</a></li>
                    </ul>
                </div>
            </div>

            <div class="container m-t-30">
                <form action="" method="post">
                    <div class="widget clearfix">
                        <div class="widget-body">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="cart-totals margin-b-20">
                                        <div class="cart-totals-title">
                                            <h4>Cart Summary</h4>
                                        </div>

                                        <div class="cart-totals-fields">
                                            <table class="table">
                                                <tbody>
                                                    <tr>
                                                        <td>Cart Subtotal</td>
                                                        <td>
                                                            <?php
                                                            $item_total = 0;
                                                            foreach ($_SESSION["cart_item"] as $item) {
                                                                $item_total += ($item["price"] * $item["quantity"]);
                                                            }
                                                            echo "$" . $item_total;
                                                            ?>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td>Delivery Charges</td>
                                                        <td>Free</td>
                                                    </tr>

                                                    <tr>
                                                        <td class="text-color"><strong>Total</strong></td>
                                                        <td class="text-color"><strong>$<?php echo $item_total; ?></strong></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="payment-option">
                                        <ul class="list-unstyled">
                                            <li>
                                                <label class="custom-control custom-radio m-b-20">
                                                    <input name="mod" id="radioStacked1" checked value="COD" type="radio" class="custom-control-input">
                                                    <span class="custom-control-indicator"></span>
                                                    <span class="custom-control-description">Cash on Delivery</span>
                                                </label>
                                            </li>
                                            <li>
                                                <label class="custom-control custom-radio m-b-10">
                                                    <input name="mod" type="radio" value="paypal"  class="custom-control-input">
                                                    <span class="custom-control-indicator"></span>
                                                    <span class="custom-control-description">Paypal <img src="images/paypal.jpg" alt="" width="90"></span>
                                                </label>
                                            </li>
                                        </ul>

                                        <p class="text-xs-center">
                                            <input type="submit" onclick="return confirm('Do you want to confirm the order?');" name="submit" class="btn btn-success btn-block" value="Order Now">
                                        </p>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <footer class="footer">
                <div class="row bottom-footer">
                    <div class="container">
                        <div class="row">
                            <div class="col-xs-12 col-sm-3 payment-options color-gray">
                                <h5>Payment Options</h5>
                                <ul>
                                    <li><a href="#"><img src="images/paypal.png" alt="Paypal"></a></li>
                                    <li><a href="#"><img src="images/mastercard.png" alt="Mastercard"></a></li>
                                    <li><a href="#"><img src="images/maestro.png" alt="Maestro"></a></li>
                                    <li><a href="#"><img src="images/stripe.png" alt="Stripe"></a></li>
                                    <li><a href="#"><img src="images/bitcoin.png" alt="Bitcoin"></a></li>
                                </ul>
                            </div>

                            <div class="col-xs-12 col-sm-4 address color-gray">
                                <h5>Address</h5>
                                <p>1086 Stockert Hollow Road, Seattle</p>
                                <h5>Phone: 75696969855</h5>
                            </div>

                            <div class="col-xs-12 col-sm-5 additional-info color-gray">
                                <h5>Additional Information</h5>
                                <p>Join thousands of other restaurants who benefit from having partnered with us.</p>
                            </div>

                        </div>
                    </div>
                </div>
            </footer>

        </div>

    </div>

    <script src="js/jquery.min.js"></script>
    <script src="js/tether.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/animsition.min.js"></script>
    <script src="js/bootstrap-slider.min.js"></script>
    <script src="js/jquery.isotope.min.js"></script>
    <script src="js/headroom.js"></script>
    <script src="js/foodpicky.min.js"></script>

</body>
</html>
