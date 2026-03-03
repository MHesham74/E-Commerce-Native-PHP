<?php if (isset($_GET["ms"])) : ?>
    <div class="alert alert-success" role="alert">
        <?= $_GET["ms"] ?>
    </div>
<?php endif ?>
<a href="?user=add" class="btn btn-primary">Add User</a>
<?php #print_r($_SESSION["login"]);
?>
<table class="table table-dark mt-2">
    <thead>
        <tr>
            <th scope="col">id</th>
            <th scope="col">Name</th>
            <th scope="col">Email</th>
            <th scope="col">Gender</th>
            <th scope="col">Prive</th>
            <th scope="col">Edit/Delete</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $users = $connect->query("SELECT * FROM users");
        foreach ($users as $index => $user) :

        ?>
            <tr>
                <th scope="row"><?= ++$index ?></th>
                <td><?= $user["name"] ?></td>
                <td><?= $user["email"] ?></td>
                <td><?= $user["gender"] == 0 ? "Male" : "Female" ?></td>
                <td><?= $user["prive"] == 0 ? "Admin" : "User" ?></td>
                <td>
                    <?php if ($priv_login == 0 || $id_login == $user["id"]): ?>
                        <a href="?user=edit&&id=<?= $user["id"] ?>" class="btn btn-primary">Edit</a>
                        <?php include "style/modal.php" ?>
                    <?php endif ?>
                </td>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>