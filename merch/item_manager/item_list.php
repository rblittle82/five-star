<?php include '../view/header.php'; ?>
<main>
    <h1>item List</h1>
    <aside>
        <!-- display a list of categories -->
        <h2>Categories</h2>
        <nav>
        <ul>
        <?php foreach ($categories as $category) : ?>
            <li>
            <a href="?category_id=<?php echo $category->getID(); ?>">
                <?php echo $category->getName(); ?>
            </a>
            </li>
        <?php endforeach; ?>
        </ul>
        </nav>
    </aside>
    <section>
        <!-- display a table of items -->
        <h2><?php echo $current_category->getName(); ?></h2>
        <table>
            <tr>
                <th>Item Code</th>
                <th>Item Name</th>
                <th>Item Size</th>
                <th class="right">Item Price</th>
                <th>&nbsp;</th>
            </tr>
            <?php foreach ($items as $item) : ?>
            <tr>
                <td><?php echo $item->getCode(); ?></td>
                <td><?php echo $item->getName(); ?></td>
                <td><?php echo $item->getSize(); ?></td>
                <td class="right"><?php echo $item->getPriceFormatted(); ?>
                </td>
                <td><form action="." method="post"
                          id="delete_product_form">
                    <input type="hidden" name="action"
                           value="delete_product">
                    <input type="hidden" name="item_id"
                           value="<?php echo $item->getID(); ?>">
                    <input type="hidden" name="category_id"
                           value="<?php echo $current_category->getID(); ?>">
                    <input type="submit" value="Delete">
                </form></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <p><a href="?action=show_add_form">Add item</a></p>
    </section>
</main>
<?php include '../view/footer.php'; ?>