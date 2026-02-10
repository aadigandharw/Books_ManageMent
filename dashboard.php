<?php
session_start();

// Login check
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: login.php");
    exit;
}

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("location: login.php");
    exit;
}

require_once "db.php";

// ✅ आपके issue_books.php के अनुसार UPDATED STATS
$total_books = $conn->query("SELECT COUNT(*) FROM books")->fetch_row()[0] ?? 0;

// ✅ इश्यू की गई किताबें (student_name वाले)
$total_issued = $conn->query("SELECT COUNT(*) FROM books WHERE student_name IS NOT NULL AND student_name != ''")->fetch_row()[0] ?? 0;

// ✅ उपलब्ध किताबें
$available_books = $total_books - $total_issued;

// ✅ श्रेणियाँ की संख्या
$total_categories = $conn->query("SELECT COUNT(DISTINCT category) FROM books WHERE category IS NOT NULL AND category != ''")->fetch_row()[0] ?? 0;

// Recent activities
$recent_books = $conn->query("SELECT * FROM books ORDER BY id DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);

// ✅ इश्यू की गई किताबों की रिकेंट लिस्ट
$recent_issues = $conn->query("
    SELECT * FROM books 
    WHERE student_name IS NOT NULL AND student_name != ''
    ORDER BY id DESC 
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

// Page router
$page = $_GET['page'] ?? 'dashboard';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>LibraryPro - Admin Panel</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --sidebar-width: 260px;
    --sidebar-mini: 80px;
    --primary: #6366f1;
    --primary-light: #818cf8;
    --dark: #0f172a;
    --dark-light: #1e293b;
    --success: #10b981;
    --warning: #f59e0b;
    --danger: #ef4444;
    --info: #3b82f6;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    background: #f8fafc;
    color: #475569;
    overflow-x: hidden;
}

/* Header */
.top-header {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    height: 70px;
    background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    z-index: 1050;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 30px;
    border-bottom: 1px solid #e2e8f0;
}

.top-header .user-area {
    display: flex;
    align-items: center;
    gap: 15px;
}

.user-avatar {
    width: 40px;
    height: 40px;
    background: var(--primary);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
}

/* Sidebar */
.sidebar {
    position: fixed;
    top: 70px;
    left: 0;
    bottom: 0;
    width: var(--sidebar-width);
    background: linear-gradient(180deg, #0f172a, #020617);
    padding: 25px 0;
    transition: all 0.4s ease;
    z-index: 1040;
    overflow-y: auto;
}

.sidebar.mini {
    width: var(--sidebar-mini);
}

/* LOGO */
.sidebar .logo {
    text-align: center;
    font-size: 24px;
    font-weight: 800;
    color: #fff;
    margin-bottom: 30px;
}

/* LINKS */
.nav-link {
    display: flex;
    align-items: center;
    padding: 14px 22px;
    margin: 6px 14px;
    color: #cbd5f5;
    border-radius: 12px;
    transition: all 0.3s ease;
    text-decoration: none;
    font-weight: 500;
}

.nav-link i {
    width: 26px;
    font-size: 18px;
}

/* HOVER */
.nav-link:hover {
    background: var(--dark-light);
    color: #fff;
    transform: translateX(6px);
}

/* ACTIVE */
.nav-link.active {
    background: linear-gradient(135deg, var(--primary), var(--primary-light));
    color: #fff;
    box-shadow: 0 6px 18px rgba(99,102,241,0.45);
}

/* MINI MODE */
.sidebar.mini span {
    display: none;
}

.nav-link {
    display: flex;
    align-items: center;
    padding: 15px 25px;
    color: #cbd5e1;
    text-decoration: none;
    transition: all 0.3s ease;
    margin: 5px 10px;
    border-radius: 10px;
}

.nav-link i {
    width: 24px;
    font-size: 18px;
    text-align: center;
}

.nav-link span {
    margin-left: 15px;
    transition: all 0.3s ease;
    white-space: nowrap;
}

.nav-link:hover {
    background: var(--dark-light);
    color: white;
    transform: translateX(5px);
}

.nav-link.active {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
    color: white;
    box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
}

.sidebar.mini span {
    opacity: 0;
    visibility: hidden;
    width: 0;
}

/* Main Content */
.main-wrapper {
    margin-left: var(--sidebar-width);
    padding-top: 70px;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    min-height: calc(100vh - 70px);
    background: #f8fafc;
}

.main-wrapper.expanded {
    margin-left: var(--sidebar-mini);
}

.content-area {
    padding: 30px;
}

/* Stats Cards */
.stat-card {
    border-radius: 16px;
    padding: 25px;
    color: white;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    height: 100%;
    position: relative;
    overflow: hidden;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
}

.stat-card::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: rgba(255, 255, 255, 0.1);
    transform: rotate(30deg);
}

.stat-card .icon {
    font-size: 2.5rem;
    margin-bottom: 15px;
    opacity: 0.9;
}

.stat-card h2 {
    font-size: 2.2rem;
    font-weight: 700;
    margin-bottom: 5px;
}

.stat-card p {
    font-size: 0.9rem;
    opacity: 0.9;
}

.stat1 {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.stat2 {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

.stat3 {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
}

.stat4 {
    background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
}

/* Recent Activity Cards */
.activity-card {
    background: white;
    border-radius: 16px;
    padding: 25px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    transition: transform 0.3s ease;
    height: 100%;
}

.activity-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
}

.activity-card .card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #f1f5f9;
}

.activity-card h5 {
    color: var(--dark);
    font-weight: 600;
    margin: 0;
}

.view-all {
    color: var(--primary);
    font-size: 0.9rem;
    text-decoration: none;
    font-weight: 500;
}

.view-all:hover {
    text-decoration: underline;
}

.activity-item {
    display: flex;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid #f1f5f9;
}

.activity-item:last-child {
    border-bottom: none;
}

.activity-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 15px;
    font-size: 1.1rem;
}

.activity-icon.book {
    background: rgba(99, 102, 241, 0.1);
    color: var(--primary);
}

.activity-icon.issue {
    background: rgba(16, 185, 129, 0.1);
    color: var(--success);
}

.activity-icon.return {
    background: rgba(245, 158, 11, 0.1);
    color: var(--warning);
}

.activity-details {
    flex: 1;
}

.activity-details h6 {
    font-size: 0.95rem;
    margin-bottom: 3px;
    color: var(--dark);
}

.activity-details small {
    color: #94a3b8;
    font-size: 0.85rem;
}

.activity-time {
    font-size: 0.8rem;
    color: #94a3b8;
}

/* Quick Actions */
.quick-actions {
    margin-top: 30px;
}

.quick-actions h4 {
    color: var(--dark);
    margin-bottom: 20px;
    font-weight: 600;
}

.action-btn {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 25px 15px;
    background: white;
    border-radius: 16px;
    text-decoration: none;
    color: var(--dark);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
    border: 2px solid transparent;
    text-align: center;
}

.action-btn:hover {
    transform: translateY(-5px);
    border-color: var(--primary);
    box-shadow: 0 8px 25px rgba(99, 102, 241, 0.15);
}

.action-btn i {
    font-size: 2.2rem;
    margin-bottom: 15px;
    color: var(--primary);
}

.action-btn span {
    font-weight: 500;
    font-size: 0.95rem;
}

/* Welcome Banner */
.welcome-banner {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
    border-radius: 20px;
    padding: 40px;
    margin-bottom: 30px;
    color: white;
    position: relative;
    overflow: hidden;
}

.welcome-banner::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 300px;
    height: 300px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
}

.welcome-banner h1 {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 10px;
}

.welcome-banner p {
    font-size: 1.1rem;
    opacity: 0.9;
    max-width: 600px;
}

.welcome-banner .btn-light {
    margin-top: 20px;
    border-radius: 10px;
    padding: 10px 25px;
    font-weight: 500;
}

/* Responsive */
@media (max-width: 992px) {
    .sidebar {
        width: var(--sidebar-mini);
        transform: translateX(-100%);
    }
    
    .sidebar.active {
        transform: translateX(0);
        width: var(--sidebar-width);
    }
    
    .sidebar.active span {
        opacity: 1;
        visibility: visible;
        width: auto;
    }
    
    .main-wrapper {
        margin-left: 0;
    }
    
    .welcome-banner h1 {
        font-size: 2rem;
    }
    
    .content-area {
        padding: 20px;
    }
}

@media (max-width: 768px) {
    .top-header {
        padding: 0 20px;
    }
    
    .welcome-banner {
        padding: 30px 20px;
        text-align: center;
    }
    
    .stat-card {
        padding: 20px;
        margin-bottom: 15px;
    }
    
    .stat-card h2 {
        font-size: 1.8rem;
    }
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="top-header">
    <div class="d-flex align-items-center">
        <button class="btn" id="toggleBtn">
            <i class="fas fa-bars text-primary fs-4"></i>
        </button>
        <h4 class="ms-3 mb-0 text-primary fw-bold">
            <i class="fas fa-book-open me-2"></i> LibraryPro
        </h4>
    </div>
    <div class="user-area">
        <div class="user-avatar">A</div>
        <div>
            <div class="fw-bold">Admin</div>
            <small class="text-muted">Administrator</small>
        </div>
        <a href="?logout=true" class="btn btn-outline-danger btn-sm ms-2" title="Logout">
            <i class="fas fa-power-off"></i>
        </a>
    </div>
</div>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
    <div class="logo">LibraryPro</div>

    <a href="?page=dashboard" class="nav-link <?= $page=='dashboard'?'active':'' ?>">
        <i class="fas fa-home"></i><span>Dashboard</span>
    </a>

    <a href="?page=books" class="nav-link <?= $page=='books'?'active':'' ?>">
        <i class="fas fa-book"></i><span>All Books</span>
    </a>

    <a href="?page=issue" class="nav-link <?= $page=='issue'?'active':'' ?>">
        <i class="fas fa-handshake"></i><span>Issue Book</span>
    </a>

    <a href="?page=add-book" class="nav-link <?= $page=='add-book'?'active':'' ?>">
        <i class="fas fa-plus-circle"></i><span>Add Book</span>
    </a>
    
    <a href="?page=members" class="nav-link <?= $page=='members'?'active':'' ?>">
        <i class="fas fa-users"></i><span>Members</span>
    </a>
    
    <a href="?page=reports" class="nav-link <?= $page=='reports'?'active':'' ?>">
        <i class="fas fa-chart-bar"></i><span>Reports</span>
    </a>
    
    <a href="?page=settings" class="nav-link <?= $page=='settings'?'active':'' ?>">
        <i class="fas fa-cog"></i><span>Settings</span>
    </a>
</div>

<!-- MAIN CONTENT -->
<div class="main-wrapper" id="mainWrapper">
<div class="content-area">

<?php
switch($page){
    case 'books':
        include "all_books.php";
        break;

    case 'issue':
        include "issue_books.php";
        break;

    case 'add-book':
        include "add_book.php";
        break;

    default:
?>
    <!-- Welcome Banner -->
    <div class="welcome-banner animate__animated animate__fadeIn">
        <h1>Welcome back, Admin! 📚</h1>
        <p>Here's what's happening in your library today.</p>
        <a href="?page=issue" class="btn btn-light">
            <i class="fas fa-handshake me-2"></i> Issue a Book Now
        </a>
    </div>

    <!-- ✅ UPDATED Stats Section -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="stat-card stat1">
                <div class="icon">
                    <i class="fas fa-book"></i>
                </div>
                <h2><?= $total_books ?></h2>
                <p>Total Books</p>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card stat2">
                <div class="icon">
                    <i class="fas fa-user-check"></i>
                </div>
                <h2><?= $total_issued ?></h2>
                <p>Books Issued</p>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card stat3">
                <div class="icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h2><?= $available_books ?></h2>
                <p>Available Books</p>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card stat4">
                <div class="icon">
                    <i class="fas fa-tags"></i>
                </div>
                <h2><?= $total_categories ?></h2>
                <p>Categories</p>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row g-4">
        <!-- Recent Books -->
        <div class="col-lg-6">
            <div class="activity-card">
                <div class="card-header">
                    <h5><i class="fas fa-history me-2"></i> Recent Books</h5>
                    <a href="?page=books" class="view-all">View All</a>
                </div>
                <div class="activity-list">
                    <?php foreach ($recent_books as $book): ?>
                    <div class="activity-item">
                        <div class="activity-icon book">
                            <i class="fas fa-book"></i>
                        </div>
                        <div class="activity-details">
                            <h6><?= htmlspecialchars($book['title'] ?: 'Untitled') ?></h6>
                            <small><?= htmlspecialchars($book['author']) ?> • <?= $book['category'] ?></small>
                        </div>
                        <div class="activity-time">
                            Added
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Recent Issues -->
        <div class="col-lg-6">
            <div class="activity-card">
                <div class="card-header">
                    <h5><i class="fas fa-exchange-alt me-2"></i> Recent Issues</h5>
                    <a href="?page=issue" class="view-all">View All</a>
                </div>
                <div class="activity-list">
                    <?php foreach ($recent_issues as $issue): ?>
                    <div class="activity-item">
                        <div class="activity-icon issue">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <div class="activity-details">
                            <h6><?= htmlspecialchars($issue['title'] ?: 'Untitled') ?></h6>
                            <small>To: <?= htmlspecialchars($issue['student_name'] ?: 'Unknown') ?></small>
                        </div>
                        <div class="activity-time">
                            Issued
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="quick-actions">
        <h4>Quick Actions</h4>
        <div class="row g-3">
            <div class="col-md-3 col-6">
                <a href="?page=add-book" class="action-btn">
                    <i class="fas fa-plus-circle"></i>
                    <span>Add Book</span>
                </a>
            </div>
            <div class="col-md-3 col-6">
                <a href="?page=issue" class="action-btn">
                    <i class="fas fa-handshake"></i>
                    <span>Issue Book</span>
                </a>
            </div>
            <div class="col-md-3 col-6">
                <a href="?page=books" class="action-btn">
                    <i class="fas fa-search"></i>
                    <span>Search Books</span>
                </a>
            </div>
            <div class="col-md-3 col-6">
                <a href="#" class="action-btn" data-bs-toggle="modal" data-bs-target="#quickReport">
                    <i class="fas fa-chart-bar"></i>
                    <span>Quick Report</span>
                </a>
            </div>
        </div>
    </div>
<?php } ?>

</div>
</div>

<!-- Mobile Toggle Script -->
<script>
const toggleBtn = document.getElementById('toggleBtn');
const sidebar = document.getElementById('sidebar');
const main = document.getElementById('mainWrapper');

toggleBtn.onclick = () => {
    if (window.innerWidth <= 992) {
        sidebar.classList.toggle('active');
    } else {
        sidebar.classList.toggle('mini');
        main.classList.toggle('expanded');
    }
};

// Close sidebar on mobile when clicking outside
document.addEventListener('click', (e) => {
    if (window.innerWidth <= 992) {
        if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target) && sidebar.classList.contains('active')) {
            sidebar.classList.remove('active');
        }
    }
});

// Add animation on page load
document.addEventListener('DOMContentLoaded', () => {
    const statCards = document.querySelectorAll('.stat-card');
    statCards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
        card.classList.add('animate__animated', 'animate__fadeInUp');
    });
});
</script>

<!-- Add Animate.css for animations -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

</body>
</html>