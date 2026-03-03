<?php
require "connect.php";
$limit = 4;
$page = isset($_POST['page']) && is_numeric($_POST['page']) ? (int)$_POST['page'] : 1;
$offset = ($page - 1) * $limit;
$total_query = $connect->query("SELECT COUNT(id) AS total FROM products")->fetch_assoc();
$total_products = $total_query['total'];
$total_pages = ceil($total_products / $limit);
$products = $connect->query("SELECT * FROM products LIMIT $limit OFFSET $offset");
foreach ($products as $product):
?>
    <div class="col-lg-3 col-md-6 col-12">

        <div class="single-product">
            <div class="product-image">
                <?php
                $images_array = explode(",", $product["img"]);
                $first_image = trim($images_array[0]);
                if (!empty($first_image)):
                ?>
                    <img src="admin/images/<?= $first_image ?>" alt="<?= $product['name'] ?>" style="width: 100%; height: 300px; border-radius: 4px;">
                <?php else: ?>
                    <img src="assets/images/products/product-1.jpg" alt="No Image" style="width: 100%; height: 300px;">
                <?php endif; ?>
                <div class="button">
                    <a href="product-details.php?id=<?= $product['id'] ?>" class="btn"><i class="lni lni-cart"></i> Add to Cart</a>
                </div>
            </div>
            <div class="product-info">
                <span class="category"><?= $product["cate"] ?></span>
                <h4 class="title">
                    <a href="product-grids.html"><?= $product["name"] ?></a>
                </h4>
                <ul class="review">
                    <li><i class="lni lni-star-filled"></i></li>
                    <li><i class="lni lni-star-filled"></i></li>
                    <li><i class="lni lni-star-filled"></i></li>
                    <li><i class="lni lni-star-filled"></i></li>
                    <li><i class="lni lni-star"></i></li>
                    <li><span>4.0 Review(s)</span></li>
                </ul>
                <div class="price">
                    <span><?= $product["price"] ?></span>
                </div>
            </div>
        </div>

    </div>

<?php endforeach ?>

<?php if ($total_pages > 1): ?>
    <div class="col-12 mt-5">
        <div class="pagination left">
            <ul class="pagination-list">
                <?php if ($page > 1): ?>
                    <li><a href="#" class="ajax-page" data-page="<?= $page - 1 ?>"><i class="lni lni-chevron-left"></i></a></li>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $total_pages; $i++):  ?>
                    <li class="<?= $i == $page ? "active" : '' ?>">
                        <a href="#" class="ajax-page" data-page="<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>

                <?php if ($page < $total_pages): ?>
                    <li><a href="#" class="ajax-page" data-page="<?= $page + 1 ?>"><i class="lni lni-chevron-right"></i></a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
<?php endif; ?>