<?php

require_once "order_functions.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Bistro Order</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <header class="header">
        <h1>☕ Bistro Order System</h1>
        <p>Build your dessert and drink order</p>
    </header>

    <form method="post" action="process_order.php" class="order-form">

        <!-- Dessert -->
        <label>Dessert</label>
        <select name="dessert">
            <option value="none">-- Select Dessert --</option>
            <option value="Cheesecake" <?= dessertSelected("Cheesecake"); ?>>Cheesecake</option>
            <option value="Chocolate Cake" <?= dessertSelected("Chocolate Cake"); ?>>Chocolate Cake</option>
            <option value="Carrot Cake" <?= dessertSelected("Carrot Cake"); ?>>Carrot Cake</option>
            <option value="Tiramisu" <?= dessertSelected("Tiramisu"); ?>>Tiramisu</option>
        </select>

        <!-- Drink -->
        <label>Drink</label>
        <select name="drink">
            <option value="none">-- Select Drink --</option>
            <option value="Coffee" <?= drinkSelected("Coffee"); ?>>Coffee</option>
            <option value="Hot Chocolate" <?= drinkSelected("Hot Chocolate"); ?>>Hot Chocolate</option>
            <option value="Root Beer" <?= drinkSelected("Root Beer"); ?>>Root Beer</option>
            <option value="Tea" <?= drinkSelected("Tea"); ?>>Tea</option>
            <option value="Milk" <?= drinkSelected("Milk"); ?>>Milk</option>
        </select>

        <!-- Drink Size -->
        <div class="radio-group">
            <label>Drink Size</label>

            <label>
                <input type="radio" name="drinkSize" value="Small" <?= drinkSizeSelected("Small"); ?>>
                Small
            </label>

            <label>
                <input type="radio" name="drinkSize" value="Medium" <?= drinkSizeSelected("Medium"); ?>>
                Medium
            </label>

            <label>
                <input type="radio" name="drinkSize" value="Large" <?= drinkSizeSelected("Large"); ?>>
                Large
            </label>
        </div>

        <button type="submit">Place Order</button>

        <a class="reset-link" href="forget_order.php">Forget Order</a>

    </form>

    <!-- Live Info Panel -->
    <div class="info-grid">

        <div class="card">
            <h2>Progress</h2>
            <p><?= completionMessage(); ?></p>
        </div>

        <div class="card">
            <h2>Suggestion</h2>
            <p><?= pairingSuggestion(); ?></p>
        </div>

        <div class="card">
            <h2>Estimated Total</h2>
            <p class="price"><?= formattedTotal(); ?></p>
        </div>

        <div class="card">
            <h2>Order Type</h2>
            <p><?= orderProfile(); ?></p>
        </div>

    </div>

</div>

</body>
</html>