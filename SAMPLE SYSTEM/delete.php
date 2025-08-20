<?php
    require 'config.php';

    $id = $_GET['id'] ?? null;
    if ($id) {
        $url = $baseUrl . "?action=delete";
        $data = ["record_id" => $id];
        requestData($url, $data);
    }
    header("Location: view.php");
exit;
