<?php
require "models/Student.php";

$student = new Student();
$list = $student->all();

include "header.php";
?>

<div class="d-flex justify-content-between mb-3">
    <h3 style="color:#6b8e23;">Students</h3>
    <a class="btn btn-primary" href="student_form.php">Add Student</a>
</div>

<div class="card p-3">
    <table class="table table-hover">

        <tr>
            <th>ID</th>
            <th>Student No</th>
            <th>Name</th>
            <th>Year</th>
            <th>Action</th>
        </tr>

        <?php foreach ($list as $s): ?>

            <tr>
                <td><?= $s['id'] ?></td>
                <td><?= $s['student_no'] ?></td>
                <td><?= $s['fullname'] ?></td>
                <td><?= $s['year_level'] ?></td>

                <td>
                    <a class="btn btn-sm btn-outline-light"
                        href="student_form.php?id=<?= $s['id'] ?>">Edit</a>

                    <a class="btn btn-sm btn-outline-danger"
                        href="student_delete.php?id=<?= $s['id'] ?>">Delete</a>
                </td>

            </tr>

        <?php endforeach ?>

    </table>
</div>

<?php include "footer.php"; ?>