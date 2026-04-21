<?php
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$service_id = (int) $_GET['id'];
$error = "";

// Get service data
$stmt = $conn->prepare("SELECT * FROM services WHERE id = ?");
$stmt->bind_param("i", $service_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header("Location: dashboard.php");
    exit();
}

$service = $result->fetch_assoc();

// Check permission: admin or owner only
if ($_SESSION['role'] !== 'admin' && $service['user_id'] != $_SESSION['user_id']) {
    die("Unauthorized access.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $price = trim($_POST['price']);
    $imageName = $service['image'];

    // Server-side validation
    if (empty($title) || empty($description) || empty($price)) {
        $error = "All fields are required.";
    } elseif (!is_numeric($price) || $price < 0) {
        $error = "Price must be a valid number.";
    } else {
        // Optional new image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $allowedTypes = ['image/jpeg', 'image/png'];
            $fileType = $_FILES['image']['type'];
            $fileSize = $_FILES['image']['size'];

            if (!in_array($fileType, $allowedTypes)) {
                $error = "Only JPG and PNG files are allowed.";
            } elseif ($fileSize > 2 * 1024 * 1024) {
                $error = "File size must be less than 2MB.";
            } else {
                $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                $newImageName = time() . "_" . uniqid() . "." . $ext;
                $uploadPath = "uploads/" . $newImageName;

                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                    if (!empty($service['image']) && file_exists("uploads/" . $service['image'])) {
                        unlink("uploads/" . $service['image']);
                    }
                    $imageName = $newImageName;
                } else {
                    $error = "Failed to upload new image.";
                }
            }
        }
    }

    if (empty($error)) {
        $update = $conn->prepare("UPDATE services SET title = ?, description = ?, price = ?, image = ? WHERE id = ?");
        $update->bind_param("ssdsi", $title, $description, $price, $imageName, $service_id);

        if ($update->execute()) {
            header("Location: dashboard.php?success=Service updated successfully");
            exit();
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Service - Campus Service Hub</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <script>
    function validateForm() {
        let title = document.forms["serviceForm"]["title"].value.trim();
        let description = document.forms["serviceForm"]["description"].value.trim();
        let price = document.forms["serviceForm"]["price"].value.trim();
        let image = document.forms["serviceForm"]["image"].value;

        if (title === "" || description === "" || price === "") {
            alert("Title, description, and price are required.");
            return false;
        }

        if (isNaN(price) || Number(price) < 0) {
            alert("Price must be a valid number.");
            return false;
        }

        if (image !== "") {
            let allowedExtensions = /(\.jpg|\.jpeg|\.png)$/i;
            if (!allowedExtensions.exec(image)) {
                alert("Only JPG, JPEG, and PNG files are allowed.");
                return false;
            }
        }

        return true;
    }
    </script>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">Campus Service Hub</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="add_service.php">Add Service</a></li>
                <li class="nav-item"><a class="nav-link" href="search.php">Search</a></li>
                <li class="nav-item">
                    <span class="nav-link text-warning">
                        <?php echo htmlspecialchars($_SESSION['fullname']); ?>
                        (<?php echo htmlspecialchars($_SESSION['role']); ?>)
                    </span>
                </li>
                <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <h2 class="mb-4">Edit Service</h2>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="card shadow">
        <div class="card-body">
            <form name="serviceForm" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">

                <div class="mb-3">
                    <label class="form-label">Service Title</label>
                    <input type="text" name="title" class="form-control"
                           value="<?php echo htmlspecialchars($service['title']); ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4"><?php echo htmlspecialchars($service['description']); ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Price (RM)</label>
                    <input type="text" name="price" class="form-control"
                           value="<?php echo htmlspecialchars($service['price']); ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Current Image</label><br>
                    <?php if (!empty($service['image']) && file_exists("uploads/" . $service['image'])): ?>
                        <img src="uploads/<?php echo htmlspecialchars($service['image']); ?>" 
                             alt="Current Image"
                             width="200"
                             class="img-thumbnail">
                    <?php else: ?>
                        <p class="text-muted">No image available.</p>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">New Image (optional)</label>
                    <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png">
                </div>

                <button type="submit" class="btn btn-warning">Update Service</button>
                <a href="dashboard.php" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>

<footer class="bg-dark text-white text-center py-3 mt-5">
    <p class="mb-0">&copy; <?php echo date("Y"); ?> Campus Service Hub</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>