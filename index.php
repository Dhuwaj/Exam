<?php
// DATABASE CONNECTION
$conn = mysqli_connect("localhost", "root", "");
if (!$conn) {
    die("Database connection failed");
}

mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS Aditya_25112004");
mysqli_query($conn, "USE Aditya_25112004");
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS students (id INT AUTO_INCREMENT PRIMARY KEY, name TEXT, class TEXT, school TEXT)");

// ADD STUDENT
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $class = $_POST['class'];
    $school = $_POST['school'];

    mysqli_query($conn, "INSERT INTO students VALUES (NULL,'$name','$class','$school')");
    header("Location: index.php");
}

// DELETE STUDENT
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM students WHERE id=$id");
    header("Location: index.php");
}

// FETCH STUDENT FOR EDIT
$editData = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
    $editData = mysqli_fetch_assoc($result);
}

// UPDATE STUDENT
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $class = $_POST['class'];
    $school = $_POST['school'];

    mysqli_query($conn, "UPDATE students SET name='$name', class='$class', school='$school' WHERE id=$id");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Student CRUD Website</title>
    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
        }

        table {
            border-collapse: collapse;
            width: 80%;
            margin: auto;
            background: white;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }

        th {
            background: #4CAF50;
            color: white;
        }

        form {
            background: white;
            width: 300px;
            padding: 15px;
            margin: 20px auto;
        }

        button {
            padding: 5px 10px;
        }

        a {
            text-decoration: none;
            color: blue;
        }
    </style>
</head>

<body>

    <h2 align="center">Student Management System</h2>

    <!-- ADD / EDIT FORM -->
    <form method="post">
        <h3><?php echo $editData ? "Edit Student" : "Add Student"; ?></h3>

        <input type="hidden" name="id" value="<?php echo $editData['id'] ?? ''; ?>">

        Name:<br>
        <input type="text" name="name" required value="<?php echo $editData['name'] ?? ''; ?>"><br><br>

        Class:<br>
        <input type="text" name="class" required value="<?php echo $editData['class'] ?? ''; ?>"><br><br>

        School:<br>
        <input type="text" name="school" required value="<?php echo $editData['school'] ?? ''; ?>"><br><br>

        <?php if ($editData) { ?>
            <button name="update">Update</button>
            <a href="index.php">Cancel</a>
        <?php } else { ?>
            <button name="add">Add</button>
        <?php } ?>
    </form>

    <!-- STUDENT TABLE -->
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Class</th>
            <th>School</th>
            <th>Actions</th>
        </tr>

        <?php
        $result = mysqli_query($conn, "SELECT * FROM students");
        while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['class']; ?></td>
                <td><?php echo $row['school']; ?></td>
                <td>
                    <a href="?edit=<?php echo $row['id']; ?>">Edit</a> |
                    <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this student?')">Delete</a>
                </td>
            </tr>
        <?php } ?>

    </table>

</body>

</html>