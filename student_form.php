<?php

require "models/Student.php";

$student = new Student();

$id = $_GET['id'] ?? null;

$data = [
    'student_no' => '',
    'fullname' => '',
    'year_level' => '',
    'section' => '',
    'email' => ''
];

if ($id) {
    $data = $student->find($id);
}

if ($_POST) {

    if ($id) {
        $student->update($id, $_POST);
    } else {
        $student->create($_POST);
    }

    header("Location: students.php");
    exit;
}

include "header.php";
?>

<div class="card p-4">

    <h3 style="color:#6b8e23;">Student Form</h3>

    <form method="POST">

        <input class="form-control mb-2" name="student_no"
            value="<?= $data['student_no'] ?>" placeholder="Student No">

        <input class="form-control mb-2" name="fullname"
            value="<?= $data['fullname'] ?>" placeholder="Full Name">

        <input class="form-control mb-2" name="year_level"
            value="<?= $data['year_level'] ?>" placeholder="Year Level">

        <input class="form-control mb-2" name="section"
            value="<?= $data['section'] ?>" placeholder="Section">

        <input class="form-control mb-2" name="email"
            value="<?= $data['email'] ?>" placeholder="Email">

        <button class="btn btn-primary">Save</button>

    </form>

</div>

<?php include "footer.php"; ?>