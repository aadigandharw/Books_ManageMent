<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Cards with Modal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, Helvetica, sans-serif;
        }

        body {
            background: #f5f7fa;
            padding: 30px;
            color: #333;
            line-height: 1.5;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
            font-size: 32px;
        }

        /* Alert Messages */
        .alert {
            padding: 15px 20px;
            margin-bottom: 20px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* ================= CARD ================= */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: 0.3s;
            border-top: 4px solid #667eea;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.12);
        }

        .card-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 60px;
        }

        .card-content {
            padding: 20px;
        }

        .card h3 {
            font-size: 20px;
            margin-bottom: 10px;
            color: #2c3e50;
        }

        .card p {
            color: #666;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .card button {
            width: 100%;
            padding: 14px;
            border: none;
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .card button:hover {
            background: linear-gradient(45deg, #5a6fd8, #6a4190);
            letter-spacing: 0.5px;
        }

        /* ================= MODAL ================= */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            justify-content: center;
            align-items: center;
            z-index: 9999;
            padding: 20px;
        }

        .modal-content {
            background: #fff;
            width: 100%;
            max-width: 800px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            animation: pop 0.3s ease;
            max-height: 90vh;
            overflow-y: auto;
        }

        @keyframes pop {
            from {
                transform: scale(0.9);
                opacity: 0
            }

            to {
                transform: scale(1);
                opacity: 1
            }
        }

        .modal-header {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: #fff;
            padding: 20px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h3 {
            font-size: 24px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
        }

        .close {
            cursor: pointer;
            font-size: 28px;
            line-height: 1;
            transition: transform 0.2s;
            background: none;
            border: none;
            color: white;
        }

        .close:hover {
            transform: scale(1.2);
        }

        .modal-body {
            padding: 25px;
        }

        /* ================= FORM STYLES ================= */
        form {
            font-size: 15px;
        }

        .form-section {
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #eee;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            color: #667eea;
        }

        .text-primary {
            color: #667eea !important;
        }

        .text-success {
            color: #27ae60 !important;
        }

        .text-danger {
            color: #e74c3c;
        }

        .mb-3 {
            margin-bottom: 20px !important;
        }

        .mb-4 {
            margin-bottom: 25px !important;
        }

        .mt-4 {
            margin-top: 25px !important;
        }

        .my-4 {
            margin-top: 25px !important;
            margin-bottom: 25px !important;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #444;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
            transition: border 0.3s;
            background-color: #fff;
        }

        .form-control:focus {
            border-color: #667eea;
            outline: none;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
            background-color: #fff;
            cursor: pointer;
        }

        .form-select:focus {
            border-color: #667eea;
            outline: none;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        textarea.form-control {
            min-height: 80px;
            resize: vertical;
        }

        .row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -10px;
        }

        .col-md-4,
        .col-md-6,
        .col-12 {
            padding: 0 10px;
            margin-bottom: 15px;
        }

        .col-md-4 {
            flex: 0 0 33.333333%;
            max-width: 33.333333%;
        }

        .col-md-6 {
            flex: 0 0 50%;
            max-width: 50%;
        }

        .col-12 {
            flex: 0 0 100%;
            max-width: 100%;
        }

        .g-3 {
            margin: 0 -10px;
        }

        .g-3>.col-md-4,
        .g-3>.col-md-6,
        .g-3>.col-12 {
            padding: 0 10px;
        }

        .btn {
            padding: 12px 28px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(45deg, #5a6fd8, #6a4190);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }

        .text-end {
            text-align: right;
        }

        .px-4 {
            padding-left: 25px !important;
            padding-right: 25px !important;
        }

        hr {
            border: none;
            border-top: 1px solid #eee;
            margin: 25px 0;
        }

        @media (max-width: 768px) {
            .col-md-4,
            .col-md-6 {
                flex: 0 0 100%;
                max-width: 100%;
            }
            
            .modal-content {
                max-height: 85vh;
            }
            
            .modal-body {
                padding: 20px;
            }
        }

        @media (max-width: 576px) {
            body {
                padding: 15px;
            }
            
            .cards {
                grid-template-columns: 1fr;
            }
            
            .modal-header {
                padding: 15px 20px;
            }
            
            .modal-header h3 {
                font-size: 20px;
            }
        }
    </style>
</head>

<body>
    <?php
    // Database connection
    require_once "db.php";

    // Initialize message variables
    $msg = "";
    $msg_type = "";

    // Handle form submission
    if (isset($_POST['save'])) {
        $title = trim($_POST['title']);
        $author = trim($_POST['author']);
        $quantity = (int)$_POST['quantity'];
        $category = trim($_POST['category']);
        $published_year = !empty($_POST['published_year']) ? (int)$_POST['published_year'] : null;
        $student_name = trim($_POST['student_name']);
        $roll_no = trim($_POST['roll_no']);
        $student_email = trim($_POST['student_email']);
        $student_phone = trim($_POST['student_phone']);
        $student_address = trim($_POST['student_address']);
        
        // Add issue_date and return_date
        $issue_date = !empty($_POST['issue_date']) ? $_POST['issue_date'] : date('Y-m-d');
        $return_date = !empty($_POST['return_date']) ? $_POST['return_date'] : null;

        if (!empty($title) && !empty($author) && !empty($student_name) && !empty($roll_no)) {
            $sql = "INSERT INTO books 
                    (title, author, quantity, category, published_year,
                     student_name, roll_no, student_email, student_phone, student_address,
                     issue_date, return_date)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param(
                "ssisssssssss",
                $title, $author, $quantity, $category, $published_year,
                $student_name, $roll_no, $student_email, $student_phone, $student_address,
                $issue_date, $return_date
            );

            if ($stmt->execute()) {
                $msg = "✅ Book Issued Successfully! Record saved in database.";
                $msg_type = "success";
            } else {
                $msg = "❌ Error: " . $stmt->error;
                $msg_type = "danger";
            }
            $stmt->close();
        } else {
            $msg = "❌ Please fill all required fields!";
            $msg_type = "danger";
        }
    }
    ?>

    <div class="container">
        <h1>📚 Book Gallery</h1>

        <?php if($msg): ?>
        <div class="alert alert-<?= $msg_type ?>">
            <i class="fas fa-<?= $msg_type == 'success' ? 'check-circle' : 'exclamation-triangle' ?>"></i>
            <?= $msg ?>
        </div>
        <?php endif; ?>

        <div class="cards">

            <!-- CARD 1 -->
            <div class="card">
                <div class="card-img">
                    <i class="fas fa-book"></i>
                </div>
                <div class="card-content">
                    <h3>The Great Novel</h3>
                    <p><strong>Author:</strong> John Smith</p>
                    <p><strong>Category:</strong> Fiction</p>
                    <p><strong>Available:</strong> 12 copies</p>
                </div>
                <button onclick="openModal('The Great Novel', 'John Smith', 'Fiction')">
                    <i class="fas fa-book-open"></i> Issue Book
                </button>
            </div>

            <!-- CARD 2 -->
            <div class="card">
                <div class="card-img">
                    <i class="fas fa-atom"></i>
                </div>
                <div class="card-content">
                    <h3>Science Today</h3>
                    <p><strong>Author:</strong> Dr. Emma Wilson</p>
                    <p><strong>Category:</strong> Science</p>
                    <p><strong>Available:</strong> 8 copies</p>
                </div>
                <button onclick="openModal('Science Today', 'Dr. Emma Wilson', 'Science')">
                    <i class="fas fa-book-open"></i> Issue Book
                </button>
            </div>

            <!-- CARD 3 -->
            <div class="card">
                <div class="card-img">
                    <i class="fas fa-landmark"></i>
                </div>
                <div class="card-content">
                    <h3>World History</h3>
                    <p><strong>Author:</strong> Robert Johnson</p>
                    <p><strong>Category:</strong> History</p>
                    <p><strong>Available:</strong> 15 copies</p>
                </div>
                <button onclick="openModal('World History', 'Robert Johnson', 'History')">
                    <i class="fas fa-book-open"></i> Issue Book
                </button>
            </div>

            <!-- CARD 4 -->
            <div class="card">
                <div class="card-img">
                    <i class="fas fa-laptop-code"></i>
                </div>
                <div class="card-content">
                    <h3>Web Development</h3>
                    <p><strong>Author:</strong> Sarah Davis</p>
                    <p><strong>Category:</strong> Technology</p>
                    <p><strong>Available:</strong> 5 copies</p>
                </div>
                <button onclick="openModal('Web Development', 'Sarah Davis', 'Technology')">
                    <i class="fas fa-book-open"></i> Issue Book
                </button>
            </div>

        </div>
    </div>

    <!-- ================= MODAL ================= -->
    <div class="modal" id="modal">
        <div class="modal-content">

            <div class="modal-header">
                <h3><i class="fas fa-book"></i> Issue Book</h3>
                <button class="close" onclick="closeModal()">×</button>
            </div>

            <div class="modal-body">
                <!-- Form submits to same page -->
                <form method="POST" action="" id="bookForm">

                    <!-- ================= BOOK INFORMATION ================= -->
                    <div class="form-section">
                        <h5 class="section-title text-primary">
                            <i class="fas fa-book"></i> Book Information
                        </h5>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Book Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="titleInput" name="title" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Author Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="authorInput" name="author" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Quantity</label>
                                <input type="number" class="form-control" name="quantity" min="0" value="1">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Category</label>
                                <select class="form-select" id="categoryInput" name="category">
                                    <option value="">Select Category</option>
                                    <option value="Fiction">Fiction</option>
                                    <option value="Non-Fiction">Non-Fiction</option>
                                    <option value="Science">Science</option>
                                    <option value="Technology">Technology</option>
                                    <option value="History">History</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Published Year</label>
                                <input type="number" class="form-control" name="published_year" min="1900" max="2025">
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- ================= STUDENT INFORMATION ================= -->
                    <div class="form-section">
                        <h5 class="section-title text-success">
                            <i class="fas fa-user"></i> Issue To Student
                        </h5>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Student Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="student_name" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Roll No <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="roll_no" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="student_email">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Phone</label>
                                <input type="text" class="form-control" name="student_phone">
                            </div>

                            <div class="col-12">
                                <label class="form-label">Address</label>
                                <textarea class="form-control" name="student_address" rows="2"></textarea>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- ================= ISSUE DATES ================= -->
                    <div class="form-section">
                        <h5 class="section-title" style="color: #e67e22;">
                            <i class="fas fa-calendar-alt"></i> Issue Dates
                        </h5>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Issue Date</label>
                                <input type="date" class="form-control" name="issue_date" 
                                       value="<?php echo date('Y-m-d'); ?>">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Return Date</label>
                                <input type="date" class="form-control" name="return_date">
                            </div>
                        </div>
                    </div>

                    <div class="text-end mt-4">
                        <button type="submit" name="save" class="btn btn-primary px-4">
                            <i class="fas fa-save"></i> Save Book Issue
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>

    <script>
        const modal = document.getElementById("modal");
        const bookTitleInput = document.getElementById("titleInput");
        const authorInput = document.getElementById("authorInput");
        const categoryInput = document.getElementById("categoryInput");

        function openModal(bookTitle, author, category) {
            modal.style.display = "flex";
            
            // Set the book data
            bookTitleInput.value = bookTitle;
            authorInput.value = author;
            
            // Set category
            for(let option of categoryInput.options) {
                if(option.value === category) {
                    option.selected = true;
                    break;
                }
            }
            
            // Set today's date as default issue date
            const today = new Date().toISOString().split('T')[0];
            document.querySelector('input[name="issue_date"]').value = today;
            
            // Focus on student name
            document.querySelector('input[name="student_name"]').focus();
        }

        function closeModal() {
            modal.style.display = "none";
            document.getElementById("bookForm").reset();
            
            // Reset issue date to today
            const today = new Date().toISOString().split('T')[0];
            document.querySelector('input[name="issue_date"]').value = today;
        }

        window.onclick = function(e) {
            if (e.target === modal) {
                closeModal();
            }
        }

        // Close modal with Escape key
        document.addEventListener("keydown", function(e) {
            if (e.key === "Escape" && modal.style.display === "flex") {
                closeModal();
            }
        });

        // Auto close alert after 5 seconds
        setTimeout(function() {
            const alert = document.querySelector('.alert');
            if(alert) {
                alert.style.display = 'none';
            }
        }, 5000);

        // Set min date for return date to issue date
        document.querySelector('input[name="issue_date"]').addEventListener('change', function() {
            const issueDate = this.value;
            const returnDateInput = document.querySelector('input[name="return_date"]');
            returnDateInput.min = issueDate;
        });
    </script>

</body>
</html>