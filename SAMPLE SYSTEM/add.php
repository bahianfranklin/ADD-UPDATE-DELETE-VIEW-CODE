<?php
require 'config.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $url = $baseUrl . "?action=add";
        $data = [
            "fullname" => $_POST['fullname'],
            "address" => $_POST['address'],
            "contact_no" => $_POST['contact_no']
        ];
        // $data = "Input fields";
        requestData($url, $data);
        header("Location: view.php");
        exit;
    }
?>
<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Add Employee</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="container mt-4">

        <h3>Add New Employee</h3>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="fullname" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Address</label>
                <input type="text" name="address" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Contact No</label>
                <input type="text" name="contact_no" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success">Save</button>
            <a href="view.php" class="btn btn-secondary">Back</a>
        </form>

    </body>
</html>
