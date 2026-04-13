<?php
require_once "conn.php";

if(isset($_GET['id'])){
    $id = $_GET['id'];

    // Fetch current data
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

// Update record
if(isset($_POST['update'])){
    $name = $_POST['name'];
    $grade = $_POST['grade'];
    $marks = $_POST['marks'];

    $stmt = $conn->prepare("UPDATE results SET name=?, class=?, marks=? WHERE id=?");
    $stmt->bind_param("ssii", $name, $grade, $marks, $id);
    if($stmt->execute()){
        header("Location: index.php");
        exit();
    } else {
        echo "Error updating record.";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <h2>Edit Student</h2>
    <form method="post">
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="<?php echo $student['name']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Grade</label>
            <select name="grade" class="form-control" required>
                <option value="grade6" <?php if($student['class']=='grade6') echo 'selected'; ?>>Grade 6</option>
                <option value="grade7" <?php if($student['class']=='grade7') echo 'selected'; ?>>Grade 7</option>
                <option value="grade8" <?php if($student['class']=='grade8') echo 'selected'; ?>>Grade 8</option>
                <option value="grade9" <?php if($student['class']=='grade9') echo 'selected'; ?>>Grade 9</option>
                <option value="grade10" <?php if($student['class']=='grade10') echo 'selected'; ?>>Grade 10</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Marks</label>
            <input type="number" name="marks" class="form-control" value="<?php echo $student['marks']; ?>" required>
        </div>
        <button type="submit" name="update" class="btn btn-primary">Update</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>