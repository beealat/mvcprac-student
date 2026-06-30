<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

require_once '../database.php';
require_once '../models/Student.php';
require_once '../controllers/StudentController.php';

$db = new Database();
$studentModel = new Student($db);
$studentController = new StudentController($studentModel);

// Handle Create
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'create') {
        $studentController->createStudent($_POST['name'], $_POST['course'], $_POST['year']);
    } elseif ($_POST['action'] === 'delete') {
        $studentController->deleteStudent($_POST['id']);
    }
    header("Location: students.php");
    exit;
}

$students = $studentController->getAllStudents();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student CRUD</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; padding: 30px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        h2 { color: #333; }
        .logout { background: #e74c3c; color: white; padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; font-size: 14px; }
        .logout:hover { background: #c0392b; }
        .card { background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); padding: 24px; margin-bottom: 24px; }
        h3 { margin-bottom: 16px; color: #444; }
        .form-row { display: flex; gap: 12px; flex-wrap: wrap; }
        .form-row input, .form-row select { flex: 1; min-width: 150px; padding: 9px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; }
        .btn-add { padding: 9px 20px; background: #27ae60; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 14px; }
        .btn-add:hover { background: #1e8449; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #eee; font-size: 14px; }
        th { background: #f8f9fa; color: #555; font-weight: bold; }
        tr:hover { background: #f9f9f9; }
        .btn-edit { background: #4a90e2; color: white; padding: 5px 12px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; font-size: 13px; }
        .btn-edit:hover { background: #357abd; }
        .btn-delete { background: #e74c3c; color: white; padding: 5px 12px; border: none; border-radius: 4px; cursor: pointer; font-size: 13px; }
        .btn-delete:hover { background: #c0392b; }
        .empty { color: #999; text-align: center; padding: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Student Management</h2>
        <div>
            Welcome, <strong><?php echo htmlspecialchars($_SESSION['user']); ?></strong> &nbsp;
            <a href="logout.php" class="logout">Logout</a>
        </div>
    </div>

    <div class="card">
        <h3>Add New Student</h3>
        <form method="POST">
            <input type="hidden" name="action" value="create">
            <div class="form-row">
                <input type="text" name="name" placeholder="Full Name" required>
                <input type="text" name="course" placeholder="Course" required>
                <select name="year" required>
                    <option value="">Year Level</option>
                    <option value="1">1st Year</option>
                    <option value="2">2nd Year</option>
                    <option value="3">3rd Year</option>
                    <option value="4">4th Year</option>
                </select>
                <button type="submit" class="btn-add">Add Student</button>
            </div>
        </form>
    </div>

    <div class="card">
        <h3>All Students</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Course</th>
                    <th>Year Level</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($students)): ?>
                    <tr><td colspan="5" class="empty">No students yet. Add one above!</td></tr>
                <?php else: ?>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($student['id']); ?></td>
                            <td><?php echo htmlspecialchars($student['name']); ?></td>
                            <td><?php echo htmlspecialchars($student['course']); ?></td>
                            <td><?php echo htmlspecialchars($student['year']); ?></td>
                            <td>
                                <a href="edit_student.php?id=<?php echo $student['id']; ?>" class="btn-edit">Edit</a>
                                &nbsp;
                                <form method="POST" style="display:inline" onsubmit="return confirm('Delete this student?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $student['id']; ?>">
                                    <button type="submit" class="btn-delete">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
