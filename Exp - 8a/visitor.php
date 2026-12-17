<?php

$counter_file = "counter.txt" ;

$counter = (int)file_get_contents($counter_file) ;

$counter++ ;

file_put_contents($counter_file, $counter) ;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visitor Count</title>
</head>
<body>
    <div>
        <h1>Welcome to our site</h1>
        <p>You are visitor number :
            <strong><? echo $counter ; ?></strong>
        </p>
    </div>
</body>
</html>