<?php
include 'db.php';

$sql = "SELECT * FROM bmi_records";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>BMI Records</title>
</head>
<body>

<h2>All BMI Records</h2>

<table border="1">
    <tr>
        <th>Name</th>
        <th>Weight</th>
        <th>Height</th>
        <th>BMI</th>
        <th>Category</th>
        <th>Date</th>
    </tr>

    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['name'] ?></td>
        <td><?= $row['weight'] ?></td>
        <td><?= $row['height'] ?></td>
        <td><?= round($row['bmi'], 2) ?></td>
        <td><?= $row['category'] ?></td>
        <td><?= $row['created_at'] ?></td>
    </tr>
    <?php endwhile; ?>

</table>

<br>
<a href="index.html">Back to Calculator</a>

</body>
</html>