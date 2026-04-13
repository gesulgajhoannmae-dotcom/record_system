<?php require_once "conn.php"; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP CRUD with MySQL</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>

<body>
    <div class="container my-5">
        <h1 class="text-center mb-4">PHP CRUD Operations with MySQL</h1>

        <!-- Add Student Form -->
        <div class="card mb-5">
            <div class="card-body">
                <form action="adddata.php" method="post" class="row g-3">
                    <div class="col-md-4">
                        <label for="name" class="form-label">Student Name</label>
                        <input type="text" name="name" id="name" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label for="grade" class="form-label">Grade</label>
                        <select name="grade" id="grade" class="form-select" required>
                            <option value="">Select Grade</option>
                            <option value="grade6">Grade 6</option>
                            <option value="grade7">Grade 7</option>
                            <option value="grade8">Grade 8</option>
                            <option value="grade9">Grade 9</option>
                            <option value="grade10">Grade 10</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="marks" class="form-label">Marks</label>
                        <input type="number" name="marks" id="marks" class="form-control" required>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" name="submit" class="btn btn-primary w-100">Add</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Students Table -->
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Student Name</th>
                        <th>Grade</th>
                        <th>Marks</th>
                        <th>View</th>
                        <th>Edit</th>
                        <th>Delete</th>
          
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sql_query = "SELECT * FROM results";
                    if ($result = $conn->query($sql_query)) {
                        while ($row = $result->fetch_assoc()) { 
                            $Id = $row['id'];
                            $Name = $row['name'];
                            $Grade = $row['class'];
                            $Marks = $row['marks'];
                    ?>
                    <tr>
                        <td><?php echo $Id; ?></td>
                        <td><?php echo htmlspecialchars($Name); ?></td>
                        <td><?php echo htmlspecialchars($Grade); ?></td>
                        <td><?php echo htmlspecialchars($Marks); ?></td>
                       <td>
                            <a href="viewdata.php?id=<?php echo $Id; ?>" class="btn btn-sm btn-info" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                        <td>
                            <a href="updatedata.php?id=<?php echo $Id; ?>" class="btn btn-sm btn-primary" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                        </td>
                        <td>
                            <a href="deletedata.php?id=<?php echo $Id; ?>" class="btn btn-sm btn-danger" title="Delete">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                        
                    </tr>
                    <?php
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>