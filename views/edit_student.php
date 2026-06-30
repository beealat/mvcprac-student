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

$id = $_GET['id'] ?? null;
if (!$id) { header("Location: students.php"); exit; }

$student = $studentController->getStudentById($id);
if (!$student) { header("Location: students.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentController->updateStudent($id, $_POST['name'], $_POST['course'], $_POST['year']);
    header("Location: students.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .card { background: white; padding: 40px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 400px; }
        h2 { margin-bottom: 24px; color: #333; }
        label { display: block; margin-bottom: 6px; font-size: 14px; color: #555; }
        input, select { width: 100%; padding: 10px; margin-bottom: 16px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; }
        .btn-row { display: flex; gap: 10px; }
        button { flex: 1; padding: 10px; border: none; border-radius: 4px; font-size: 14px; cursor: pointer; }
        .btn-save { background: #4a90e2; color: white; }
        .btn-save:hover { background: #357abd; }
        .btn-cancel { background: #ccc; color: #333; text-align: center; line-height: 38px; text-decoration: none; border-radius: 4px; flex: 1; }
        .btn-cancel:hover { background: #bbb; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Edit Student</h2>
        <form method="POST">
            <label>Full Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($student['name']); ?>" required>
            <label>Course</label>
            <input type="text" name="course" value="<?php echo htmlspecialchars($student['course']); ?>" required>
            <label>Year Level</label>
            <select name="year" required>
                <?php for ($i = 1; $i <= 4; $i++): ?>
                    <option value="<?php echo $i; ?>" <?php echo $student['year'] == $i ? 'selected' : ''; ?>>
                        <?php echo $i; ?>st/nd/rd/th Year
                    </option>
                <?php endfor; ?>
            </select>
            <div class="btn-row">
                <button type="submit" class="btn-save">Save Changes</button>
                <a href="students.php" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>
