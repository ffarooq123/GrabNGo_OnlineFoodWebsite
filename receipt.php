<?php
include("connection/connect.php");
session_start();

if (!isset($_GET['order_id'])) {
    echo "Invalid Receipt!";
    exit();
}

// ======== GET ORDER DETAILS ========
$order_id = $_GET['order_id'];

$order_sql = "SELECT * FROM users_orders WHERE o_id = '$order_id'";
$order_query = mysqli_query($db, $order_sql);
$order = mysqli_fetch_assoc($order_query);

if (!$order) {
    echo "Order Not Found!";
    exit();
}

// Fetch User
$user_sql = "SELECT * FROM users WHERE u_id = '".$order['u_id']."'";
$user_query = mysqli_query($db, $user_sql);
$user = mysqli_fetch_assoc($user_query);

// Values
$customer_name = $user['f_name']." ".$user['l_name'];
$item = $order['title'];
$qty = $order['quantity'];
$price = $order['price'];
$total = $qty * $price;

// ======== SAVE RECEIPT IN DB (TABLE recipt) ========
$check = mysqli_query($db, "SELECT * FROM recipt WHERE order_id='$order_id'");
if(mysqli_num_rows($check) == 0){
    mysqli_query($db, 
        "INSERT INTO recipt(order_id, customer_name, item, qty, price, total)
         VALUES('$order_id', '$customer_name', '$item', '$qty', '$price', '$total')");
}

// ======== IF PDF REQUESTED THEN GENERATE PDF ========
if (isset($_GET['pdf']) && $_GET['pdf'] == 1) {

    require("fpdf186/fpdf.php");

    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial','B',16);
    $pdf->Cell(0,10,'ORDER RECEIPT',0,1,'C');

    $pdf->SetFont('Arial','',12);
    $pdf->Ln(5);

    $pdf->Cell(0,10,"Order ID: $order_id",0,1);
    $pdf->Cell(0,10,"Customer Name: $customer_name",0,1);

    $pdf->Ln(5);
    $pdf->Cell(0,10,"Item: $item",0,1);
    $pdf->Cell(0,10,"Quantity: $qty",0,1);
    $pdf->Cell(0,10,"Price: $$price",0,1);
    $pdf->Cell(0,10,"Total: $$total",0,1);

    $pdf->Output();
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Order Receipt</title>
<link rel="stylesheet" href="css/bootstrap.min.css">
</head>

<body class="container mt-4">

<h2 class="text-center">ORDER RECEIPT</h2>
<hr>

<div class="card p-3">
    <h4>Order ID: <?php echo $order_id; ?></h4>
    <p><strong>Customer Name:</strong> <?php echo $customer_name; ?></p>

    <h5 class="mt-3">Order Details</h5>
    <table class="table table-bordered">
        <tr><th>Item</th><td><?php echo $item; ?></td></tr>
        <tr><th>Quantity</th><td><?php echo $qty; ?></td></tr>
        <tr><th>Price</th><td>$<?php echo $price; ?></td></tr>
        <tr><th>Total</th><td><strong>$<?php echo $total; ?></strong></td></tr>
    </table>

    <!-- PDF Download Button -->
    <a href="receipt.php?order_id=<?php echo $order_id; ?>&pdf=1" class="btn btn-danger">
        Download PDF
    </a>

</div>

</body>
</html>
