<?php
include_once 'variables.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ciao</title>
</head>

<body>
    <h1>Lista nome</h1>
    <ul>
        <?php
        foreach ($studenti  as $key => $value) {
            echo "<li>{$value['name']} - {$value['lastname']}</li>";
        }
        ?>
    </ul>

</body>

</html>