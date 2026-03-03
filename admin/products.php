<?php include_once "style/navbar.php" ?>
<?php include_once "style/sidebar.php" ?>


<?php
if (!isset($_GET["product"])) {
    include "includes/product/view.php";
} else if ($_GET["product"] == "add") {
    include "includes/product/form.php";
} else if ($_GET["product"] == "edit") {
    include "includes/product/edit.php";
}
?>






<?php include_once "style/footer.php" ?>