<?php
session_start();
require_once 'classes/Database.php';

// Ensure only Admins can access
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'Admin') {
    die("Access Denied. Admins only.");
}

$db = Database::getInstance()->getConnection();
$searchResults = [];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["search_term"])) {
    $searchTerm = "%" . $_POST["search_term"] . "%";
    
    $stmt = $db->prepare("SELECT ID, Name, Email, Phone, Type FROM users WHERE Name LIKE ? OR Email LIKE ?");
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $searchResults[] = $row;
    }
    
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Search Users - CityEVChargers</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        :root {
            --primary-color: #2563eb;
            --success-color: #059669;
            --danger-color: #dc2626;
            --warning-color: #d97706;
            --info-color: #0284c7;
        }

        body {
            background-color: #f3f4f6;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            min-height: 100vh;
        }

        .page-title {
            color: #1f2937;
            font-weight: 600;
            margin-bottom: 2rem;
            position: relative;
            padding-bottom: 0.5rem;
        }

        .page-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 3px;
            background-color: var(--primary-color);
            border-radius: 3px;
        }

        .section-title {
            color: #1f2937;
            font-weight: 600;
            margin-bottom: 1.5rem;
            font-size: 1.25rem;
        }

        .content-card {
            background: white;
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .form-control {
            border-radius: 8px;
            padding: 12px;
            border: 1px solid #e5e7eb;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .form-label {
            font-weight: 500;
            color: #4b5563;
            margin-bottom: 0.5rem;
        }

        .btn {
            border-radius: 8px;
            padding: 12px 20px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.2s;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border: none;
            min-width: 120px;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .table {
            margin-bottom: 1.5rem;
        }

        .table thead th {
            background-color: #f8fafc;
            border-bottom: 2px solid #e5e7eb;
            color: #4b5563;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.875rem;
            letter-spacing: 0.05em;
            padding: 1rem;
        }

        .table tbody td {
            padding: 1rem;
            color: #1f2937;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: middle;
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        .user-type {
            font-weight: 500;
            padding: 0.25rem 0.75rem;
            border-radius: 6px;
            font-size: 0.875rem;
        }

        .user-type-admin {
            background-color: #fef3c7;
            color: #92400e;
        }

        .user-type-user {
            background-color: #e0f2fe;
            color: #075985;
        }

        .no-results {
            background-color: #fee2e2;
            color: #991b1b;
            padding: 1rem;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .search-form {
            display: flex;
            gap: 1rem;
            align-items: flex-end;
        }

        .search-input {
            flex: 1;
        }

        .user-email {
            color: #4b5563;
            font-family: monospace;
        }

        .user-phone {
            color: #6b7280;
            font-family: monospace;
        }

        .button-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1.5rem;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <h2 class="page-title">Search Users</h2>

        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="content-card">
                    <form method="POST" class="search-form mb-4">
                        <div class="search-input">
                            <label class="form-label">Enter Name or Email</label>
                            <input type="text" name="search_term" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Search</button>
                    </form>

                    <?php if (!empty($searchResults)): ?>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Type</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($searchResults as $row): ?>
                                    <tr>
                                        <td><?= $row['ID'] ?></td>
                                        <td class="fw-medium"><?= htmlspecialchars($row['Name']) ?></td>
                                        <td class="user-email"><?= htmlspecialchars($row['Email']) ?></td>
                                        <td class="user-phone"><?= htmlspecialchars($row['Phone']) ?></td>
                                        <td>
                                            <span class="user-type <?= $row['Type'] === 'Admin' ? 'user-type-admin' : 'user-type-user' ?>">
                                                <?= $row['Type'] ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php elseif ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
                        <div class="no-results">
                            No users found matching your search criteria.
                        </div>
                    <?php endif; ?>

                    <div class="button-container">
                        <a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
