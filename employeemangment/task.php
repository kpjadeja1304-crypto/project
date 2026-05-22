<?php

session_start();

if(!isset($_SESSION['admin']))
{
    header("Location:login.php");
}

$conn = mysqli_connect("localhost","root","","company");

$id = $_GET['id'];

/* DELETE TASK */

if(isset($_GET['delete']))
{
    $deleteid = $_GET['delete'];

    mysqli_query($conn,

    "DELETE FROM tasks
    WHERE id='$deleteid'");

    header("Location:task.php?id=$id");
}

/* UPDATE TASK */

if(isset($_POST['update']))
{
    $taskid = $_POST['taskid'];
    $task = $_POST['task'];

    mysqli_query($conn,

    "UPDATE tasks
    SET task='$task'

    WHERE id='$taskid'");

    $msg = "Task Updated Successfully";
}

/* ADD TASK */

if(isset($_POST['save']))
{
    $tasks = explode(",", $_POST['task']);

    foreach($tasks as $t)
    {
        $task = trim($t);

        if($task != "")
        {
            mysqli_query($conn,

            "INSERT INTO tasks
            (employee_id,task,status)

            VALUES
            ('$id','$task','0')");
        }
    }

    $msg = "Tasks Added Successfully";
}

/* FETCH TASKS */

$data = mysqli_query($conn,

"SELECT * FROM tasks
WHERE employee_id='$id'");

?>

<!DOCTYPE html>
<html>
<head>
<title>Assign Tasks</title>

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

/* MAIN BOX */

.box{
    max-width:1000px;
    margin:auto;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(20px);
    padding:35px;
    border-radius:25px;
    box-shadow:0 10px 30px rgba(0,0,0,0.3);
}

/* HEADER */

.top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

h2{
    font-size:32px;
    font-weight:700;
}

/* BACK BUTTON */

.back-btn{
    background:#2563eb;
    color:white;
    padding:12px 22px;
    text-decoration:none;
    border-radius:12px;
    font-weight:600;
    transition:0.3s;
}

.back-btn:hover{
    background:#1d4ed8;
}

/* MESSAGE */

.msg{
    background:#16a34a;
    padding:15px;
    border-radius:12px;
    margin-bottom:25px;
    text-align:center;
    font-weight:600;
}

/* ADD TASK */

textarea{
    width:100%;
    height:130px;
    padding:15px;
    border:none;
    border-radius:14px;
    background:rgba(255,255,255,0.08);
    color:white;
    font-size:15px;
    outline:none;
    resize:none;
}

textarea::placeholder{
    color:#cbd5e1;
}

/* BUTTON */

.main-btn{
    padding:14px 28px;
    border:none;
    border-radius:12px;
    background:linear-gradient(135deg,#2563eb,#7c3aed);
    color:white;
    cursor:pointer;
    margin-top:18px;
    font-weight:600;
    font-size:15px;
    transition:0.3s;
}

.main-btn:hover{
    transform:translateY(-2px);
}

/* TASK CARD */

.task{
    background:rgba(255,255,255,0.05);
    padding:18px;
    border-radius:18px;
    margin-top:20px;
}

/* TASK FORM */

.task form{
    display:grid;
    grid-template-columns:1fr 130px 130px;
    gap:15px;
    align-items:center;
}

/* INPUT */

.task input{
    width:100%;
    padding:14px;
    border:none;
    border-radius:12px;
    background:rgba(255,255,255,0.08);
    color:white;
    outline:none;
    font-size:15px;
}

/* UPDATE BUTTON */

.update-btn{
    background:linear-gradient(135deg,#2563eb,#7c3aed);
    border:none;
    padding:14px;
    border-radius:12px;
    color:white;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

.update-btn:hover{
    transform:translateY(-2px);
}

/* DELETE BUTTON */

.delete{
    background:#dc2626;
    padding:14px;
    border-radius:12px;
    text-decoration:none;
    color:white;
    text-align:center;
    font-weight:600;
    transition:0.3s;
}

.delete:hover{
    background:#b91c1c;
}

/* RESPONSIVE */

@media(max-width:768px)
{
    body{
        padding:20px;
    }

    .top{
        flex-direction:column;
        gap:15px;
        align-items:flex-start;
    }

    .task form{
        grid-template-columns:1fr;
    }

    .update-btn,
    .delete{
        width:100%;
    }

    .main-btn{
        width:100%;
    }
}

</style>

</head>
<body>

<div class="box">

<div class="top">

<h2>Assign Tasks</h2>

<a href="index.php" class="back-btn">

← Back

</a>

</div>

<?php if(isset($msg)) { ?>

<div class="msg">

<?php echo $msg; ?>

</div>

<?php } ?>

<!-- ADD TASK -->

<form method="POST">

<textarea name="task"

placeholder="Example:
Design Login Page, Create API, Fix Navbar, Add Database"

required></textarea>

<button class="main-btn" name="save">

Add Tasks

</button>

</form>

<!-- TASK LIST -->

<?php while($row=mysqli_fetch_assoc($data)) { ?>

<div class="task">

<form method="POST">

<input type="hidden"
name="taskid"
value="<?php echo $row['id']; ?>">

<input type="text"
name="task"
value="<?php echo $row['task']; ?>">

<button class="update-btn" name="update">

Update

</button>

<a class="delete"

href="task.php?id=<?php echo $id; ?>&delete=<?php echo $row['id']; ?>">

Delete

</a>

</form>

</div>

<?php } ?>

</div>

</body>
</html>