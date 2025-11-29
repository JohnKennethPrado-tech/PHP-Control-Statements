<?php
    if (isset($_POST["buy"])) {

        $candy1 = "Chocolate";
        $price1 = 25;

        $candy2 = "Gummy Bears";
        $price2 = 20;

        $candy3 = "Lollipop";
        $price3 = 10;

        $choice = $_POST["candy"];
        $qty = $_POST["qty"];

        $total = 0;
        $selected = "";

        if ($choice == 1) {
            $selected = $candy1;
            $total = $price1 * $qty;

        } elseif ($choice == 2) {
            $selected = $candy2;
            $total = $price2 * $qty;

        } elseif ($choice == 3) {
            $selected = $candy3;
            $total = $price3 * $qty;

        } else {
            echo "<p>Invalid selection.</p>";
            return;
        }

        echo "<h3>You ordered: $selected</h3>";
        echo "<p>Total Amount: ₱$total</p>";
    }
?>

<!DOCTYPE html>
    <html>
        <head>
            <title>The Candy Shop</title>
            <link rel="stylesheet" href="css/styles.css">
        </head>
        
        <body>
            <h1>The Candy Shop</h1>
            <form method="POST">
                <p><input type="radio" name="candy" value="1"> Chocolate - ₱25</p>
                <p><input type="radio" name="candy" value="2"> Gummy Bears - ₱20</p>
                <p><input type="radio" name="candy" value="3"> Lollipop - ₱10</p>
                <p>Quantity: <input type="number" name="qty" required></p>
                <button type="submit" name="buy">Buy</button>
            </form>
        </body>
    </html>