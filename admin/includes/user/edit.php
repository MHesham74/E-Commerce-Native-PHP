<?php
$id = $_GET["id"];
$user = $connect->query("SELECT * FROM users WHERE id = '$id'")->fetch_assoc();
if ($priv_login == 0 || $id_login == $user["id"]) {
} else {
    include "404.php";
    exit();
}
?>

<form method="post" action="functions/user/update.php" style="width: 90%;margin:auto;">
    <input type="hidden" name="id" value="<?= $id ?>">
    <div class="form-group">
        <label for="exampleInputEmail1">name</label>
        <input type="text" value="<?= $user["name"] ?>" name="name" placeholder="name" class="form-control" id="exampleInputEmail1">
    </div>
    <?php if (isset($_GET["error"])): ?>
        <div class="alert alert-danger" role="alert">
            <?= $_GET['error'] ?>
        </div>
    <?php endif ?>
    <div class="form-group">
        <label for="exampleInputEmail1">Email address</label>
        <input type="email" value="<?= $user["email"] ?>" name="email" placeholder="email" class="form-control" id="exampleInputEmail1">
    </div>

    <div class="form-check form-check-inline">
        <input class="form-check-input" <?= $user["gender"] == 0 ? "checked" : "" ?> type="radio" name="gender" id="inlineRadio1" value="0">
        <label class="form-check-label" for="inlineRadio1">Male</label>
    </div>
    <div class="form-check form-check-inline">
        <input class="form-check-input" <?= $user["gender"] == 1 ? "checked" : "" ?> type="radio" name="gender" id="inlineRadio2" value="1">
        <label class="form-check-label" for="inlineRadio2">Female</label>
    </div>

    <br>

    <div class="form-group">
        <label for="exampleFormControlSelect1">Prive</label>
        <select name="prive" class="form-control" id="exampleFormControlSelect1">
            <option value="0" <?= $user["prive"] == 0 ? "selected" : "" ?>>Admin</option>
            <option value="1" <?= $user["prive"] == 1 ? "selected" : "" ?>>User</option>
        </select>
    </div>

    <input type="submit" name="submit" class="btn btn-primary" value="Update">
</form>
<br>