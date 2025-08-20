<?php
    require 'config.php';

    // Fetch records
    $url = $baseUrl . "?action=view";
    $result = requestData($url);
    $result = preg_replace('/^[^\{]+/', '', $result);
    $result = preg_replace('/[^\}]+$/', '', $result);
    $dataArray = json_decode($result, true);
?>

<!DOCTYPE html>
<html lang="en">
    <head>
    <meta charset="UTF-8">
    <title>Contacts Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    </head>
    <body class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="m-0">Contacts Details</h3>

    <!-- Add button aligned RIGHT -->
    <a href="add.php" class="btn btn-success btn-sm">
        <i class="fa fa-plus"></i> Add New Employee
    </a>
    </div>

    <?php if (isset($dataArray['data']) && is_array($dataArray['data'])): ?>
        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                <th>#</th>
                <th>Name</th>
                <th>Address</th>
                <th>Contact No</th>
                <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($dataArray['data'] as $i => $row): ?>
                <tr>
                <td><?= $i+1 ?></td>
                <td><?= htmlspecialchars($row['fullname']) ?></td>
                <td><?= htmlspecialchars($row['address']) ?></td>
                <td><?= htmlspecialchars($row['contact_no']) ?></td>
                <td>
                    <!-- View button -->
                    <a href="show.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">
                    <i class="fa fa-eye"></i>
                    </a>
                    <!-- Edit button -->
                    <a href="update.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">
                    <i class="fa fa-pen"></i>
                    </a>
                    <!-- Delete button -->
                    <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                    onclick="return confirm('Delete this contact?');">
                    <i class="fa fa-trash"></i>
                    </a>
                </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
            <?php else: ?>
            <p>No records found.</p>
    <?php endif; ?>

    </body>
</html>