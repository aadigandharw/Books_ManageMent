<?php
// Database Connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "library_db";

$conn = mysqli_connect($host, $user, $pass, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Handle Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = mysqli_real_escape_string($conn, $_POST['user_id']);
    $book_id = mysqli_real_escape_string($conn, $_POST['book_id']);
    $issue_date = mysqli_real_escape_string($conn, $_POST['issue_date']);
    $return_date = !empty($_POST['return_date']) ? mysqli_real_escape_string($conn, $_POST['return_date']) : NULL;
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $sql = "INSERT INTO book_issue (user_id, book_id, issue_date, return_date, status) 
            VALUES ('$user_id', '$book_id', '$issue_date', '$return_date', '$status')";
    
    mysqli_query($conn, $sql);
}

// Fetch all records
$sql = "SELECT * FROM book_issue ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Book Issue/Return System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
            padding: 20px;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid #4a6fa5;
        }
        
        .header h1 {
            color: #2c3e50;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .header p {
            color: #7f8c8d;
            font-size: 1.1rem;
        }
        
        .system-container {
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 30px;
            margin-bottom: 40px;
        }
        
        @media (max-width: 900px) {
            .system-container {
                grid-template-columns: 1fr;
            }
        }
        
        .form-section, .table-section {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            border: 1px solid #e1e5eb;
        }
        
        .section-title {
            color: #2c3e50;
            font-size: 1.5rem;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #4a6fa5;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #34495e;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
            transition: border 0.3s;
        }
        
        .form-control:focus {
            border-color: #4a6fa5;
            outline: none;
            box-shadow: 0 0 0 3px rgba(74, 111, 165, 0.1);
        }
        
        .btn-submit {
            background-color: #4a6fa5;
            color: white;
            border: none;
            padding: 14px 25px;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            width: 100%;
            transition: background-color 0.3s;
        }
        
        .btn-submit:hover {
            background-color: #3a5a8a;
        }
        
        .table-container {
            overflow-x: auto;
            border-radius: 8px;
            border: 1px solid #e1e5eb;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }
        
        .data-table thead {
            background-color: #4a6fa5;
            color: white;
        }
        
        .data-table th {
            padding: 15px 12px;
            text-align: left;
            font-weight: 600;
            font-size: 16px;
        }
        
        .data-table tbody tr {
            border-bottom: 1px solid #eee;
            transition: background-color 0.2s;
        }
        
        .data-table tbody tr:nth-child(even) {
            background-color: #f9fafc;
        }
        
        .data-table tbody tr:hover {
            background-color: #f0f5ff;
        }
        
        .data-table td {
            padding: 12px;
            color: #555;
        }
        
        .status-issued {
            background-color: #ffeaa7;
            color: #d35400;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            display: inline-block;
        }
        
        .status-returned {
            background-color: #a8e6cf;
            color: #27ae60;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            display: inline-block;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #7f8c8d;
        }
        
        .empty-state i {
            font-size: 48px;
            margin-bottom: 15px;
            color: #bdc3c7;
        }
        
        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            color: #95a5a6;
            font-size: 14px;
        }
        
        .success-message {
            background-color: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
            display: none;
        }
        
        .show-message {
            display: block;
            animation: fadeIn 0.5s;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📚 Library Book Issue/Return System</h1>
            <p>Manage book borrowing and returns in one place</p>
        </div>
        
        <?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
        <div class="success-message show-message" id="successMessage">
            ✅ Record added successfully! The table below has been updated.
        </div>
        <?php endif; ?>
        
        <div class="system-container">
            <!-- Form Section -->
            <div class="form-section">
                <h2 class="section-title">➕ Add New Record</h2>
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="user_id">User ID</label>
                        <input type="number" id="user_id" name="user_id" class="form-control" required min="1">
                    </div>
                    
                    <div class="form-group">
                        <label for="book_id">Book ID</label>
                        <input type="number" id="book_id" name="book_id" class="form-control" required min="1">
                    </div>
                    
                    <div class="form-group">
                        <label for="issue_date">Issue Date</label>
                        <input type="date" id="issue_date" name="issue_date" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="return_date">Return Date (Optional)</label>
                        <input type="date" id="return_date" name="return_date" class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status" class="form-control" required>
                            <option value="issued">Issued</option>
                            <option value="returned">Returned</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn-submit">Add Record</button>
                </form>
            </div>
            
            <!-- Table Section -->
            <div class="table-section">
                <h2 class="section-title">📋 All Records</h2>
                <div class="table-container">
                    <?php if (mysqli_num_rows($result) > 0): ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>User ID</th>
                                <th>Book ID</th>
                                <th>Issue Date</th>
                                <th>Return Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo $row['user_id']; ?></td>
                                <td><?php echo $row['book_id']; ?></td>
                                <td><?php echo date('d M Y', strtotime($row['issue_date'])); ?></td>
                                <td><?php echo $row['return_date'] ? date('d M Y', strtotime($row['return_date'])) : 'Not Returned'; ?></td>
                                <td>
                                    <span class="status-<?php echo $row['status']; ?>">
                                        <?php echo ucfirst($row['status']); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                    <?php else: ?>
                    <div class="empty-state">
                        <div>📭</div>
                        <h3>No Records Found</h3>
                        <p>Add your first book issue record using the form on the left.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="footer">
            <p>Library Management System • Total Records: <?php echo mysqli_num_rows($result); ?></p>
        </div>
    </div>
    
    <script>
        // Set today's date as default for issue date
        document.getElementById('issue_date').valueAsDate = new Date();
        
        // Hide success message after 5 seconds
        setTimeout(function() {
            var message = document.getElementById('successMessage');
            if (message) {
                message.classList.remove('show-message');
            }
        }, 5000);
        
        // Auto-hide return date if status is "issued"
        document.getElementById('status').addEventListener('change', function() {
            var returnDateField = document.getElementById('return_date');
            if (this.value === 'issued') {
                returnDateField.value = '';
            } else if (this.value === 'returned' && !returnDateField.value) {
                // Set today's date if status changed to returned and no return date set
                returnDateField.valueAsDate = new Date();
            }
        });
        
        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            var issueDate = new Date(document.getElementById('issue_date').value);
            var returnDate = document.getElementById('return_date').value;
            
            if (returnDate) {
                var returnDateObj = new Date(returnDate);
                if (returnDateObj < issueDate) {
                    alert('Return date cannot be earlier than issue date!');
                    e.preventDefault();
                }
            }
        });
    </script>
    
    <?php mysqli_close($conn); ?>
</body>
</html>