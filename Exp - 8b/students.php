<?php

// Database connection
$conn = new mysqli("localhost", "root", "", "school_db");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch student records
$result = $conn->query("SELECT * FROM students");

$students = array();

while ($row = $result->fetch_assoc()) {
    $students[] = $row;
}

// Selection Sort by name
$n = count($students);

for ($i = 0; $i < $n - 1; $i++) {

    $min_idx = $i;

    for ($j = $i + 1; $j < $n; $j++) {

        if (strcasecmp($students[$j]['name'],
                       $students[$min_idx]['name']) < 0) {
            $min_idx = $j;
        }
    }

    // Swap records
    $temp = $students[$min_idx];
    $students[$min_idx] = $students[$i];
    $students[$i] = $temp;
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Sorted Student Records</title>

    <style>
        body {
            font-family: Arial;
            background: #f0f0f0;
            text-align: center;
        }

        table {
            margin: 30px auto;
            border-collapse: collapse;
            width: 70%;
            background: white;
        }

        th, td {
            border: 1px solid black;
            padding: 10px;
        }

        th {
            background: #009879;
            color: white;
        }
    </style>
</head>

<body>

    <h2>Sorted Student Records</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Age</th>
            <th>Grade</th>
        </tr>

        <?php foreach ($students as $student) { ?>

        <tr>
            <td><?php echo $student['id']; ?></td>
            <td><?php echo $student['name']; ?></td>
            <td><?php echo $student['age']; ?></td>
            <td><?php echo $student['grade']; ?></td>
        </tr>

        <?php } ?>

    </table>

</body>
</html>

<?php
$conn->close();
?>
