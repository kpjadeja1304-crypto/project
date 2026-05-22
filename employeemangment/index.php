<?php
session_start();

if(!isset($_SESSION['admin']))
{
    header("Location:login.php");
}

$conn = mysqli_connect("localhost","root","","company");

/* ADD EMPLOYEE */

if(isset($_POST['save']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $qualification = $_POST['qualification'];
    $password = $_POST['password'];
    $experience = $_POST['experience'];
    $role = $_POST['role'];

    $insert = "INSERT INTO employees
    (name,email,mobile,qualification,password,experience,role)

    VALUES
    ('$name','$email','$mobile','$qualification',
    '$password','$experience','$role')";

    mysqli_query($conn,$insert);

    header("Location:index.php");
}

/* FETCH EMPLOYEES */

$data = mysqli_query($conn,"SELECT * FROM employees");

?>

<!DOCTYPE html>
<html>
<head>
<title>HR Management System</title>

<style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#0f172a;
    padding:40px;
    color:white;
}

/* TOP BAR */

.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
}

.logo{
    font-size:34px;
    font-weight:700;
}

.logout{
    background:#dc2626;
    color:white;
    padding:12px 24px;
    text-decoration:none;
    border-radius:12px;
    font-weight:600;
}

/* CONTAINER */

.container{
    width:100%;
    max-width:1450px;
    margin:auto;
}

/* CARD */

.card{
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(20px);
    border-radius:25px;
    padding:30px;
    margin-bottom:35px;
    box-shadow:0 10px 30px rgba(0,0,0,0.3);
}

/* TITLE */

h2{
    margin-bottom:25px;
    font-size:30px;
    font-weight:600;
}

/* FORM */

.form-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
}

.form-group input,
.form-group select{
    width:100%;
    padding:15px;
    border:none;
    outline:none;
    border-radius:14px;
    background:rgba(255,255,255,0.08);
    color:white;
    font-size:15px;
}

option{
    background:#0f172a;
}

/* BUTTON */

button{
    margin-top:25px;
    padding:15px 35px;
    border:none;
    border-radius:14px;
    background:linear-gradient(135deg,#2563eb,#7c3aed);
    color:white;
    font-size:16px;
    cursor:pointer;
    font-weight:600;
}

/* TABLE */

.table-box{
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
    min-width:1400px;
}

table th{
    background:rgba(255,255,255,0.08);
    padding:18px;
    font-size:14px;
}

table td{
    padding:18px;
    text-align:center;
    border-bottom:1px solid rgba(255,255,255,0.08);
}

table tr:hover{
    background:rgba(255,255,255,0.04);
}

/* ROLE */

.role{
    padding:8px 15px;
    border-radius:20px;
    font-size:13px;
    font-weight:600;
}

.manager{
    background:#2563eb;
}

.hr{
    background:#dc2626;
}

.developer{
    background:#16a34a;
}

.designer{
    background:#7c3aed;
}

/* ACTION BUTTONS */

.edit{
    background:#16a34a;
    padding:10px 16px;
    color:white;
    text-decoration:none;
    border-radius:10px;
}

.delete{
    background:#dc2626;
    padding:10px 16px;
    color:white;
    text-decoration:none;
    border-radius:10px;
}

.taskbtn{
    background:#2563eb;
    padding:10px 16px;
    color:white;
    text-decoration:none;
    border-radius:10px;
}

/* PROGRESS BAR */

.progress{
    width:180px;
    height:24px;
    background:#1e293b;
    border-radius:20px;
    overflow:hidden;
    margin:auto;
}

.progress-bar{
    height:100%;
    background:linear-gradient(135deg,#22c55e,#16a34a);
    text-align:center;
    line-height:24px;
    font-size:12px;
    font-weight:600;
    color:white;
}

</style>

</head>
<body>

<div class="container">

<!-- TOP BAR -->

<div class="top-bar">

<div class="logo">
HR Management
</div>

<a class="logout" href="logout.php">
Logout
</a>

</div>

<!-- ADD EMPLOYEE -->

<div class="card">

<h2>Add Employee</h2>

<form method="POST">

<div class="form-grid">

<div class="form-group">
<input type="text" name="name"
placeholder="Enter Name" required>
</div>

<div class="form-group">
<input type="email" name="email"
placeholder="Enter Email" required>
</div>

<div class="form-group">
<input type="text" name="mobile"
placeholder="Mobile Number" required>
</div>

<div class="form-group">
<input type="text" name="qualification"
placeholder="Qualification" required>
</div>

<div class="form-group">
<input type="password" name="password"
placeholder="Password" required>
</div>

<div class="form-group">
<input type="text" name="experience"
placeholder="Experience" required>
</div>

<div class="form-group">

<select name="role" required>

<option value="">Select Role</option>

<option value="Manager">Manager</option>

<option value="HR">HR</option>

<option value="Developer">Developer</option>

<option value="Designer">Designer</option>

</select>

</div>

</div>

<button type="submit" name="save">
Add Employee
</button>

</form>

</div>

<!-- EMPLOYEE TABLE -->

<div class="card">

<h2>Employee Dashboard</h2>

<div class="table-box">

<table>

<tr>

<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Mobile</th>
<th>Qualification</th>
<th>Password</th>
<th>Experience</th>
<th>Role</th>
<th>Progress</th>
<th>Assign Task</th>
<th>Edit</th>
<th>Delete</th>

</tr>

<?php while($row = mysqli_fetch_assoc($data)) { ?>

<?php

$total = mysqli_num_rows(mysqli_query($conn,

"SELECT * FROM tasks
WHERE employee_id='".$row['id']."'"));

$done = mysqli_num_rows(mysqli_query($conn,

"SELECT * FROM tasks
WHERE employee_id='".$row['id']."'
AND status='1'"));

$progress = 0;

if($total > 0)
{
    $progress = ($done / $total) * 100;
}

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['mobile']; ?></td>

<td><?php echo $row['qualification']; ?></td>

<td><?php echo $row['password']; ?></td>

<td><?php echo $row['experience']; ?></td>

<td>

<?php
$class = strtolower($row['role']);
?>

<span class="role <?php echo $class; ?>">

<?php echo $row['role']; ?>

</span>

</td>

<td>

<div class="progress">

<div class="progress-bar"

style="width:<?php echo $progress; ?>%;">

<?php echo round($progress); ?>%

</div>

</div>

</td>

<td>

<a class="taskbtn"

href="task.php?id=<?php echo $row['id']; ?>">

Assign

</a>

</td>

<td>

<a class="edit"

href="edit.php?id=<?php echo $row['id']; ?>">

Edit

</a>

</td>

<td>

<a class="delete"

href="delete.php?id=<?php echo $row['id']; ?>">

Delete

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</div>

</body>
</html>