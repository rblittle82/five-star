<?php
class ItemDB {
    public static function getitemsByCategory($category_id) {
        $db = Database::getDB();

        $category = CategoryDB::getCategory($category_id);

        $query = 'SELECT * FROM items
                  WHERE items.categoryID = :category_id
                  ORDER BY itemID';
        $statement = $db->prepare($query);
        $statement->bindValue(":category_id", $category_id);
        $statement->execute();
        $rows = $statement->fetchAll();
        $statement->closeCursor();
    
        foreach ($rows as $row) {
            $item = new item($category,
                                   $row['itemCode'],
                                   $row['itemName'],
                                   $row['itemSize'],
                                   $row['itemPrice']);
            $item->setId($row['itemID']);
            $items[] = $item;
        }
        return $items;
    }

    public static function getItem($item_id) {
        $db = Database::getDB();
        $query = 'SELECT * FROM items
                  WHERE itemID = :item_id';
        $statement = $db->prepare($query);
        $statement->bindValue(":item_id", $item_id);
        $statement->execute();
        $row = $statement->fetch();
        $statement->closeCursor();
    
        $category = CategoryDB::getCategory($row['categoryID']);
        $item = new item($category,
                               $row['itemCode'],
                               $row['itemName'],
                               $row['itemSize'],
                               $row['itemPrice']);
        $item->setID($row['itemID']);
        return $item;
    }

    public static function deleteProduct($item_id) {
        $db = Database::getDB();
        $query = 'DELETE FROM items
                  WHERE itemID = :item_id';
        $statement = $db->prepare($query);
        $statement->bindValue(':item_id', $item_id);
        $statement->execute();
        $statement->closeCursor();
    }

    public static function addProduct($item) {
        $db = Database::getDB();

        $category_id = $item->getCategory()->getID();
        $code = $item->getCode();
        $name = $item->getName();
        $size = $item->getSize();
        $price = $item->getPrice();
        

        $query = 'INSERT INTO items
                     (categoryID, itemCode, itemName, itemSize, itemPrice, )
                  VALUES
                     (:category_id, :code, :name, :size, :price)';
        $statement = $db->prepare($query);
        $statement->bindValue(':category_id', $category_id);
        $statement->bindValue(':code', $code);
        $statement->bindValue(':name', $name);
        $statement->bindValue(':size', $size);
        $statement->bindValue(':price', $price);
        $statement->execute();
        $statement->closeCursor();
    }
}
?>