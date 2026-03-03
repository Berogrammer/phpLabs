<?php
$file = "data.txt";
$data = [];

if (file_exists($file)) {
    $data = file($file, FILE_IGNORE_NEW_LINES);
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>All Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

    <h2>All Users</h2>
    <a href="register.php" class="btn btn-primary mb-3">Add New</a>

    <table class="table table-bordered">
        <tr>
            <th>Number</th>
            <th>Name</th>
            <th>Username</th>
            <th>Department</th>
            <th>Actions</th>
        </tr>

        <?php
        foreach ($data as $index => $line) {
            $row = explode("|", $line);
            echo "<tr>";
            echo "<td>" . ($index + 1) . "</td>";
            echo "<td>" . $row[1] . " " . $row[2] . "</td>";
            echo "<td>" . $row[7] . "</td>";
            echo "<td>" . $row[9] . "</td>";
            echo "<td>
            <a href='view_single.php?id=" . $row[0] . "' class='btn btn-info btn-sm'>View</a>
            <a href='edit.php?id=" . $row[0] . "' class='btn btn-warning btn-sm'>Edit</a>
            <a href='delete.php?id=" . $row[0] . "' class='btn btn-danger btn-sm'
            onclick=\"return confirm('Delete this record?')\">Delete</a>
        </td>";
            echo "</tr>";
        }
        ?>

    </table>
</body>

</html>