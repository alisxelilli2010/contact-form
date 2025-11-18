<?php

if (isset($_GET["delete"])) {

    $id = $_GET["delete"];

    $data = array_filter($data, function ($row) use ($id) {
        return $row["id"] != $id;
    });

    file_put_contents($dbFile, json_encode(array_values($data), JSON_PRETTY_PRINT));
    header("Location: index.php");
    exit;
}