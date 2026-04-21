<?php
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] == 'admin') {
    $sql = "SELECT services.*, users.fullname 
            FROM services
            JOIN users ON services.user_id = users.id
            ORDER BY services.id DESC";
    $result = $conn->query($sql);
} else {
    $stmt = $conn->prepare("SELECT services.*, users.fullname 
                            FROM services
                            JOIN users ON services.user_id = users.id
                            WHERE services.user_id = ?
                            ORDER BY services.id DESC");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
}

include 'header.php';
?>

<h2 class="mb-4">Dashboard</h2>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">
        <?php echo htmlspecialchars($_GET['success']); ?>
    </div>
<?php endif; ?>

<div class="mb-3">
    <a href="add_service.php" class="btn btn-primary">+ Add New Service</a>
</div>

<div class="row">
    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow">
                    
                    <?php if (!empty($row['image']) && file_exists("uploads/" . $row['image'])): ?>
                        <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" 
                             class="card-img-top" 
                             alt="Service Image"
                             style="height: 220px; object-fit: cover;">
                    <?php else: ?>
                        <div class="bg-secondary text-white text-center d-flex align-items-center justify-content-center" style="height: 220px;">
                            No Image
                        </div>
                    <?php endif; ?>

                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($row['title']); ?></h5>
                        <p class="card-text"><?php echo htmlspecialchars($row['description']); ?></p>
                        <p><strong>Price:</strong> RM <?php echo number_format($row['price'], 2); ?></p>
                        <p><strong>Owner:</strong> <?php echo htmlspecialchars($row['fullname']); ?></p>
                    </div>

                    <div class="card-footer bg-white">
                        <a href="edit_service.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="delete_service.php?id=<?php echo $row['id']; ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Are you sure you want to delete this service?')">Delete</a>
                    </div>

                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-info">No services found.</div>
        </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>