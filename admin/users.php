<?php include_once "style/navbar.php" ?>
<?php include_once "style/sidebar.php" ?>


<?php
if (!isset($_GET["user"])) {
    include "includes/user/view.php";
} else if ($_GET["user"] == "add") {
    include "includes/user/form.php";
} else if ($_GET["user"] == "edit") {
    include "includes/user/edit.php";
}
?>






<?php include_once "style/footer.php" ?>