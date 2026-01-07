<?php
/**
 * I Dylan Nguyen, 000949131,
 * certify that this material is my original work. No other person's work has been used without suitable acknowledgment and I have not made my work available to anyone else. 
 * @author Dylan Nguyen 000949131
 * @version 20251017.00
 * @package COMP 10260 Assignment 1
 */
include 'functions.php';

// Requests
$store_inventory_id = $_GET['shop'];
$item_id = $_GET['id'];
$gold = $_GET['gold'];
$message = [];

// Validate Requests
if (validStoreRequest($store_inventory_id) && validItemRequest($item_id) && validGold($gold)) {
    $store_inventory = getInventory($store_inventory_id);
    $inventory = json_decode($store_inventory, true);

    $selectedItem = null;

    // Matches ID with item to for proper indexing
    foreach($inventory as $item) {
        if ($item['id'] == $item_id) {
            $selectedItem = $item;
            break;
        }
    }

    if ($selectedItem && processPurchase($gold, $selectedItem['price'])) {
        // JSON OUTPUT
        $message = [
            'success' => 'true',
            'message' => 'Great Choice!',
            'gold' => processPurchase($gold, $selectedItem['price']),
            'item' => [
                'id' => $item_id,
                'name' => $selectedItem['name'],
                'description' => $selectedItem['description']
            ],
            'debug' => json_encode([
                'id' => $item_id,
                'name' => $selectedItem['name'],
                'description' => $selectedItem['description']
            ])
        ];

        // Updates the quantity of items based on actions buy or sell
        updateQuantity($store_inventory_id, $item_id, 'buy');
        echo json_encode($message);

    } else {
        $message = [
            'success' => 'false',
            'message' => 'Insufficient Gold',
            'gold' => $gold,
            'item_price' => $selectedItem['price']
        ];

        echo json_encode($message);
    }


} else {
    echo "Invalid Request";
}
?>