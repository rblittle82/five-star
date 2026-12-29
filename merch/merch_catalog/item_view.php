<?php include '../view/header.php'; ?>
<main>
    <aside>
        <h1>Categories</h1>
        <nav>
        <ul>
            <!-- display links for all categories -->
            <?php foreach($categories as $category) : ?>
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
        <h1><?php echo $item->getName(); ?></h1>
        <div id="left_column">
            <p>
                <img src="<?php echo $item->getImagePath(); ?>"
                    alt="<?php echo $item->getImageAltText(); ?>">
            </p>
        </div>
        <div id="right_column">
            <p><b>Price:</b> $<?php echo $item->getPriceFormatted(); ?></p>
            <form action="<?php echo '../cart/cart.php' ?>" method="post">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="item_id"
                       value="<?php echo $item->getID(); ?>">
                <b>Quantity:</b>
                <input type="text" name="quantity" value="1" size="2">
                <input type="submit" value="Add to Cart">
            </form>
        </div>
    </section>
</main>
<?php include '../view/footer.php'; ?>