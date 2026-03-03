<?php
$id = $_GET["id"];
$product = $connect->query("SELECT * FROM products WHERE id = '$id'")->fetch_assoc();
?>
<form method="post" action="functions/product/update.php" style="width: 90%;margin:auto;" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $id ?>">
    <input type="hidden" name="old_img_str" value="<?= $product['img'] ?>">
    <div class="form-group">
        <label for="exampleInputEmail1">name</label>
        <input type="text" name="name" placeholder="name" class="form-control" id="exampleInputEmail1" value="<?= $product["name"] ?>">
    </div>
    <?php if (isset($_GET["error"])): ?>
        <div class="alert alert-danger" role="alert">
            <?= $_GET['error'] ?>
        </div>
    <?php endif ?>
    <div class="form-group">
        <label for="exampleInputEmail1">Price</label>
        <input type="number" name="price" placeholder="price" class="form-control" id="exampleInputEmail1" value="<?= $product["price"] ?>">
    </div>
    <div class="form-group">
        <label for="exampleInputEmail1">sale</label>
        <input type="text" name="sale" class="form-control" id="exampleInputEmail1" placeholder="sale" value="<?= $product["sale"] ?>">
    </div>
    <div class="form-group">
        <label for="exampleInputEmail1">count</label>
        <input type="text" name="count" class="form-control" id="exampleInputEmail1" placeholder="count" value="<?= $product["count"] ?>">
    </div>


    <div class="form-group">
        <label for="exampleFormControlSelect1">category</label>
        <select name="category" class="form-control" id="exampleFormControlSelect1">
            <?php
            $categories = $connect->query("SELECT * FROM category");
            foreach ($categories as $category):
            ?>
                <option <?= $category["name"] == $product["cate"] ? "selected" : "" ?> value="<?= $category["name"] ?>"><?= $category["name"] ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <br>
    <div class="form-group">
        <label for="exampleInputEmail1">Image</label>
        <input type="file" name="img[]" id="exampleFormControlSelect1" multiple accept="image/*">
    </div>

    <input type="submit" name="submit" class="btn btn-primary" value="Update">
</form>
<br>