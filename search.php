<?php
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Services - Campus Service Hub</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
                <li class="nav-item"><a class="nav-link active" href="search.php">Search</a></li>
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
    <h2 class="mb-4">Search Services</h2>

    <div class="card shadow">
        <div class="card-body">
            <div class="mb-3">
                <label for="searchInput" class="form-label">Search by title or description</label>
                <input type="text" id="searchInput" class="form-control" placeholder="Type to search services...">
            </div>

            <div id="searchResult">
                <div class="alert alert-info">Start typing to search services.</div>
            </div>
        </div>
    </div>
</div>

<footer class="bg-dark text-white text-center py-3 mt-5">
    <p class="mb-0">&copy; <?php echo date("Y"); ?> Campus Service Hub</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.getElementById("searchInput").addEventListener("keyup", function () {
    let keyword = this.value;

    let xhr = new XMLHttpRequest();
    xhr.open("GET", "ajax_search.php?keyword=" + encodeURIComponent(keyword), true);

    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            document.getElementById("searchResult").innerHTML = xhr.responseText;
        }
    };

    xhr.send();
});
</script>

</body>
</html>