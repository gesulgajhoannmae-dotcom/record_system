<?php
require_once "conn.php";

// Step 1: Get the ID from URL
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = intval($_GET['id']);

    // Fetch current data for this ID
    $sql = "SELECT * FROM results WHERE id = $id";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $name = $row['name'];
        $grade = $row['class'];
        $marks = $row['marks'];
    } else {
        die("Record not found!");
    }
} else {
    die("Invalid ID.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Student Record</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container" style="margin-top:50px;">
    <h2>View Student Record</h2>
    <div class="mb-3">
        <label>Student Name</label>
        <input type="text" class="form-control" value="<?php echo htmlspecialchars($name); ?>" readonly>
    </div>
    <div class="mb-3">
        <label>Grade</label>
        <input type="text" class="form-control" value="<?php echo htmlspecialchars($grade); ?>" readonly>
    </div>
    <div class="mb-3">
        <label>Marks</label>
        <input type="number" class="form-control" value="<?php echo htmlspecialchars($marks); ?>" readonly>
    </div>
    <a href="index.php" class="btn btn-secondary">Back</a>
</div>
</body>
</html>