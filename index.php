<?php
require_once "Student.php";
require_once "Attendance.php";

$student = new Student();
$attendance = new Attendance();

/* ---------- STUDENT CRUD ---------- */
if (isset($_POST['add_student'])) {
    $student->create("students", [
        'name'  => $_POST['name'],
        'email' => $_POST['email']
    ]);
    header("Location: index.php");
    exit;
}

if (isset($_POST['update_student'])) {
    $student->update("students", [
        'name'  => $_POST['name'],
        'email' => $_POST['email']
    ], $_POST['id']);
    header("Location: index.php");
    exit;
}

if (isset($_GET['delete_student'])) {
    $student->delete("students", $_GET['delete_student']);
    header("Location: index.php");
    exit;
}

/* ---------- ATTENDANCE CRUD ---------- */
if (isset($_POST['add_attendance'])) {
    $attendance->create("attendance", [
        'student_id' => $_POST['student_id'],
        'date'       => $_POST['date'],
        'status'     => $_POST['status']
    ]);
    header("Location: index.php");
    exit;
}

if (isset($_POST['update_attendance'])) {
    $attendance->update("attendance", [
        'student_id' => $_POST['student_id'],
        'date'       => $_POST['date'],
        'status'     => $_POST['status']
    ], $_POST['id']);
    header("Location: index.php");
    exit;
}

if (isset($_GET['delete_attendance'])) {
    $attendance->delete("attendance", $_GET['delete_attendance']);
    header("Location: index.php");
    exit;
}

/* ---------- READ DATA (SAFE DEFAULTS) ---------- */
$students    = $student->read("students")    ?: []; 
$attendances = $attendance->read("attendance") ?: []; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student & Attendance Management</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Optional icons -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

  <h1 class="text-center mb-5">📚 Student & Attendance Management</h1>

  <!-- STUDENT CRUD -->
  <div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white">
      <h5 class="mb-0">Add Student</h5>
    </div>
    <div class="card-body">
      <form method="POST" class="row g-3">
        <div class="col-md-5">
          <input type="text" class="form-control" name="name" placeholder="Full Name" required>
        </div>
        <div class="col-md-5">
          <input type="email" class="form-control" name="email" placeholder="Email" required>
        </div>
        <div class="col-md-2 d-grid">
          <button type="submit" name="add_student" class="btn btn-success">
            <i class="fas fa-plus"></i> Add
          </button>
        </div>
      </form>
    </div>
  </div>

  <div class="card shadow-sm mb-5">
    <div class="card-header bg-secondary text-white">
      <h5 class="mb-0">Students List</h5>
    </div>
    <div class="card-body table-responsive">
      <table class="table table-hover align-middle">
        <thead class="table-dark">
          <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($students as $s): ?>
          <tr>
            <td><?= $s['id'] ?></td>
            <td><?= $s['name'] ?></td>
            <td><?= $s['email'] ?></td>
            <td>
              <form method="POST" class="d-inline-flex align-items-center gap-2">
                <input type="hidden" name="id" value="<?= $s['id'] ?>">
                <input type="text" name="name" value="<?= $s['name'] ?>" class="form-control form-control-sm" required>
                <input type="email" name="email" value="<?= $s['email'] ?>" class="form-control form-control-sm" required>
                <button type="submit" name="update_student" class="btn btn-warning btn-sm">
                  <i class="fas fa-edit"></i>
                </button>
              </form>
              <a href="?delete_student=<?= $s['id'] ?>" class="btn btn-danger btn-sm"
                 onclick="return confirm('Delete this student?')">
                 <i class="fas fa-trash"></i>
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- ATTENDANCE CRUD -->
  <div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white">
      <h5 class="mb-0">Add Attendance</h5>
    </div>
    <div class="card-body">
      <form method="POST" class="row g-3">
        <div class="col-md-4">
          <select name="student_id" class="form-select" required>
            <option value="">-- Select Student --</option>
            <?php foreach ($students as $s): ?>
              <option value="<?= $s['id'] ?>"><?= $s['name'] ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-3">
          <input type="date" name="date" class="form-control" required>
        </div>
        <div class="col-md-3">
          <select name="status" class="form-select" required>
            <option value="Present">Present</option>
            <option value="Absent">Absent</option>
          </select>
        </div>
        <div class="col-md-2 d-grid">
          <button type="submit" name="add_attendance" class="btn btn-success">
            <i class="fas fa-plus"></i> Add
          </button>
        </div>
      </form>
    </div>
  </div>

  <div class="card shadow-sm">
    <div class="card-header bg-secondary text-white">
      <h5 class="mb-0">Attendance List</h5>
    </div>
    <div class="card-body table-responsive">
      <table class="table table-hover align-middle">
        <thead class="table-dark">
          <tr>
            <th>ID</th><th>Student ID</th><th>Date</th><th>Status</th><th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($attendances as $a): ?>
          <tr>
            <td><?= $a['id'] ?></td>
            <td><?= $a['student_id'] ?></td>
            <td><?= $a['date'] ?></td>
            <td>
              <span class="badge <?= $a['status']=="Present" ? "bg-success" : "bg-danger" ?>">
                <?= $a['status'] ?>
              </span>
            </td>
            <td>
              <form method="POST" class="d-inline-flex align-items-center gap-2">
                <input type="hidden" name="id" value="<?= $a['id'] ?>">
                <select name="student_id" class="form-select form-select-sm" required>
                  <?php foreach ($students as $s): ?>
                    <option value="<?= $s['id'] ?>" <?= ($a['student_id'] == $s['id']) ? 'selected' : '' ?>>
                      <?= $s['name'] ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <input type="date" name="date" value="<?= $a['date'] ?>" class="form-control form-control-sm" required>
                <select name="status" class="form-select form-select-sm" required>
                  <option value="Present" <?= ($a['status']=="Present") ? "selected" : "" ?>>Present</option>
                  <option value="Absent" <?= ($a['status']=="Absent") ? "selected" : "" ?>>Absent</option>
                </select>
                <button type="submit" name="update_attendance" class="btn btn-warning btn-sm">
                  <i class="fas fa-edit"></i>
                </button>
              </form>
              <a href="?delete_attendance=<?= $a['id'] ?>" class="btn btn-danger btn-sm"
                 onclick="return confirm('Delete this record?')">
                 <i class="fas fa-trash"></i>
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
