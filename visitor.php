<?php

$counter_file = "counter.txt";

// Create file if it does not exist
if (!file_exists($counter_file)) {
    file_put_contents($counter_file, "0");
}

// Read current visitor count
$counter = (int)file_get_contents($counter_file);

// Increment visitor count
$counter++;

// Save updated count
file_put_contents($counter_file, $counter);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Visitor Counter</title>

    <style>
        body {
            font-family: Arial;
            background: #f0f0f0;
            text-align: center;
            padding: 100px;
        }

        .counter-box {
            background: white;
            padding: 25px;
            display: inline-block;
        }
    </style>
</head>

<body>

    <div class="counter-box">
        <h1>Welcome to Our Website!</h1>

        <p>You are visitor number:
            <strong><?php echo $counter; ?></strong>
        </p>
    </div>

</body>
</html>
