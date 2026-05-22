<?php

session_start();

if(!isset($_SESSION['employee']))
{
    header("Location:login.php");
}

$conn = mysqli_connect("localhost","root","","company");

$employee = $_SESSION['employee'];

$id = $employee['id'];

/* FETCH EMPLOYEE */

$emp = mysqli_fetch_assoc(mysqli_query($conn,

"SELECT * FROM employees
WHERE id='$id'"));

/* SAVE CHECKBOX */

if(isset($_POST['save']))
{
    mysqli_query($conn,

    "UPDATE tasks
    SET status='0'
    WHERE employee_id='$id'");

    if(isset($_POST['task']))
    {
        foreach($_POST['task'] as $taskid)
        {
            mysqli_query($conn,

            "UPDATE tasks
            SET status='1'
            WHERE id='$taskid'");
        }
    }

    $msg = "Progress Saved Successfully";
}

/* FETCH TASKS */

$data = mysqli_query($conn,

"SELECT * FROM tasks
WHERE employee_id='$id'");

/* PROGRESS */

$total = mysqli_num_rows(mysqli_query($conn,

"SELECT * FROM tasks
WHERE employee_id='$id'"));

$done = mysqli_num_rows(mysqli_query($conn,

"SELECT * FROM tasks
WHERE employee_id='$id'
AND status='1'"));

$progress = 0;

if($total > 0)
{
    $progress = ($done / $total) * 100;
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Employee Dashboard</title>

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
    color:white;
    padding:40px;
}

.card{
    max-width:1000px;
    margin:auto;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(20px);
    padding:35px;
    border-radius:25px;
}

h1{
    margin-bottom:25px;
    font-size:32px;
}

.msg{
    background:#16a34a;
    padding:15px;
    border-radius:12px;
    margin-bottom:20px;
    text-align:center;
}

/* EMPLOYEE INFO */

.info-box{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
    margin-bottom:35px;
}

.info{
    background:rgba(255,255,255,0.05);
    padding:18px;
    border-radius:14px;
}

.info b{
    color:#60a5fa;
}

/* PROGRESS BAR */

.progress-box{
    margin-bottom:30px;
}

.progress{
    width:100%;
    height:28px;
    background:#1e293b;
    border-radius:20px;
    overflow:hidden;
}

.progress-bar{
    height:100%;
    background:linear-gradient(135deg,#22c55e,#16a34a);
    text-align:center;
    line-height:28px;
    font-weight:600;
}

/* TASK */

.task{
    background:rgba(255,255,255,0.05);
    padding:18px;
    margin-top:15px;
    border-radius:14px;
}

.task label{
    display:flex;
    align-items:center;
    gap:15px;
    cursor:pointer;
    font-size:17px;
}

.task input[type="checkbox"]{
    width:22px;
    height:22px;
    accent-color:#22c55e;
}

/* BUTTON */

button{
    width:100%;
    padding:16px;
    margin-top:25px;
    border:none;
    border-radius:14px;
    background:linear-gradient(135deg,#2563eb,#7c3aed);
    color:white;
    font-size:16px;
    cursor:pointer;
}

/* LOGOUT */

.logout{
    display:inline-block;
    margin-top:25px;
    background:#dc2626;
    padding:12px 22px;
    color:white;
    text-decoration:none;
    border-radius:12px;
}

</style>

</head>
<body>

<div class="card">

<h1>Employee Dashboard</h1>

<?php if(isset($msg)) { ?>

<div class="msg">

<?php echo $msg; ?>

</div>

<?php } ?>

<!-- EMPLOYEE DETAILS -->

<div class="info-box">

<div class="info">
<b>Name :</b><br>
<?php echo $emp['name']; ?>
</div>

<div class="info">
<b>Email :</b><br>
<?php echo $emp['email']; ?>
</div>

<div class="info">
<b>Mobile :</b><br>
<?php echo $emp['mobile']; ?>
</div>

<div class="info">
<b>Qualification :</b><br>
<?php echo $emp['qualification']; ?>
</div>

<div class="info">
<b>Experience :</b><br>
<?php echo $emp['experience']; ?>
</div>

<div class="info">
<b>Role :</b><br>
<?php echo $emp['role']; ?>
</div>

</div>

<!-- PROGRESS -->

<div class="progress-box">

<h3 style="margin-bottom:10px;">

Overall Progress :
<?php echo round($progress); ?>%

</h3>

<div class="progress">

<div class="progress-bar"

style="width:<?php echo $progress; ?>%;">

<?php echo round($progress); ?>%

</div>

</div>

</div>

<!-- TASKS -->

<form method="POST">

<?php while($row=mysqli_fetch_assoc($data)) { ?>

<div class="task">

<label>

<input type="checkbox"

name="task[]"

value="<?php echo $row['id']; ?>"

<?php
if($row['status']==1)
echo "checked";
?>

>

<?php echo $row['task']; ?>

</label>

</div>

<?php } ?>

<button name="save">
Save Progress
</button>

</form>

<a class="logout" href="logout.php">
Logout
</a>

</div>

</body>
</html>