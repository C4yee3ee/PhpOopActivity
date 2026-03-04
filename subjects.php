<?php

require "models/Subject.php";

$subject = new Subject();
$list = $subject->all();

include "header.php";

?>

<div class="d-flex justify-content-between mb-3">
    <h3>Subjects</h3>

    <a class="btn btn-primary" href="subject_form.php">
        Add Subject
    </a>

</div>

<div class="card p-3">

    <table class="table table-bordered">

        <tr>
            <th>ID</th>
            <th>Code</th>
            <th>Title</th>
            <th>Units</th>
            <th>Action</th>
        </tr>

        <?php foreach ($list as $s): ?>

            <tr>
                <td><?= $s['id'] ?></td>
                <td><?= $s['code'] ?></td>
                <td><?= $s['title'] ?></td>
                <td><?= $s['units'] ?></td>

                <td>

                    <a class="btn btn-sm btn-warning"
                        href="subject_form.php?id=<?= $s['id'] ?>">
                        Edit
                    </a>

                    <a class="btn btn-sm btn-danger"
                        href="subject_delete.php?id=<?= $s['id'] ?>">
                        Delete
                    </a>

                </td>

            </tr>

        <?php endforeach ?>

    </table>

</div>

<?php include "footer.php"; ?>