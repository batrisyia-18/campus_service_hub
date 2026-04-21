<?php
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    exit("<div class='alert alert-danger'>Unauthorized access.</div>");
}

$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : "";

if ($keyword === "") {
    echo "<div class='alert alert-secondary'>Please enter a keyword to search.</div>";
    exit();
}

$search = "%" . $keyword . "%";

$stmt = $conn->prepare("SELECT services.*, users.fullname 
                        FROM services
                        JOIN users ON services.user_id = users.id
                        WHERE services.title LIKE ? OR services.description LIKE ?
                        ORDER BY services.id DESC");
$stmt->bind_param("ss", $search, $search);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "<div class='row'>";

    while ($row = $result->fetch_assoc()) {
        echo "<div class='col-md-4 mb-4'>";
        echo "  <div class='card h-100 shadow'>";

        if (!empty($row['image']) && file_exists("uploads/" . $row['image'])) {
            echo "      <img src='uploads/" . htmlspecialchars($row['image']) . "' 
                            class='card-img-top' 
                            alt='Service Image'
                            style='height:220px; object-fit:cover;'>";
        } else {
            echo "      <div class='bg-secondary text-white text-center d-flex align-items-center justify-content-center' style='height:220px;'>
                            No Image
                        </div>";
        }

        echo "      <div class='card-body'>";
        echo "          <h5 class='card-title'>" . htmlspecialchars($row['title']) . "</h5>";
        echo "          <p class='card-text'>" . htmlspecialchars($row['description']) . "</p>";
        echo "          <p><strong>Price:</strong> RM " . number_format($row['price'], 2) . "</p>";
        echo "          <p><strong>Owner:</strong> " . htmlspecialchars($row['fullname']) . "</p>";
        echo "      </div>";

        echo "      <div class='card-footer bg-white'>";

        if ($_SESSION['role'] === 'admin' || $row['user_id'] == $_SESSION['user_id']) {
            echo "      <a href='edit_service.php?id=" . $row['id'] . "' class='btn btn-warning btn-sm'>Edit</a>
                        <a href='delete_service.php?id=" . $row['id'] . "' 
                           class='btn btn-danger btn-sm'
                           onclick=\"return confirm('Are you sure you want to delete this service?')\">Delete</a>";
        } else {
            echo "      <span class='text-muted'>View only</span>";
        }

        echo "      </div>";
        echo "  </div>";
        echo "</div>";
    }

    echo "</div>";
} else {
    echo "<div class='alert alert-warning'>No services found.</div>";
}
?>