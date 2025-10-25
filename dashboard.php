<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

// Handle Add Student
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_student'])) {
    $name = $_POST['name'];
    $roll_number = $_POST['roll_number'];
    $email = $_POST['email'];
    $phone = $_POST['phone'] ?? '';

    $stmt = $pdo->prepare("INSERT INTO students (name, roll_number, email, phone) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $roll_number, $email, $phone]);
    $success = "Student added successfully!";
}

// Handle Delete Student
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$id]);
    $success = "Student deleted successfully!";
}

// Handle Edit Student (Update)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_student'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $roll_number = $_POST['roll_number'];
    $email = $_POST['email'];
    $phone = $_POST['phone'] ?? '';

    $stmt = $pdo->prepare("UPDATE students SET name = ?, roll_number = ?, email = ?, phone = ? WHERE id = ?");
    $stmt->execute([$name, $roll_number, $email, $phone, $id]);
    $success = "Student updated successfully!";
}

// Fetch all students or search
$students = [];
$search_query = '';
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $search_query = "WHERE name LIKE ? OR roll_number LIKE ?";
    $stmt = $pdo->prepare("SELECT * FROM students $search_query ORDER BY id DESC");
    $stmt->execute(["%$search%", "%$search%"]);
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $stmt = $pdo->query("SELECT * FROM students ORDER BY id DESC");
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Handle Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Student Management</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="?logout=1">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Student Records Dashboard</h2>

        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <!-- Search Form -->
        <div class="row mb-4">
            <div class="col-md-6">
                <form method="GET">
                    <div class="input-group">
                        <input type="text" class="form-control" name="search" placeholder="Search by name or roll number" value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                        <button class="btn btn-outline-secondary" type="submit">Search</button>
                        <a href="dashboard.php" class="btn btn-outline-secondary">Clear</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Add Student Form -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>Add New Student</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="add_student" value="1">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <input type="text" class="form-control" name="name" placeholder="Full Name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <input type="text" class="form-control" name="roll_number" placeholder="Roll Number" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <input type="email" class="form-control" name="email" placeholder="Email" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <input type="text" class="form-control" name="phone" placeholder="Phone (Optional)">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Add Student</button>
                </form>
            </div>
        </div>

        <!-- View Students Table -->
        <div class="card">
            <div class="card-header">
                <h5>Student Details <?php if ($search_query) echo "(Search Results)"; ?></h5>
            </div>
            <div class="card-body">
                <?php if (empty($students)): ?>
                    <p class="text-muted">No students found<?php if ($search_query) echo " matching the search."; ?>.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Roll Number</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($students as $student): ?>
                                    <tr>
                                        <td><?php echo $student['id']; ?></td>
                                        <td><?php echo htmlspecialchars($student['name']); ?></td>
                                        <td><?php echo htmlspecialchars($student['roll_number']); ?></td>
                                        <td><?php echo htmlspecialchars($student['email']); ?></td>
                                        <td><?php echo htmlspecialchars($student['phone'] ?? 'N/A'); ?></td>
                                        <td><?php echo $student['created_at']; ?></td>
                                        <td>
                                            <!-- Edit Form (Inline for simplicity) -->
                                            <form method="POST" style="display: inline;" class="edit-form" id="edit-<?php echo $student['id']; ?>">
                                                <input type="hidden" name="edit_student" value="1">
                                                <input type="hidden" name="id" value="<?php echo $student['id']; ?>">
                                                <input type="text" name="name" value="<?php echo htmlspecialchars($student['name']); ?>" class="form-control d-inline-block w-auto me-1" style="width: 120px;">
                                                <input type="text" name="roll_number" value="<?php echo htmlspecialchars($student['roll_number']); ?>" class="form-control d-inline-block w-auto me-1" style="width: 100px;">
                                                <input type="email" name="email" value="<?php echo htmlspecialchars($student['email']); ?>" class="form-control d-inline-block w-auto me-1" style="width: 150px;">
                                                <input type="text" name="phone" value="<?php echo htmlspecialchars($student['phone'] ?? ''); ?>" class="form-control d-inline-block w-auto me-1" style="width: 100px;">
                                                <button type="submit" class="btn btn-sm btn-success">Update</button>
                                                <a href="?delete=<?php echo $student['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                                            </form>
                                            <!-- Toggle to show edit form (simple JS for UX, but optional) -->
                                            <button class="btn btn-sm btn-info edit-toggle" data-id="<?php echo $student['id']; ?>">Edit</button>
                                            <a href="#" class="btn btn-sm btn-secondary view-detail" data-id="<?php echo $student['id']; ?>">View</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Simple JS to toggle edit forms (for better UX)
        document.querySelectorAll('.edit-toggle').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const id = this.dataset.id;
                const form = document.getElementById('edit-' + id);
                if (form.style.display === 'inline') {
                    form.style.display = 'none';
                    this.textContent = 'Edit';
                } else {
                    form.style.display = 'inline';
                    this.style.display = 'none'; // Hide toggle after showing
                }
            });
        });

        // View details (simple alert for demo; extend to modal)
        document.querySelectorAll('.view-detail').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const id = this.dataset.id;
                alert('Student ID: ' + id + '\n(Extend this to a modal for full details.)');
            });
        });
    </script>
</body>
</html>