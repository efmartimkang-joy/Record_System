<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP - MYSQL - CRUD</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .card {
            margin-bottom: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        .table-actions a {
            margin-right: 5px;
        }

        .table-actions a i {
            font-size: 1.1rem;
        }
    </style>
</head>

<body>
    <section>
        <h1 class="text-center my-5">PHP CRUD operations with MySQL</h1>
        <div class="container">
            <!-- Add Student Form -->
            <div class="card shadow-sm p-4">
                <form action="adddata.php" method="post">
                    <div class="row">
                        <div class="form-group col-lg-4 mb-3">
                            <label for="name">Student Name</label>
                            <input type="text" name="name" id="name" class="form-control" required>
                        </div>
                        <div class="form-group col-lg-3 mb-3">
                            <label for="grade">Grade</label>
                            <select name="grade" id="grade" class="form-control" required>
                                <option value="">Select a Grade</option>
                                <option value="grade6">Grade 6</option>
                                <option value="grade7">Grade 7</option>
                                <option value="grade8">Grade 8</option>
                                <option value="grade9">Grade 9</option>
                                <option value="grade10">Grade 10</option>
                            </select>
                        </div>
                        <div class="form-group col-lg-3 mb-3">
                            <label for="marks">Marks</label>
                            <input type="number" name="marks" id="marks" class="form-control" required>
                        </div>
                        <div class="form-group col-lg-2 d-grid mb-3">
                            <input type="submit" name="submit" id="submit" class="btn btn-primary">
                        </div>
                    </div>
                </form>
            </div>

            <!-- Student Records Table -->
            <div class="card shadow-sm p-4">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">Id</th>
                            <th scope="col">Student Name</th>
                            <th scope="col">Grade</th>
                            <th scope="col">Marks</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        require_once "conn.php";
                        $sql_query = "SELECT * FROM results ORDER BY id DESC";
                        $result = $conn->query($sql_query);
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $Id = $row['id'];
                                $Name = $row['name'];
                                $Grade = $row['class'];
                                $Marks = $row['marks'];
                        ?>
                                <tr>
                                    <td><?php echo $Id; ?></td>
                                    <td><?php echo $Name; ?></td>
                                    <td><?php echo $Grade; ?></td>
                                    <td><?php echo $Marks; ?></td>
                                    <td class="table-actions">
                                        <a href="viewdata.php?id=<?php echo $Id; ?>" class="btn btn-info btn-sm" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="updatedata.php?id=<?php echo $Id; ?>" class="btn btn-primary btn-sm" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="deletedata.php?id=<?php echo $Id; ?>" class="btn btn-danger btn-sm" title="Delete"
                                            onclick="return confirm('Are you sure you want to delete this student?');">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='5' class='text-center'>No records found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</body>

</html>