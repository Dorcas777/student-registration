<?php
require_once 'config.php';
$message = '';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$stmt = $pdo->prepare('SELECT * FROM students WHERE id = ?');
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $course = trim($_POST['course'] ?? '');

    if ($name === '' || $email === '' || $phone === '' || $course === '') {
        $message = 'Please fill all fields.';
    } else {
        $stmt = $pdo->prepare('UPDATE students SET name = ?, email = ?, phone = ?, course = ?, attendance_status = ? WHERE id = ?');
        $status = $_POST['attendance_status'] ?? 'Absent';
        $stmt->execute([$name, $email, $phone, $course, $status, $id]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Edit Student</h1>
        <a class="button back" href="index.php">Back to List</a>
        <?php if ($message): ?>
            <div class="alert"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <form method="post" action="edit.php?id=<?php echo $id; ?>">
            <label>Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($student['name']); ?>" required>
            <label>Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($student['email']); ?>" required>
            <label>Phone</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($student['phone']); ?>" required>
            <label>Course</label>
            <input type="text" name="course" value="<?php echo htmlspecialchars($student['course']); ?>" required>
            <label>Attendance</label>
            <select name="attendance_status" required>
                <option value="Present" <?php echo ($student['attendance_status'] ?? '') === 'Present' ? 'selected' : ''; ?>>Present</option>
                <option value="Absent" <?php echo ($student['attendance_status'] ?? '') !== 'Present' ? 'selected' : ''; ?>>Absent</option>
            </select>
            <button type="submit" class="button submit">Save Changes</button>
        </form>
    </div>
</body>
</html>
