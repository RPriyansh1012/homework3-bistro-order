<?php

session_start();


// Returns a saved session value or "(not selected)"
function sessionValue(string $key): string
{
    return $_SESSION[$key] ?? "(not selected)";
}


// Save the submitted order
function order(): string
{
    $dessert = trim($_POST["dessert"] ?? "none");
    $drink = trim($_POST["drink"] ?? "none");
    $drinkSize = trim($_POST["drinkSize"] ?? "");

    $_SESSION["dessert"] =
        ($dessert !== "" && $dessert !== "none")
        ? $dessert
        : "(not selected)";

    $_SESSION["drink"] =
        ($drink !== "" && $drink !== "none")
        ? $drink
        : "(not selected)";

    $_SESSION["drinkSize"] =
        ($drinkSize !== "")
        ? $drinkSize
        : "(not selected)";

    return
        "Dessert: " . htmlspecialchars($_SESSION["dessert"]) . "<br>" .
        "Drink: " . htmlspecialchars($_SESSION["drink"]) . "<br>" .
        "Drink Size: " . htmlspecialchars($_SESSION["drinkSize"]);
}


// Count how many selections have been made
function completedChoiceCount(): int
{
    $count = 0;

    foreach (["dessert", "drink", "drinkSize"] as $item)
    {
        if (sessionValue($item) !== "(not selected)")
        {
            $count++;
        }
    }

    return $count;
}


// Display a progress message
function completionMessage(): string
{
    $count = completedChoiceCount();

    if ($count === 3)
    {
        return "Your order is complete and ready to submit.";
    }

    if ($count === 0)
    {
        return "Start by choosing a dessert, drink, and drink size.";
    }

    return "You have completed {$count} of 3 choices.";
}


// Suggest a dessert and drink pairing
function pairingSuggestion(): string
{
    $dessert = sessionValue("dessert");
    $drink = sessionValue("drink");

    if (
        $dessert === "(not selected)"
        ||
        $drink === "(not selected)"
    )
    {
        return "Select both a dessert and a drink to receive a pairing suggestion.";
    }

    if (
        $dessert === "Cheesecake"
        &&
        $drink === "Coffee"
    )
    {
        return "Cheesecake and Coffee are a classic café combination.";
    }

    if (
        $dessert === "Chocolate Cake"
        &&
        $drink === "Milk"
    )
    {
        return "Chocolate Cake and Milk make a rich dessert pairing.";
    }

    if (
        $dessert === "Carrot Cake"
        &&
        $drink === "Tea"
    )
    {
        return "Carrot Cake and Tea provide a light and balanced pairing.";
    }

    if (
        $dessert === "Tiramisu"
        &&
        $drink === "Coffee"
    )
    {
        return "Tiramisu and Coffee complement each other perfectly.";
    }

    return "Try enjoying {$dessert} with {$drink}.";
}


// Return the dessert price
function dessertPrice(): float
{
    $prices =
    [
        "Cheesecake" => 4.25,
        "Chocolate Cake" => 4.50,
        "Carrot Cake" => 4.00,
        "Tiramisu" => 4.75
    ];

    return $prices[sessionValue("dessert")] ?? 0.00;
}


// Return the drink price
function drinkPrice(): float
{
    $drinkPrices =
    [
        "Coffee" => 2.25,
        "Hot Chocolate" => 2.75,
        "Root Beer" => 2.50,
        "Tea" => 2.00,
        "Milk" => 1.75
    ];

    $sizePrices =
    [
        "Small" => 0.00,
        "Medium" => 0.60,
        "Large" => 1.15
    ];

    $drink = sessionValue("drink");
    $size = sessionValue("drinkSize");

    if (!isset($drinkPrices[$drink]))
    {
        return 0.00;
    }

    return
        $drinkPrices[$drink]
        +
        ($sizePrices[$size] ?? 0.00);
}


// Return the total price
function estimatedTotal(): float
{
    return dessertPrice() + drinkPrice();
}


// Format the total as currency
function formattedTotal(): string
{
    return "$" . number_format(estimatedTotal(), 2);
}


// Display a pricing note
function pricingNote(): string
{
    if (
        sessionValue("drink") !== "(not selected)"
        &&
        sessionValue("drinkSize") === "(not selected)"
    )
    {
        return "Choose a drink size to calculate the final drink price.";
    }

    if (completedChoiceCount() === 0)
    {
        return "Your estimated total will appear once you begin selecting items.";
    }

    return "The estimate is based on your current selections.";
}


// Classify the order
function orderProfile(): string
{
    $total = estimatedTotal();

    if ($total >= 6.50)
    {
        return "Full Café Combo";
    }

    if ($total >= 4.00)
    {
        return "Balanced Dessert Break";
    }

    if ($total > 0)
    {
        return "Light Snack";
    }

    return "No selections yet";
}


// Restore the selected dessert
function dessertSelected(string $dessert): string
{
    if (sessionValue("dessert") === $dessert)
    {
        return "selected";
    }

    return "";
}


// Restore the selected drink
function drinkSelected(string $drink): string
{
    if (sessionValue("drink") === $drink)
    {
        return "selected";
    }

    return "";
}


// Restore the selected drink size
function drinkSizeSelected(string $drinkSize): string
{
    if (sessionValue("drinkSize") === $drinkSize)
    {
        return "checked";
    }

    return "";
}

?>