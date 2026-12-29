<?php
require('../model/database.php');
require('../model/category.php');
require('../model/category_db.php');
require('../model/item.php');
require('../model/item_db.php');

// Start session management with a persistent cookie
$lifetime = 60 * 60 * 24 * 14;    // 2 weeks in seconds
session_set_cookie_params($lifetime, '/');
session_start();

// Create a cart array if needed
if (empty($_SESSION['cart12'])) { $_SESSION['cart12'] = array(); }

// Create a table of items
$items = array();

$action = filter_input(INPUT_POST, 'action');
if ($action == NULL) {
    $action = filter_input(INPUT_GET, 'action');
    if ($action == NULL) {
        $action = 'list_items';
    }
}  

if ($action == 'list_items') {
    $category_id = filter_input(INPUT_GET, 'category_id', 
            FILTER_VALIDATE_INT);
    if ($category_id == NULL || $category_id == FALSE) {
        $category_id = 1;
    }

    $current_category = CategoryDB::getCategory($category_id);
    $categories = CategoryDB::getCategories();
    $items = ItemDB::getitemsByCategory($category_id);

    include('item_list.php');
} else if ($action == 'view_item') {
    $categories = CategoryDB::getCategories();

    $item_id = filter_input(INPUT_GET, 'item_id', 
            FILTER_VALIDATE_INT);   
    $item = ItemDB::getItem($item_id);

    include('item_view.php');
}
?>