<?php include_once "style/navbar.php" ?>
<?php include_once "style/sidebar.php" ?>

<table class="table table-dark mt-2">
    <thead>
        <tr>
            <th scope="col">id</th>
            <th scope="col">Name</th>
            <th scope="col">Subject</th>
            <th scope="col">Email</th>
            <th scope="col">phone</th>
            <th scope="col">status</th>
            <th scope="col">View Message</th>
        </tr>
    </thead>
    <tbody>
        <?php $messages = $connect->query("SELECT * FROM messages");
        foreach ($messages as $key => $message): ?>
            <tr>
                <td><?= ++$key ?></td>
                <td><?= $message['name'] ?></td>
                <td><?= $message['subject'] ?></td>
                <td><?= $message['email'] ?></td>
                <td><?= $message['phone'] ?></td>
                <td class="status"><?= $message['status'] == '0' ? "Unread" : "Read" ?></td>
                <td>
                    <!-- Button trigger modal -->
                    <button idMessage="<?= $message["id"] ?>" type="button" class="btn btn-primary _viewMessage" data-toggle="modal" data-target="#exampleModal<?= $message['id'] ?>">
                        View Message
                    </button>

                    <!-- Modal -->
                    <div class="modal fade" id="exampleModal<?= $message['id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel" style="color: black;">Subject: <?= $message['subject'] ?></h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <p style="color:black"><?= $message['message'] ?></p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    <a href="functions/deleteMessage.php?id=<?= $message['id'] ?>" class="btn btn-danger">Delete</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>


<?php include_once "style/footer.php" ?>


<!-- <style>
    @keyframes hideMe {
        0% {
            opacity: 1;
        }

        80% {
            opacity: 0.8;
        }

        100% {
            opacity: 0;
            display: none;
        }
    }

    .auto-hide {
        animation: hideMe 4s forwards;
    }
</style> -->