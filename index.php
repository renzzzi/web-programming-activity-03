<?php
$product_name = $category = $price = $stock_quantity = $expiration_date = $status = "";
$product_name_error = $category_error = $price_error = $stock_quantity_error = $expiration_date_error = $status_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $product_name = trim(htmlspecialchars($_POST["product_name"]));
    if (empty($product_name)) {
        $product_name_error = "Product name is required";
    }

    if (empty($_POST["category"])) {
        $category_error = "Category is required";
    } else {
        $category = htmlspecialchars($_POST["category"]);
    }

    $price = trim(htmlspecialchars($_POST["price"]));
    if (empty($price)) {
        $price_error = "Price is required";
    } elseif (!is_numeric($price)) {
        $price_error = "Price must be a number";
    } elseif ($price <= 0) {
        $price_error = "Price can’t be zero";
    }

    $stock_quantity = trim(htmlspecialchars($_POST["stock_quantity"]));
    if ($stock_quantity === "") {
        $stock_quantity_error = "Stock is required";
    } elseif (!is_numeric($stock_quantity)) {
        $stock_quantity_error = "Stock must be a number";
    } elseif ($stock_quantity < 0) {
        $stock_quantity_error = "Stock can’t be negative";
    }

    $expiration_date = htmlspecialchars($_POST["expiration_date"]);
    if (empty($expiration_date)) {
        $expiration_date_error = "Expiration date is required";
    } elseif (strtotime($expiration_date) < strtotime(date("Y-m-d"))) {
        $expiration_date_error = "Expiration date can’t be in the past";
    }

    if (empty($_POST["status"])) {
        $status_error = "Status is required";
    } else {
        $status = htmlspecialchars($_POST["status"]);
    }

    if (empty($product_name_error) && empty($category_error) && empty($price_error) && empty($stock_quantity_error) && empty($expiration_date_error) && empty($status_error)) {
        header("Location: redirect.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px 0;
        }
        .form-container {
            background: #fff;
            padding: 20px 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
            color: #555;
        }
        input[type="text"],
        input[type="number"],
        input[type="date"],
        select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .radio-group {
            margin-top: 5px;
        }
        input[type="radio"] {
            margin-right: 5px;
        }
        input[type="submit"] {
            width: 100%;
            background-color: #4CAF50;
            color: white;
            padding: 10px;
            margin-top: 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
        .error {
            color: red;
            margin: 0;
            padding: 0;
            font-size: 0.9em;
            height: 1em;
        }
    </style>
</head>
<body>
<div class="form-container">
    <h2>Product Form</h2>
    <!--
        The GET method appends form data to the URL, making it visible in the address bar. This is less secure and suitable for non-sensitive data like search queries.
        The POST method sends form data in the HTTP request body, which is not visible in the URL. This is more secure and appropriate for sensitive information.
    -->
    <form action="" method="post">
        <label>Product Name:</label>
        <input type="text" name="product_name" value="<?php echo $product_name; ?>">
        <p class="error"><?php echo $product_name_error; ?></p>

        <label>Category:</label>
        <select name="category">
            <option value="">-- Select Category --</option>
            <option value="Category A" <?php if ($category == "Category A") echo "selected"; ?>>Category A</option>
            <option value="Category B" <?php if ($category == "Category B") echo "selected"; ?>>Category B</option>
            <option value="Category C" <?php if ($category == "Category C") echo "selected"; ?>>Category C</option>
            <option value="Category D" <?php if ($category == "Category D") echo "selected"; ?>>Category D</option>
        </select>
        <p class="error"><?php echo $category_error; ?></p>

        <label>Price (&#8369;):</label>
        <input type="number" name="price" step="0.01" value="<?php echo $price; ?>">
        <p class="error"><?php echo $price_error; ?></p>

        <label>Stock Quantity:</label>
        <input type="number" name="stock_quantity" value="<?php echo $stock_quantity; ?>">
        <p class="error"><?php echo $stock_quantity_error; ?></p>

        <label>Expiration Date:</label>
        <input type="date" name="expiration_date" value="<?php echo $expiration_date; ?>">
        <p class="error"><?php echo $expiration_date_error; ?></p>

        <label>Status:</label>
        <div class="radio-group">
            <input type="radio" name="status" value="active" <?php if ($status == "active") echo "checked"; ?>> Active
            <input type="radio" name="status" value="inactive" <?php if ($status == "inactive") echo "checked"; ?>> Inactive
        </div>
        <p class="error"><?php echo $status_error; ?></p>

        <input type="submit" value="Save Product">
    </form>
</div>
</body>
</html>