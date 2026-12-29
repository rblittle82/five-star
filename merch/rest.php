<?php
require_once('model/database.php');

$format = filter_input(INPUT_GET, 'format');

if (isset($format)) {
    if ($format == 'xml')
        echo header("Content-type: text/xml");
    else if ($format == 'json')
        echo header("Content-type: application/json");
    else
        exit;
} else {
    $format = 'xml';
    echo header("Content-type: text/xml");
}

    // Get all categories
    $query = 'SELECT * FROM categories
                           ORDER BY categoryID';
    $statement = $db->prepare($query);
    $statement->execute();
    $categories = $statement->fetchAll(PDO::FETCH_ASSOC);
    $statement->closeCursor();


$show = filter_input(INPUT_GET, 'show');

if ($show == 'categories') {
    if ($format == 'json') {
        echo json_encode($categories, JSON_PRETTY_PRINT); 
    }
    else {
        $doc = new DOMDocument('1.0');
        $doc->preserveWhiteSpace = false;
        $doc->formatOutput = true;
        $root = $doc->createElement('category');
        $root = $doc->appendChild($root);

        foreach ($categories as $category) {
            $categoryNode = $doc->createElement('category');
            $categoryNode = $root->appendChild($categoryNode);
            
            foreach($category as $key => $value) {
                $i = $doc->createElement($key, $value);
                $categoryNode->appendChild($i);
            }
        }

        echo $doc->saveXML() . "\n";
    }
}
else if ($show == 'items') {

    $item_id = filter_input(INPUT_GET, 'items');
    

    $queryItems= 'SELECT * FROM items
                  WHERE itemID = :item_id
                  ORDER BY categoryID';
    $statement3 = $db->prepare($queryItems);
    $statement3->bindValue(':item_id', $item_id);
    $statement3->execute();
    $items = $statement3->fetchAll(PDO::FETCH_ASSOC);
    $statement3->closeCursor();

    if ($format == 'json') {
        echo json_encode($items, JSON_PRETTY_PRINT); 
    }
    else {
        $doc = new DOMDocument('1.0');
        $doc->preserveWhiteSpace = false;
        $doc->formatOutput = true;
        $root = $doc->createElement('item');
        $root = $doc->appendChild($root);

        foreach ($items as $item) {
            $itemNode = $doc->createElement('item');
            $itemNode = $root->appendChild($itemNode);
            
            foreach($item as $key => $value) {
                $i = $doc->createElement($key, $value);
                $itemNode->appendChild($i);
            }
        }

        echo $doc->saveXML() . "\n";
    }

}
?>