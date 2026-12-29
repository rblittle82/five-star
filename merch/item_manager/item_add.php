<?php include '../view/header.php'; ?>
<main>
    <h1>Add item</h1>
    <form action="index.php" method="post" id="add_item_form">
        <input type="hidden" name="action" value="add_item" />

        <label>Category:</label>
        <select name="category_id">
        <?php foreach ($categories as $category) : ?>
            <option value="<?php echo $category->getID(); ?>">
                <?php echo $category->getName(); ?>
            </option>
        <?php endforeach; ?>
        </select>
        <br>

        <label>Item Code:</label>
        <input type="text" name="code">
        <br>

        <label>Item Name:</label>
        <input type="text" name="name">
        <br>

        <label>Item Size:</label>
        <input type="text" name="size">
        <br>

        <label>Item Price:</label>
        <input type="text" name="price">
        <br>

        <label>&nbsp;</label>
        <input type="submit" value="Add item">
        <br>
    </form>
    <p><a href="index.php?action=list_items">View item List</a></p>
</main>
<?php include '../view/footer.php'; ?>