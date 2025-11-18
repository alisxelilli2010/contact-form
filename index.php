<?php
$dbFile = "storage/db.txt";

if (!file_exists($dbFile)) {
    file_put_contents($dbFile, json_encode([]));
}

$data = json_decode(file_get_contents($dbFile), true);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $new = [
            "id" => time(),
            "name" => $_POST["name"],
            "lastname" => $_POST["lastname"],
            "email" => $_POST["email"],
            "message" => $_POST["message"],
            "read" => 0
    ];

    $data[] = $new;
    file_put_contents($dbFile, json_encode($data, JSON_PRETTY_PRINT));
    header("Location: index.php");
    exit;
}

require_once 'controllers/readControllers.php';

require_once 'controllers/deleteControllers.php';

?>
<!doctype html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <title>Contact-Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php

require_once 'pages/products.php';

require_once 'pages/tasks.php';

?>

</body>
</html>
