<?php

require "models/Subject.php";

$subject = new Subject();

$id = $_GET['id'] ?? null;

$data = [
    'code' => '',
    'title' => '',
    'units' => ''
];

if ($id) {
    $data = $subject->find($id);
}

if ($_POST) {

    if ($id) {
        $subject->update($id, $_POST);
    } else {
        $subject->create($_POST);
    }

    header("Location: subjects.php");
    exit;
}

include "header.php";

?>

<div class="card p-4">

    <h3 style="color:#6b8e23;">Subject Form</h3>

    <form method="POST">

        <div class="mb-3">
            <label class="form-label">Subject Code</label>
            <input class="form-control" name="code"
                value="<?= $data['code'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Subject Title</label>
            <input class="form-control" name="title"
                value="<?= $data['title'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Units</label>
            <input type="number" class="form-control"
                name="units" value="<?= $data['units'] ?>" required>
        </div>

        <button class="btn btn-primary">Save</button>
        <a class="btn btn-outline-light" href="subjects.php">Back</a>

    </form>

</div>

<?php include "footer.php"; ?>