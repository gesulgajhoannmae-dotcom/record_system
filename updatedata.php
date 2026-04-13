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

// Step 2: Handle form submission
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $grade = $_POST['grade'];
    $marks = $_POST['marks'];

    if ($name != "" && $grade != "" && $marks != "") {
        $sql = "UPDATE results SET name='$name', class='$grade', marks=$marks WHERE id=$id";
        if (mysqli_query($conn, $sql)) {
            header("Location: index.php");
            exit();
        } else {
            echo "Error updating record: " . mysqli_error($conn);
        }
    } else {
        echo "All fields are required!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Student Record</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container" style="margin-top:50px;">
    <h2>Edit Student Record</h2>
    <form action="" method="post">
        <div class="mb-3">
            <label>Student Name</label>
            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($name); ?>" required>
        </div>
        <div class="mb-3">
            <label>Grade</label>
            <select name="grade" class="form-control" required>
                <option value="">Select Grade</option>
                <option value="grade6" <?php if($grade=="grade6") echo "selected"; ?>>Grade 6</option>
                <option value="grade7" <?php if($grade=="grade7") echo "selected"; ?>>Grade 7</option>
                <option value="grade8" <?php if($grade=="grade8") echo "selected"; ?>>Grade 8</option>
                <option value="grade9" <?php if($grade=="grade9") echo "selected"; ?>>Grade 9</option>
                <option value="grade10" <?php if($grade=="grade10") echo "selected"; ?>>Grade 10</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Marks</label>
            <input type="number" name="marks" class="form-control" value="<?php echo htmlspecialchars($marks); ?>" required>
        </div>
        <button type="submit" name="submit" class="btn btn-primary">Update</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>