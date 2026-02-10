<?php
// issue_books.php - Complete Combined Solution
// Book Cards + Modal Form + Backend + Table

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if db.php exists
if (!file_exists('db.php')) {
    die("Error: db.php file not found!");
}

require_once "db.php";

// Check connection
if (!isset($conn)) {
    die("Error: Database connection not established!");
}

/* ================= INITIALIZE MESSAGES ================= */
$msg = "";
$msg_type = "success";

/* ================= DELETE OPERATION ================= */
if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    if ($id > 0) {
        $stmt = $conn->prepare("DELETE FROM books WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                $msg = "✅ Book Deleted Successfully!";
                $msg_type = "success";
            } else {
                $msg = "❌ Failed to delete book!";
                $msg_type = "danger";
            }
            $stmt->close();
        }
    }
}

/* ================= ADD / UPDATE OPERATION ================= */
if (isset($_POST['save'])) {
    
    $id = isset($_POST['id']) ? trim($_POST['id']) : "";
    $title = isset($_POST['title']) ? trim($_POST['title']) : "";
    $author = isset($_POST['author']) ? trim($_POST['author']) : "";
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0;
    $category = isset($_POST['category']) ? trim($_POST['category']) : "";
    $published_year = isset($_POST['published_year']) && $_POST['published_year'] != "" ? (int)$_POST['published_year'] : null;
    $student_name = isset($_POST['student_name']) ? trim($_POST['student_name']) : "";
    $roll_no = isset($_POST['roll_no']) ? trim($_POST['roll_no']) : "";
    $student_email = isset($_POST['student_email']) ? trim($_POST['student_email']) : "";
    $student_phone = isset($_POST['student_phone']) ? trim($_POST['student_phone']) : "";
    $student_address = isset($_POST['student_address']) ? trim($_POST['student_address']) : "";

    if (empty($title) || empty($author)) {
        $msg = "❌ Title and Author are required!";
        $msg_type = "danger";
    } else {
        try {
            if ($id == "" || $id == "0") {
                // ADD NEW RECORD
                $sql = "INSERT INTO books 
                        (title, author, quantity, category, published_year,
                         student_name, roll_no, student_email, student_phone, student_address)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

                $stmt = $conn->prepare($sql);
                $stmt->bind_param(
                    "ssisssssss",
                    $title, $author, $quantity, $category, $published_year,
                    $student_name, $roll_no, $student_email, $student_phone, $student_address
                );

                if ($stmt->execute()) {
                    $msg = "✅ Book Issued Successfully!";
                    $msg_type = "success";
                    $_POST = array();
                } else {
                    throw new Exception($stmt->error);
                }
            } else {
                // UPDATE EXISTING RECORD
                $id = (int)$id;
                $sql = "UPDATE books SET 
                        title=?, author=?, quantity=?, category=?, published_year=?,
                        student_name=?, roll_no=?, student_email=?, student_phone=?, student_address=?
                        WHERE id=?";

                $stmt = $conn->prepare($sql);
                $stmt->bind_param(
                    "ssisssssssi",
                    $title, $author, $quantity, $category, $published_year,
                    $student_name, $roll_no, $student_email, $student_phone, $student_address, $id
                );

                if ($stmt->execute()) {
                    $msg = "✅ Book Updated Successfully!";
                    $msg_type = "success";
                    $_GET = array();
                } else {
                    throw new Exception($stmt->error);
                }
            }
            $stmt->close();
        } catch (Exception $e) {
            $msg = "❌ Error: " . $e->getMessage();
            $msg_type = "danger";
        }
    }
}

/* ================= FETCH FOR EDIT ================= */
$edit = null;
if (isset($_GET['edit']) && !empty($_GET['edit']) && !isset($_GET['delete'])) {
    $id = (int)$_GET['edit'];
    if ($id > 0) {
        $stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $edit = $result->fetch_assoc();
            $stmt->close();
            
            if (!$edit) {
                $msg = "⚠️ Book not found!";
                $msg_type = "warning";
            }
        }
    }
}

/* ================= FETCH ALL BOOKS & CALCULATE STATS ================= */
$books_query = $conn->query("SELECT * FROM books ORDER BY id DESC");
if (!$books_query) {
    die("Query failed: " . $conn->error);
}

$total_books = $books_query->num_rows;
$total_quantity = 0;
$issued_books = 0;
$categories = [];
$books_data = [];

while($row = $books_query->fetch_assoc()) {
    $books_data[] = $row;
    $total_quantity += (int)$row['quantity'];
    if (!empty($row['student_name'])) {
        $issued_books++;
    }
    if (!empty($row['category']) && !in_array($row['category'], $categories)) {
        $categories[] = $row['category'];
    }
}
$total_categories = count($categories);
$available_books = $total_books - $issued_books;
?>

<!-- CSS Styles -->
<style>
.issue-books-container {
    animation: fadeIn 0.5s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.issue-stat-card {
    border: none;
    border-radius: 15px;
    padding: 1.5rem;
    transition: all 0.3s ease;
    background: white;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    height: 100%;
    margin-bottom: 1rem;
}

.issue-stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.issue-stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
}

.issue-stat-card.primary .issue-stat-icon { 
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
}

.issue-stat-card.success .issue-stat-icon { 
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); 
}

.issue-stat-card.danger .issue-stat-icon { 
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); 
}

.issue-stat-card.info .issue-stat-icon { 
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); 
}

.issue-form-card, .issue-table-card {
    border: none;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    background: white;
    margin-bottom: 2rem;
}

.issue-form-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 1.5rem;
    font-weight: 600;
    font-size: 1.1rem;
}

.issue-form-header.edit-mode {
    background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
}

.issue-table-header {
    background: linear-gradient(135deg, #2d3436 0%, #000000 100%);
    color: white;
    padding: 1.5rem;
    font-weight: 600;
}

.issue-btn-gradient {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 10px;
    font-weight: 600;
    transition: all 0.3s;
}

.issue-btn-gradient:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    color: white;
}

.issue-custom-table thead th {
    background: #f8f9fa;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.85rem;
    letter-spacing: 0.5px;
    padding: 1rem;
    border: none;
    color: #2d3436;
}

.issue-custom-table tbody td {
    padding: 1rem;
    vertical-align: middle;
    border-color: #f0f0f0;
}

.issue-alert-custom {
    border-radius: 12px;
    border: none;  
    padding: 1rem 1.5rem;
    font-weight: 500;
}

/* ================= BOOK CARDS CSS ================= */
.book-gallery-section {
    margin-bottom: 2rem;
}

.book-gallery-title {
    text-align: center;
    margin-bottom: 25px;
    color: #2c3e50;
    font-size: 26px;
    font-weight: 600;
}

.book-cards-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.book-card {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    transition: 0.3s;
    border-top: 4px solid #667eea;
}

.book-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(0, 0, 0, 0.12);
}

.book-card-img {
    width: 100%;
    height: 150px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 50px;
}

.book-card-content {
    padding: 15px;
}

.book-card-content h4 {
    font-size: 17px;
    margin-bottom: 8px;
    color: #2c3e50;
}

.book-card-content p {
    color: #666;
    font-size: 13px;
    margin-bottom: 4px;
}

.book-card .card-issue-btn {
    width: 100%;
    padding: 12px;
    border: none;
    background: linear-gradient(45deg, #667eea, #764ba2);
    color: #fff;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
}

.book-card .card-issue-btn:hover {
    background: linear-gradient(45deg, #5a6fd8, #6a4190);
    letter-spacing: 0.5px;
}

/* ================= MODAL CSS ================= */
.issue-modal {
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

.issue-modal-content {
    background: #fff;
    width: 100%;
    max-width: 800px;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
    animation: modalPop 0.3s ease;
    max-height: 90vh;
    overflow-y: auto;
}

@keyframes modalPop {
    from { transform: scale(0.9); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}

.issue-modal-header {
    background: linear-gradient(45deg, #667eea, #764ba2);
    color: #fff;
    padding: 20px 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.issue-modal-header h3 {
    font-size: 22px;
    font-weight: 600;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.issue-modal-close {
    cursor: pointer;
    font-size: 28px;
    line-height: 1;
    transition: transform 0.2s;
    background: none;
    border: none;
    color: white;
}

.issue-modal-close:hover {
    transform: scale(1.2);
}

.issue-modal-body {
    padding: 25px;
}

.modal-section-title {
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 15px;
    padding-bottom: 8px;
    border-bottom: 2px solid #eee;
    color: #2c3e50;
    display: flex;
    align-items: center;
    gap: 8px;
}

.modal-section-title i {
    color: #667eea;
}

.modal-section-title.success-title i {
    color: #27ae60;
}

.modal-divider {
    border: none;
    border-top: 1px solid #eee;
    margin: 20px 0;
}

@media (max-width: 768px) {
    .issue-modal-content {
        max-height: 85vh;
    }
    
    .issue-modal-body {
        padding: 15px;
    }
    
    .book-cards-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="issue-books-container">
    
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
            <div class="issue-stat-card primary">
                <div class="d-flex align-items-center">
                    <div class="issue-stat-icon">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="ms-3">
                        <h3 class="mb-0"><?= $total_books ?></h3>
                        <p class="text-muted mb-0 small">Total Books</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
            <div class="issue-stat-card success">
                <div class="d-flex align-items-center">
                    <div class="issue-stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="ms-3">
                        <h3 class="mb-0"><?= $available_books ?></h3>
                        <p class="text-muted mb-0 small">Available</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
            <div class="issue-stat-card danger">
                <div class="d-flex align-items-center">
                    <div class="issue-stat-icon">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <div class="ms-3">
                        <h3 class="mb-0"><?= $issued_books ?></h3>
                        <p class="text-muted mb-0 small">Issued Books</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
            <div class="issue-stat-card info">
                <div class="d-flex align-items-center">
                    <div class="issue-stat-icon">
                        <i class="fas fa-tags"></i>
                    </div>
                    <div class="ms-3">
                        <h3 class="mb-0"><?= $total_categories ?></h3>
                        <p class="text-muted mb-0 small">Categories</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    <?php if($msg): ?>
    <div class="alert alert-<?= $msg_type ?> issue-alert-custom alert-dismissible fade show" role="alert">
        <i class="fas fa-<?= $msg_type == 'success' ? 'check-circle' : 'exclamation-triangle' ?> me-2"></i>
        <?= $msg ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

   

    <!-- Edit Form Section (only shows when editing) -->
    <?php if($edit): ?>
    <div class="issue-form-card">
        <div class="issue-form-header edit-mode">
            <i class="fas fa-edit me-2"></i>
            Edit Book Record (ID: #<?= $edit['id'] ?>)
        </div>

        <div class="card-body p-4">
            <form method="POST" action="dashboard.php?page=issue">
                <input type="hidden" name="id" value="<?= $edit['id'] ?>">

                <div class="mb-4">
                    <h5 class="text-primary mb-3">
                        <i class="fas fa-book me-2"></i>Book Information
                    </h5>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Book Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="title" 
                                   value="<?= htmlspecialchars($edit['title'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Author Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="author" 
                                   value="<?= htmlspecialchars($edit['author'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Quantity</label>
                            <input type="number" class="form-control" name="quantity" 
                                   value="<?= $edit['quantity'] ?? '1' ?>" min="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Category</label>
                            <select class="form-select" name="category">
                                <option value="">Select</option>
                                <?php 
                                $cats = ['Fiction', 'Non-Fiction', 'Science', 'Technology', 'History', 'Other'];
                                foreach($cats as $cat): 
                                ?>
                                <option value="<?= $cat ?>" <?= ($edit['category'] ?? '') == $cat ? 'selected' : '' ?>><?= $cat ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Published Year</label>
                            <input type="number" class="form-control" name="published_year" 
                                   value="<?= $edit['published_year'] ?? '' ?>" min="1900" max="<?= date('Y') ?>">
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <h5 class="text-success mb-3">
                        <i class="fas fa-user me-2"></i>Student Information
                    </h5>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Student Name</label>
                            <input type="text" class="form-control" name="student_name" 
                                   value="<?= htmlspecialchars($edit['student_name'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Roll Number</label>
                            <input type="text" class="form-control" name="roll_no" 
                                   value="<?= htmlspecialchars($edit['roll_no'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="student_email" 
                                   value="<?= htmlspecialchars($edit['student_email'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="tel" class="form-control" name="student_phone" 
                                   value="<?= htmlspecialchars($edit['student_phone'] ?? '') ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" name="student_address" rows="2"><?= htmlspecialchars($edit['student_address'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="dashboard.php?page=issue" class="btn btn-secondary">
                        <i class="fas fa-times me-1"></i> Cancel
                    </a>
                    <button type="submit" name="save" class="btn issue-btn-gradient">
                        <i class="fas fa-check me-1"></i> Update Book
                    </button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <!-- Table Section -->
    <!-- Table Section -->
<div class="issue-table-card">
    <div class="issue-table-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <span>
                <i class="fas fa-database me-2"></i>
                Books & Issue Records
            </span>
            <div>
                <span class="badge bg-light text-dark me-2">
                    <i class="fas fa-list"></i> <?= count($books_data) ?> Records
                </span>
                <span class="badge bg-success">
                    <i class="fas fa-check"></i> <?= $available_books ?> Available
                </span>
                <span class="badge bg-danger">
                    <i class="fas fa-user"></i> <?= $issued_books ?> Issued
                </span>
            </div>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table issue-custom-table mb-0">
                <thead>
                    <tr>
                        <th width="60">ID</th>
                        <th>Book Details</th>
                        <th width="80">Qty</th>
                        <th>Category</th>
                        <th width="100">Year</th>
                        <th>Issue Status</th>
                        <th>Issue Date</th>
                        <th>Return Date</th>
                        <th>Contact</th>
                        <th width="180" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($books_data) > 0): ?>
                        <?php foreach($books_data as $b): ?>
                        <tr>
                            <td>
                                <span class="badge bg-dark">#<?= str_pad($b['id'], 3, '0', STR_PAD_LEFT) ?></span>
                            </td>
                            <td>
                                <div>
                                    <strong class="text-dark"><?= htmlspecialchars($b['title'] ?: 'Untitled') ?></strong><br>
                                    <small class="text-muted">
                                        <i class="fas fa-pen"></i> <?= htmlspecialchars($b['author'] ?: 'Unknown') ?>
                                    </small>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-<?= $b['quantity'] > 5 ? 'success' : ($b['quantity'] > 0 ? 'warning' : 'danger') ?>">
                                    <?= $b['quantity'] ?: '0' ?>
                                </span>
                            </td>
                            <td>
                                <?php if($b['category']): ?>
                                    <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary">
                                        <?= htmlspecialchars($b['category']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?= $b['published_year'] ?: '<span class="text-muted">-</span>' ?>
                            </td>
                            <td>
                                <?php if($b['student_name']): ?>
                                    <div>
                                        <span class="badge bg-success bg-opacity-10 text-success mb-1">
                                            <i class="fas fa-check-circle"></i> Issued
                                        </span><br>
                                        <strong><?= htmlspecialchars($b['student_name']) ?></strong><br>
                                        <small class="text-muted">Roll: <?= htmlspecialchars($b['roll_no'] ?: 'N/A') ?></small>
                                    </div>
                                <?php else: ?>
                                    <span class="badge bg-warning bg-opacity-10 text-warning">
                                        <i class="fas fa-bookmark"></i> Available
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if(!empty($b['issue_date'])): ?>
                                    <span class="text-primary">
                                        <i class="fas fa-calendar-day"></i> 
                                        <?= date('d/m/Y', strtotime($b['issue_date'])) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if(!empty($b['return_date'])): ?>
                                    <span class="text-success">
                                        <i class="fas fa-calendar-check"></i> 
                                        <?= date('d/m/Y', strtotime($b['return_date'])) ?>
                                    </span>
                                <?php elseif(!empty($b['student_name'])): ?>
                                    <span class="text-danger">
                                        <i class="fas fa-calendar-times"></i> Not Returned
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($b['student_email'] || $b['student_phone']): ?>
                                    <small>
                                        <?php if($b['student_email']): ?>
                                            <div class="text-truncate" style="max-width: 120px;">
                                                <i class="fas fa-envelope text-primary"></i> 
                                                <?= htmlspecialchars($b['student_email']) ?>
                                            </div>
                                        <?php endif; ?>
                                        <?php if($b['student_phone']): ?>
                                            <div>
                                                <i class="fas fa-phone text-success"></i> 
                                                <?= htmlspecialchars($b['student_phone']) ?>
                                            </div>
                                        <?php endif; ?>
                                    </small>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="dashboard.php?page=issue&edit=<?= $b['id'] ?>" 
                                       class="btn btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <button type="button" class="btn btn-danger"
                                            onclick="confirmDelete(<?= $b['id'] ?>, '<?= addslashes(htmlspecialchars($b['title'])) ?>')"
                                            title="Delete">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="10" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-inbox" style="font-size: 3rem;"></i>
                                    <h5 class="mt-3">No Books Found</h5>
                                    <p>Click on any book card above to issue a book.</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- ================= ISSUE BOOK MODAL ================= -->
<div class="issue-modal" id="issueModal">
    <div class="issue-modal-content">
        <div class="issue-modal-header">
            <h3><i class="fas fa-book"></i> Issue Book</h3>
            <button class="issue-modal-close" onclick="closeIssueModal()">×</button>
        </div>

        <div class="issue-modal-body">
            <!-- Form submits to same page -->
            <form method="POST" action="dashboard.php?page=issue" id="modalIssueForm">
                <input type="hidden" name="id" value="">

                <!-- Book Information -->
                <div class="mb-4">
                    <h5 class="modal-section-title">
                        <i class="fas fa-book"></i> Book Information
                    </h5>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Book Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="modalBookTitle" name="title" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Author Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="modalBookAuthor" name="author" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Quantity</label>
                            <input type="number" class="form-control" name="quantity" min="0" value="1">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Category</label>
                            <select class="form-select" id="modalBookCategory" name="category">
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

                <hr class="modal-divider">

                <!-- Student Information -->
                <div class="mb-4">
                    <h5 class="modal-section-title success-title">
                        <i class="fas fa-user"></i> Issue To Student
                    </h5>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Student Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="student_name" id="modalStudentName" required>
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

                <div class="text-end mt-4">
                    <button type="button" class="btn btn-secondary me-2" onclick="closeIssueModal()">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                    <button type="submit" name="save" class="btn issue-btn-gradient">
                        <i class="fas fa-save"></i> Save Book Issue
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const issueModal = document.getElementById("issueModal");

// Open Modal with Book Data
function openIssueModal(title, author, category) {
    issueModal.style.display = "flex";
    
    // Set the book data in form
    document.getElementById("modalBookTitle").value = title;
    document.getElementById("modalBookAuthor").value = author;
    
    // Set category dropdown
    const categorySelect = document.getElementById("modalBookCategory");
    for(let option of categorySelect.options) {
        if(option.value === category) {
            option.selected = true;
            break;
        }
    }
    
    // Focus on student name field
    setTimeout(() => {
        document.getElementById("modalStudentName").focus();
    }, 100);
}

// Close Modal
function closeIssueModal() {
    issueModal.style.display = "none";
    document.getElementById("modalIssueForm").reset();
}

// Close modal on outside click
window.addEventListener('click', function(e) {
    if (e.target === issueModal) {
        closeIssueModal();
    }
});

// Close modal with Escape key
document.addEventListener("keydown", function(e) {
    if (e.key === "Escape" && issueModal.style.display === "flex") {
        closeIssueModal();
    }
});

// Delete confirmation
function confirmDelete(id, title) {
    if(confirm('Are you sure you want to delete "' + title + '"?')) {
        window.location.href = 'dashboard.php?page=issue&delete=' + id;
    }
}

// Auto-hide alerts after 5 seconds
setTimeout(function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        if(typeof bootstrap !== 'undefined' && bootstrap.Alert) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        } else {
            alert.style.display = 'none';
        }
    });
}, 5000);
</script>