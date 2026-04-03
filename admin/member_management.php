<?php

include("../config/config.php");

// ===== 删除用户 =====
if (isset($_GET['delete'])) {
    $userId = $_GET['delete'];

    $stmt = $pdo->prepare("DELETE FROM Users WHERE UserId = ?");
    $stmt->execute([$userId]);

    header("Location: member_management.php");
    exit();
}

// ===== 搜索功能 =====
$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
}

// ===== 查询用户 =====
$sql = "
SELECT 
    u.UserId,
    u.Email,
    u.IsActive,
    u.CreatedDate,

    up.FirstName,
    up.LastName,
    up.PhoneNumber,

    ad.AddressLine1,
    ad.City,
    ad.State,
    ad.Postcode

FROM Users u
LEFT JOIN UserProfile up ON u.UserId = up.UserId
LEFT JOIN Addresses ad ON u.UserId = ad.UserId

WHERE u.Email LIKE :search
ORDER BY u.CreatedDate DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    'search' => "%$search%"
]);

$users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Member Management</title>
    <style>
        body {
            font-family: Arial;
            background: #f0f8ff;
            margin: 0;
            padding: 20px;
        }

        h2 {
            color: #333;
        }

        .container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        input[type="text"] {
            padding: 8px;
            width: 250px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            padding: 8px 12px;
            background: #4da6ff;
            border: none;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #3399ff;
        }

        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }

        th, td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #4da6ff;
            color: white;
        }

        tr:hover {
            background: #f2f2f2;
        }

        .delete-btn {
            background: red;
            padding: 5px 10px;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }

        .status-active {
            color: green;
            font-weight: bold;
        }

        .status-inactive {
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="container">
    <h2>Member Management</h2>

    <!-- 搜索 -->
    <form method="GET">
        <input type="text" name="search" placeholder="Search by email..." value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit">Search</button>
    </form>

    <!-- 表格 -->
    <table>
        <tr>
            <th>Email</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Status</th>
            <th>Created</th>
            <th>Action</th>
        </tr>

        <?php foreach ($users as $user): ?>
        <tr>
            <td><?php echo htmlspecialchars($user['Email']); ?></td>

            <td>
                <?php 
                echo htmlspecialchars($user['FirstName'] . " " . $user['LastName']); 
                ?>
            </td>

            <td><?php echo htmlspecialchars($user['PhoneNumber']); ?></td>

            <td>
                <?php
                echo htmlspecialchars(
                    $user['AddressLine1'] . ", " .
                    $user['City'] . ", " .
                    $user['State'] . " " .
                    $user['Postcode']
                );
                ?>
            </td>

            <td>
                <?php if ($user['IsActive']): ?>
                    <span class="status-active">Active</span>
                <?php else: ?>
                    <span class="status-inactive">Inactive</span>
                <?php endif; ?>
            </td>

            <td><?php echo $user['CreatedDate']; ?></td>

            <td>
                <a class="delete-btn" href="?delete=<?php echo $user['UserId']; ?>" 
                   onclick="return confirm('Delete this user?')">
                   Delete
                </a>
            </td>
        </tr>
        <?php endforeach; ?>

    </table>
</div>

</body>
</html>