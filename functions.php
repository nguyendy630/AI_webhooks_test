<?php
/**
 * I Dylan Nguyen, 000949131,
 * certify that this material is my original work. No other person's work has been used without suitable acknowledgment and I have not made my work available to anyone else. 
 * @author Dylan Nguyen 000949131
 * @version 20251017.00
 * @package COMP 10260 Assignment 1
 */

/**
 * Summary of validInput
 * Checks for valid input between 0 and 2.
 * @param mixed $input
 * @return bool
 */
function validStoreRequest($input)
{
    $input = filter_input(INPUT_GET, "shop", FILTER_VALIDATE_INT);

    if (!is_int($input)) {
        return false;
    } else if ($input < 0 || $input > 2) {
        return false;
    } else {
        return true;
    }
}

/**
 * Summary of getInventory
 * Fetches the inventory of the requested store if valid.
 * @param mixed $inventory_id
 * @return string|null
 */
function getInventory($inventory_id)
{
    // JSON Store Values
    $shops_json = ["Shop1.json", "Shop2.json", "Shop3.json"];

    // Shops
    $shops =
        [
            0 => $shops_json[0],
            1 => $shops_json[1],
            2 => $shops_json[2]
        ];

    if (validStoreRequest($inventory_id)) {
        $shop = file_get_contents($shops[$inventory_id]);
        return $shop;
    } else {
        return "Invalid Store Request";
    }
}

/**
 * Summary of validItemRequest
 * Valids the item_id for negative values or non-numeric values
 * @param int $input
 * @return bool
 */
function validItemRequest($input)
{
    $input = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

    if (!is_int($input) && $input < 0) {
        return false;
    } else {
        return true;
    }
}

/**
 * Summary of getItemValue
 * Fetches item values from itemValues.csv
 * @requires itemValues.csv
 * @param mixed $shop_id
 * @param mixed $item_id
 * @return void
 */
function getItemValue($shop_id, $item_id, $csv_row_data)
{
    if (validStoreRequest($shop_id) && validItemRequest($item_id)) {
        $item_value = $csv_row_data[$shop_id][$item_id - 1];
        echo htmlspecialchars($item_value);
    } else {
        echo "Invalid Item Request";
    }
}

/**
 * Summary of validGoldRequest
 * Valids Gold for non-numeric values and negative numbers.
 * @param mixed $input
 * @return bool
 */
function validGold($input)
{
    $input = filter_input(INPUT_GET, "gold", FILTER_VALIDATE_INT);

    if (!is_int($input) && $input < 0) {
        return false;
    } else {
        return true;
    }
}
/**
 * Summary of processPurchase
 * @param mixed $gold
 * @param mixed $item_price
 * @return bool|float|int
 */
function processPurchase($gold, $item_price)
{
    if (!validGold($gold) || $gold < $item_price) {
        return false;
    } else if ($gold - $item_price < 0) {
        return false;
    } else {
        return $gold - $item_price;
    }
}
/**
 * Summary of processSellableItem
 * @param mixed $profit_gold
 * @param mixed $item_id
 * @return mixed 
 */
function processSellableItem($gold, $item)
{
    // JSON of item
    $item_info = json_decode($item, true);
    $item_price = $item_info['price'];

    if ($item_price > 0 && is_numeric($item_price)) {
        return $item_price += $gold;
    } else {
        return false;
    }
}

/**
 * Summary of updateQuantity
 *
 * Updates the quantity of items based on the action performed
 * Buy
 *  - Reduces Quantity.
 * Sale
 *  - Increase Quantity.
 * 
 * @param mixed $shop_id
 * @param mixed $item_id
 * @return mixed
 */
function updateQuantity($shop_id, $item_id, $action)
{
    // JSON FILES
    $shops_json = ["Shop1.json", "Shop2.json", "Shop3.json"];

    // Shops
    $shops =
        [
            0 => $shops_json[0],
            1 => $shops_json[1],
            2 => $shops_json[2]
        ];
    // JSON FILES
    $shops_json = ["Shop1.json", "Shop2.json", "Shop3.json"];

    // Shops
    $shops = [
        0 => $shops_json[0],
        1 => $shops_json[1],
        2 => $shops_json[2]
    ];

    // Updating Quantity after buying
    if ($shop_id >= 0 && $shop_id <= 2 && $action == "buy") {
        // Fetches JSON files from directory
        $current_inventory = json_decode(file_get_contents($shops[$shop_id]), true);

        // Searching for item and increment value.
        $itemFound = false;
        for ($i = 0; $i < count($current_inventory); $i++) {
            if ($current_inventory[$i]['id'] == $item_id) {

                // Quantity Checking
                if ($current_inventory[$i]['quantity'] > 0) {
                    $current_inventory[$i]['quantity'] -= 1;

                    // Removes the item with there is none.
                    if ($current_inventory[$i]['quantity'] == 0) {
                        array_splice($current_inventory, $i, 1); // Remove from array
                        // Reduce $i by 1 since array shrinks:
                        $i--;
                    }

                    // Save updated inventory after change
                    file_put_contents($shops[$shop_id], json_encode($current_inventory, JSON_PRETTY_PRINT));

                    $itemFound = true;
                } else {
                    // Item is out of stock
                    return "Item out of stock";
                }
            }
        }
        if (!$itemFound) {
            return "Item not found";
        }

        // Updating Quantity after selling
    } else if ($shop_id >= 0 && $shop_id <= 2 && $action == "sell") {
        $current_inventory = json_decode(file_get_contents($shops[$shop_id]), true);

        // Searchs inventory for id and increments the quantity.
        for ($i = 0; $i < count($current_inventory); $i++) {
            if ($current_inventory[$i]['id'] == $item_id) {
                $current_inventory[$i]['quantity'] += 1;

                // Save updated inventory after change
                file_put_contents($shops[$shop_id], json_encode($current_inventory, JSON_PRETTY_PRINT));
            }
        }
    }
}