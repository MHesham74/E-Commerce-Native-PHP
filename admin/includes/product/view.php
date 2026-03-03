<?php if (isset($_GET["ms"])) : ?>
    <div class="alert alert-success" role="alert">
        <?= $_GET["ms"] ?>
    </div>
<?php endif ?>
<a href="?product=add" class="btn btn-primary">Add Product</a>
<table class="table table-dark mt-2">
    <thead>
        <tr>
            <th scope="col">id</th>
            <th scope="col">Name</th>
            <th scope="col">Price</th>
            <th scope="col">Sale</th>
            <th scope="col">Count</th>
            <th scope="col">category</th>
            <th scope="col">Image</th>
            <th scope="col">Edit/Delete</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $products = $connect->query("SELECT * FROM products");
        foreach ($products as $index => $product) :

        ?>
            <tr>
                <th scope="row"><?= ++$index ?></th>
                <td><?= $product["name"] ?></td>
                <td><?= $product["price"] ?></td>
                <td><?= $product["sale"] ?></td>
                <td><?= $product["count"] ?></td>
                <td><?= $product["cate"] ?></td>
                <td>
                    <?php
                    $images_array = explode(",", $product["img"]);
                    foreach ($images_array as $img):
                        if (trim($img) != ""):
                    ?>
                    <img src="images/<?= trim($img) ?>" alt="product image" width="50px" height="50px" style="margin-right: 5px; object-fit: cover; border-radius: 4px;">
                    <?php 
                    endif;
                    endforeach;
                    ?>
                </td>
                <td>
                    <a href="?product=edit&&id=<?= $product["id"] ?>" class="btn btn-primary">Edit</a>
                    <?php include "style/modal.php" ?>
                </td>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>