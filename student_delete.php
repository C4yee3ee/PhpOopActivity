<?php

require "models/Student.php";

$student = new Student();

$id = $_GET['id'];

$student->delete($id);

header("Location: students.php");
