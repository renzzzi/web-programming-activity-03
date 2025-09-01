<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Product</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }
        .product-details {
            border: 1px solid #ccc;
            padding: 20px;
            width: 300px;
            border-radius: 8px;
        }
        .product-details label {
            font-weight: bold;
        }
    </style>
</head>
<body>

    <h2>Submitted Product Details</h2>

    <div class="product-details">
        <p>
            <label>Product Name:</label>
            <?php echo htmlspecialchars($_POST["product_name"]); ?>
        </p>
        <p>
            <label>Category:</label>
            <?php echo htmlspecialchars($_POST["category"]); ?>
        </p>
        <p>
            <label>Price:</label>
            &#8369;<?php echo number_format(htmlspecialchars($_POST["price"]), 2); ?>
        </p>
        <p>
            <label>Stock Quantity:</label>
            <?php echo htmlspecialchars($_POST["stock_quantity"]); ?>
        </p>
        <p>
            <label>Expiration Date:</label>
            <?php echo date("M-d-Y", strtotime(htmlspecialchars($_POST["expiration_date"]))); ?>
        </p>
        <p>
            <label>Status:</label>
            <?php echo htmlspecialchars($_POST["status"]); ?>
        </p>
    </div>

</body>
</html>