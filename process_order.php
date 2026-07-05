<?php

require_once "order_functions.php";

$orderSummary = order();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Order Receipt</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <header class="header">
        <h1>🧾 Order Receipt</h1>
        <p>Your bistro order summary</p>
    </header>

    <div class="receipt-card">
        <?= $orderSummary; ?>
    </div>

    <div class="info-grid">

        <div class="card">
            <h2>Progress</h2>
            <p><?= completionMessage(); ?></p>
        </div>

        <div class="card">
            <h2>Pairing Suggestion</h2>
            <p><?= pairingSuggestion(); ?></p>
        </div>

        <div class="card">
            <h2>Estimated Total</h2>
            <p class="price"><?= formattedTotal(); ?></p>
        </div>

        <div class="card">
            <h2>Order Profile</h2>
            <p><?= orderProfile(); ?></p>
        </div>

        <div class="card full">
            <h2>Pricing Note</h2>
            <p><?= pricingNote(); ?></p>
        </div>

    </div>

    <div class="actions">

        <a class="button" href="index.php">Order Again</a>

        <a class="button danger" href="forget_order.php">Forget Order</a>

    </div>

</div>

</body>
</html>