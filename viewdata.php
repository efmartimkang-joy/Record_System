<?php
require_once "conn.php";

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $stmt = $conn->prepare("SELECT * FROM results WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();
    $stmt->close();
} else {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <h2>View Student</h2>
    <table class="table table-bordered">
        <tr><th>ID</th><td><?php echo $student['id']; ?></td></tr>
        <tr><th>Name</th><td><?php echo $student['name']; ?></td></tr>
        <tr><th>Grade</th><td><?php echo $student['class']; ?></td></tr>
        <tr><th>Marks</th><td><?php echo $student['marks']; ?></td></tr>
    </table>
    <a href="index.php" class="btn btn-secondary">Back</a>
</div>
</body>
</html>