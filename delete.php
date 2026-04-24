<?php

// get id from url 
// echo "<pre>";
//     print_r($_GET);
// echo "</pre>";


// 1. connect to db
require_once "./db.php";
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $id = $_GET['id'];
} else {
    echo "Can't get id";
    exit();
}
// 2. prepare delete query
$query = "DELETE FROM students WHERE id=?";
$stmt = mysqli_prepare($conn, $query);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "Deleted";
    header("refresh: 3, url=Index.php");
} else {
    echo "something got wrong.";
}
