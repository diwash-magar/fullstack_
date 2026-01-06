<?php
require_once 'db.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add'])) {
        // Add new student
        $name = $_POST['name'];
        $email = $_POST['email'];
        $course = $_POST['course'];


        
try{       
        $sql = "INSERT INTO students (name, email, course) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $email, $course]);

    } catch(Exception $e){
    echo $e->getMessage();
}
        
        header("Location: index.php");
        exit();
    } elseif (isset($_POST['update'])) {
        // Update student
        $id = $_POST['id'];
        $name = $_POST['name'];
        $email = $_POST['email'];
        $course = $_POST['course'];

        try{
        
        $sql = "UPDATE students SET name = ?, email = ?, course = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $email, $course, $id]);

    }catch(Exception $e){
    echo $e->getMessage();
}
        
        header("Location: index.php");
        exit();
    }
}

// Handle delete

    if (isset($_GET['delete'])) {
        $id = $_GET['delete'];
        try{
        $sql = "DELETE FROM students WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]); 
}catch(Exception $e){
    echo $e->getMessage();
}

    header("Location: index.php");
    exit();
}

// Check if editing
$editStudent = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];

    try{
    $sql = "SELECT * FROM students WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $editStudent = $stmt->fetch();}
    catch(Exception $e){
    echo $e->getMessage();
}
}
try{
// Fetch all students
$sql = "SELECT * FROM students ORDER BY id DESC";
$students = $pdo->query($sql);
}catch(Exception $e){
    echo $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        .form-container { background: #f4f4f4; padding: 20px; margin-bottom: 20px; border-radius: 5px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #007bff; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .actions { display: flex; gap: 5px; }
        .edit-btn { background: #28a745; }
        .delete-btn { background: #dc3545; }
        .edit-btn:hover { background: #1e7e34; }
        .delete-btn:hover { background: #c82333; }
        .cancel-btn { background: #6c757d; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Student Management System</h1>
        
        <!-- Add/Edit Form -->
        <div class="form-container">
            <h2><?php echo $editStudent ? 'Edit Student' : 'Add New Student'; ?></h2>
            <form method="POST" action="">
                <?php if ($editStudent): ?>
                    <input type="hidden" name="id" value="<?php echo $editStudent['id']; ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label for="name">Full Name:</label>
                    <input type="text" id="name" name="name" required 
                           value="<?php echo $editStudent ? $editStudent['name'] : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required 
                           value="<?php echo $editStudent ? $editStudent['email'] : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="course">Course:</label>
                    <input type="text" id="course" name="course" required 
                           value="<?php echo $editStudent ? $editStudent['course'] : ''; ?>">
                </div>
                
                <button type="submit" name="<?php echo $editStudent ? 'update' : 'add'; ?>">
                    <?php echo $editStudent ? 'Update Student' : 'Add Student'; ?>
                </button>
                
                <?php if ($editStudent): ?>
                    <a href="index.php"><button type="button" class="cancel-btn">Cancel</button></a>
                <?php endif; ?>
            </form>
        </div>
        
        <!-- Students List -->
        <h2>Student List</h2>
        <?php if ($students->rowCount() > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($student = $students->fetch()): ?>
                    <tr>
                        <td><?php echo $student['id']; ?></td>
                        <td><?php echo htmlspecialchars($student['name']); ?></td>
                        <td><?php echo htmlspecialchars($student['email']); ?></td>
                        <td><?php echo htmlspecialchars($student['course']); ?></td>
                        <td class="actions">
                            <a href="index.php?edit=<?php echo $student['id']; ?>">
                                <button class="edit-btn">Edit</button>
                            </a>
                            <a href="index.php?delete=<?php echo $student['id']; ?>" 
                               onclick="return confirm('Are you sure you want to delete this student?')">
                                <button class="delete-btn">Delete</button>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No students found. Add your first student above.</p>
        <?php endif; ?>
    </div>
</body>
</html>