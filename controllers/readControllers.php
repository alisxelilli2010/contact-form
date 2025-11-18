<?php

if (isset($_GET["read"])) {

    $id = $_GET["read"];

    foreach ($data as &$item) {
        if ($item["id"] == $id) {
            $item["read"] = $item["read"] ? 0 : 1;
        }
    }

    file_put_contents($dbFile, json_encode($data, JSON_PRETTY_PRINT));
    header("Location: index.php");
    exit;
}