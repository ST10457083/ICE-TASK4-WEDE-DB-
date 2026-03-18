<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $weight = $_POST['weight'];
    $height = $_POST['height'];

    // Calculate BMI
    $bmi = $weight / ($height * $height);

    // Determine category
    if ($bmi < 18.5) {
        $category = "Underweight";
    } elseif ($bmi < 25) {
        $category = "Normal";
    } elseif ($bmi < 30) {
        $category = "Overweight";
    } else {
        $category = "Obese";
    }

    // Insert into database
    $sql = "INSERT INTO bmi_records (name, weight, height, bmi, category)
            VALUES ('$name', '$weight', '$height', '$bmi', '$category')";

    if ($conn->query($sql) === TRUE) {
        echo "<h2>Result</h2>";
        echo "Name: $name <br>";
        echo "BMI: " . round($bmi, 2) . " ($category)<br><br>";
        echo "<a href='index.html'>Go Back</a><br>";
        echo "<a href='records.php'>View Records</a>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>