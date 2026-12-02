<?php
require 'db.php';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt =$conn->prepare("DELETE FROM items WHERE id = ?");
    $stmt->bind_param("i", $id);$stmt->execute();
    header("Location: index.php");
    exit();
}

$result =$conn->query("SELECT * FROM items ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple PHP CRUD</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f1f5f9;
            color: #1e293b;
            margin: 0;
            padding: 40px 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: #ffffff;
            padding: 28px 32px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
        }
        .header-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 22px;
            padding-bottom: 14px;
            border-bottom: 1px solid #e2e8f0;
        }
        h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
            color: #0f172a;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: 8px;
        }
        th, td {
            padding: 13px 15px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        th {
            background-color: #f8fafc;
            color: #475569;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        tr:hover td {
            background-color: #f8fafc;
        }
        .empty-row {
            text-align: center;
            color: #64748b;
            padding: 28px;
        }
        .actions {
            display: flex;
            gap: 8px;
        }
        .btn {
            display: inline-block;
            padding: 8px 14px;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            border-radius: 6px;
            transition: all 0.2s ease;
        }
        .btn-add {
            background-color: #16a34a;
            color: #ffffff;
        }
        .btn-add:hover {
            background-color: #15803d;
        }
        .btn-edit {
            background-color: #facc15;
            color: #0f172a;
            padding: 6px 12px;
            font-size: 13px;
        }
        .btn-edit:hover {
            background-color: #eab308;
        }
        .btn-del {
            background-color: #ef4444;
            color: #ffffff;
            padding: 6px 12px;
            font-size: 13px;
        }
        .btn-del:hover {
            background-color: #dc2626;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header-bar">
            <h2>Item List</h2>
            <a href="create.php" class="btn btn-add">+ Add New Item</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result &&$result->num_rows > 0): ?>
                    <?php while ($row =$result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><strong><?= htmlspecialchars($row['name']) ?></strong></td>
                        <td><?= htmlspecialchars($row['description']) ?></td>
                        <td>
                            <div class="actions">
                                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-edit">Edit</a>
                                <a href="index.php?delete=<?= $row['id'] ?>" class="btn btn-del" onclick="return confirm('Delete this item?');">Delete</a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="empty-row">No items yet. Click "+ Add New Item" to create one.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>
</html>