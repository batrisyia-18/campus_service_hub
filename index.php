<?php
include 'db.php';
include 'header.php';
?>

<div class="p-5 mb-4 bg-white rounded-3 shadow-sm text-center">
    <div class="container py-4">
        <h1 class="display-5 fw-bold">Welcome to Campus Service Hub</h1>
        <p class="fs-5">
            A student platform to offer skills and services such as design, tutoring, repair, printing, and more.
        </p>

        <?php if (!isset($_SESSION['user_id'])): ?>
            <a href="register.php" class="btn btn-primary btn-lg me-2">Register</a>
            <a href="login.php" class="btn btn-success btn-lg">Login</a>
        <?php else: ?>
            <a href="dashboard.php" class="btn btn-primary btn-lg me-2">Go to Dashboard</a>
            <a href="search.php" class="btn btn-info btn-lg">Search Services</a>
        <?php endif; ?>
    </div>
</div>

<div class="row text-center">
    <div class="col-md-4 mb-4">
        <div class="card shadow h-100">
            <div class="card-body">
                <h4>Post Services</h4>
                <p>Add your own services with title, description, price, and image.</p>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card shadow h-100">
            <div class="card-body">
                <h4>Manage Easily</h4>
                <p>Edit or delete services anytime with secure role-based access.</p>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card shadow h-100">
            <div class="card-body">
                <h4>Search Fast</h4>
                <p>Use AJAX live search to find services instantly without page reload.</p>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>