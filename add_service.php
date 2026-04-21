<?php
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$error = "";
$title = "";
$description = "";
$price = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $imageName = "";

    if (empty($title) || empty($description) || empty($price)) {
        $error = "All fields are required.";
    } elseif (!is_numeric($price) || $price < 0) {
        $error = "Price must be a valid number.";
    } elseif (!isset($_FILES['image']) || $_FILES['image']['error'] !== 0) {
        $error = "Please select an image.";
    } else {
        $uploadDir = __DIR__ . "/uploads/";

        if (!is_dir($uploadDir)) {
            $error = "Uploads folder does not exist. Please create a folder named 'uploads'.";
        } elseif (!is_writable($uploadDir)) {
            $error = "Uploads folder is not writable.";
        } else {
            $allowedExtensions = ['jpg', 'jpeg', 'png'];
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $fileSize = $_FILES['image']['size'];

            if (!in_array($ext, $allowedExtensions)) {
                $error = "Only JPG, JPEG, and PNG files are allowed.";
            } elseif ($fileSize > 2 * 1024 * 1024) {
                $error = "File size must be less than 2MB.";
            } else {
                $imageName = time() . "_" . uniqid() . "." . $ext;
                $uploadPath = $uploadDir . $imageName;

                if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                    $error = "Failed to upload image.";
                }
            }
        }
    }

    if (empty($error)) {
        $stmt = $conn->prepare("INSERT INTO services (user_id, title, description, price, image) VALUES (?, ?, ?, ?, ?)");

        if (!$stmt) {
            $error = "Prepare failed: " . $conn->error;
        } else {
            $user_id = (int)$_SESSION['user_id'];
            $priceValue = (float)$price;

            $stmt->bind_param("issds", $user_id, $title, $description, $priceValue, $imageName);

            if ($stmt->execute()) {
                header("Location: dashboard.php?success=Service added successfully");
                exit();
            } else {
                $error = "Database insert failed: " . $stmt->error;
            }
        }
    }
}

include 'header.php';
?>

<h2 class="mb-4">Add New Service</h2>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="card shadow">
    <div class="card-body">
        <form name="serviceForm" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">

            <div class="mb-3">
                <label class="form-label">Service Title</label>
                <input type="text" name="title" class="form-control"
                       value="<?php echo htmlspecialchars($title); ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4"><?php echo htmlspecialchars($description); ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Price (RM)</label>
                <input type="text" name="price" class="form-control"
                       value="<?php echo htmlspecialchars($price); ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Service Image</label>
                <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png">
            </div>

            <button type="submit" class="btn btn-primary">Add Service</button>
            <a href="dashboard.php" class="btn btn-secondary">Back</a>
        </form>
    </div>
</div>

<script>
function validateForm() {
    let title = document.forms["serviceForm"]["title"].value.trim();
    let description = document.forms["serviceForm"]["description"].value.trim();
    let price = document.forms["serviceForm"]["price"].value.trim();
    let image = document.forms["serviceForm"]["image"].value;

    if (title === "" || description === "" || price === "" || image === "") {
        alert("All fields are required.");
        return false;
    }

    if (isNaN(price) || Number(price) < 0) {
        alert("Price must be a valid number.");
        return false;
    }

    let allowedExtensions = /(\.jpg|\.jpeg|\.png)$/i;
    if (!allowedExtensions.exec(image)) {
        alert("Only JPG, JPEG, and PNG files are allowed.");
        return false;
    }

    return true;
}
</script>

<?php include 'footer.php'; ?>