
<?php
// Check if form was submitted via POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['item'])) {
    header('Location: index.php');
    exit();
}

// Retrieve and sanitize form data
$item = htmlspecialchars($_POST['item'] ?? '');
$price = floatval($_POST['price'] ?? 0);
$quantity = intval($_POST['quantity'] ?? 0);


function computeSubtotal($price, $quantity) {
    return $price * $quantity;
}


function computeDiscount($subtotal) {
    if ($subtotal > 1000) {
        return $subtotal * 0.10; 
    }
    return 0;
}

function computeTax($subtotal, $discount) {
    $afterDiscount = $subtotal - $discount;
    return $afterDiscount * 0.12; 
}

function computeFinalAmount($subtotal, $discount, $tax) {
    return $subtotal - $discount + $tax;
}

function formatCurrency($amount) {
    return '₱' . number_format($amount, 2);
}

// --- BUILT-IN PHP FUNCTIONS ---

$itemUppercase = strtoupper($item);                 
$itemLength = strlen($item);                        
$roundedPrice = round($price, 2);                    


$subtotal = computeSubtotal($price, $quantity);
$discount = computeDiscount($subtotal);
$tax = computeTax($subtotal, $discount);
$finalAmount = computeFinalAmount($subtotal, $discount, $tax);


$formattedPrice = formatCurrency($price);
$formattedSubtotal = formatCurrency($subtotal);
$formattedDiscount = formatCurrency($discount);
$formattedTax = formatCurrency($tax);
$formattedFinal = formatCurrency($finalAmount);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Summary</title>
    <style>
        body {
           font-family: Arial, sans-serif;
           margin: 0;
           padding: 0;
           display: flex;
           justify-content: center;
           align-items: center;
           min-height: 100vh;
           background-image: url('green1.png');
           background-size: cover;
           background-position: center;
           background-repeat: no-repeat;
        }
        .container2 {
           background: rgba(156, 240, 149, 0.94);
           backdrop-filter: blur(0px); 
           padding: 30px;
           border-radius: 8px;
           border: 3px solid green;
           box-shadow: 0 8px 10px rgba(26, 73, 44, 0.1);
           width: 400px;
        }
        h2 {
            text-align: center;
            border-bottom: 2px solid #4CAF50;
            padding-bottom: 10px;
            font-family: 'Poppins', sans-serif;
           font-size: 30px;
           font-weight: 600;
           color: #1e4d2b;
           margin-bottom: 20px;

        }
        h3{
           color: #1e4d2b;  
        }
        .tranc-box {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .tranc-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px dashed #ddd;
        }
        .tranc-item:last-child {
            border-bottom: none;
        }
        .label {
            font-weight: bold;
            color: #4d7243;
        }
        .value {
            color: #333;
        }
        .total {
            background: #e8f5e9;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .total .tranc-item {
            border-bottom: none;
            font-size: 1.2em;
        }
        .total .label {
            color: #1e4d2b;
        }
        .total .value {
            color: ;rgb(25, 204, 34);
            font-weight: bold;
        }
        .back-btn {
            display: block;
            text-align: center;
            margin-top: 20px;
            padding: 10px;
            background:rgb(25, 204, 34);
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        .back-btn:hover {
            background:rgb(25, 204, 34);
        }
        .debug-note {
            margin-top: 20px;
            padding: 10px;
            background: rgb(25, 204, 34);
            border-radius: 4px;
            font-size: 13px;
            color: #e65100;
        }
    
    </style>
</head>
<body>
    <div class="container2">
         <h2>🧾 TRANSACTION SUMMARY</h2>
        
        <div class="tranc-box">
            <div class="tranc-item">
                <span class="label">Item Name:</span>
                <span class="value"><?php echo $item; ?></span>
            </div>
            
            <div class="tranc-item">
                <span class="label">Price:</span>
                <span class="value"><?php echo $formattedPrice; ?></span>
            </div>
           
            <div class="tranc-item">
                <span class="label">Quantity:</span>
                <span class="value"><?php echo $quantity; ?></span>
            </div>
        </div>
        
        <h3>Calculation Breakdown</h3>
        
        <div class="tranc-box">
            <div class="tranc-item">
                <span class="label">Subtotal:</span>
                <span class="value"><?php echo $formattedSubtotal; ?></span>
            </div>
            <div class="tranc-item">
                <span class="label">Discount (10% if over ₱1000):</span>
                <span class="value">- <?php echo $formattedDiscount; ?></span>
            </div>
            <div class="tranc-item">
                <span class="label">Tax (12% after discount):</span>
                <span class="value">+ <?php echo $formattedTax; ?></span>
            </div>
        </div>
        
        <div class="total">
            <div class="tranc-item">
                <span class="label">FINAL AMOUNT TO PAY:</span>
                <span class="value"><?php echo $formattedFinal; ?></span>
            </div>
        </div>
        
        <a href="index.php" class="back-btn">← New Transaction</a>
    </div>
</body>
</html>