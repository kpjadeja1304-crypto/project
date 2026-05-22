<?php
session_start();

$conn = mysqli_connect("localhost","root","","company");

if(isset($_POST['login']))
{
    $email = $_POST['email'];
    $password = $_POST['password'];

    /* ADMIN LOGIN */

    if($email=="admin@gmail.com" && $password=="123")
    {
        $_SESSION['admin']="admin";

        header("Location:index.php");
    }

    /* EMPLOYEE LOGIN */

    else
    {
        $query = mysqli_query($conn,

        "SELECT * FROM employees
        WHERE email='$email'
        AND password='$password'");

        $employee = mysqli_fetch_assoc($query);

        if($employee)
        {
            $_SESSION['employee']=$employee;

            header("Location:employee.php");
        }
        else
        {
            echo "Invalid Login";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:#0f172a;
}

.box{
    width:420px;
    background:rgba(255,255,255,0.08);
    padding:40px;
    border-radius:25px;
    backdrop-filter:blur(20px);
}

h2{
    color:white;
    text-align:center;
    margin-bottom:30px;
}

input{
    width:100%;
    padding:15px;
    margin-top:15px;
    border:none;
    border-radius:12px;
    background:rgba(255,255,255,0.08);
    color:white;
}

button{
    width:100%;
    padding:15px;
    margin-top:20px;
    border:none;
    border-radius:12px;
    background:linear-gradient(135deg,#2563eb,#7c3aed);
    color:white;
    cursor:pointer;
}

</style>

</head>
<body>

<div class="box">

<h2>Login</h2>

<form method="POST">

<input type="email" name="email"
placeholder="Enter Email" required>

<input type="password" name="password"
placeholder="Enter Password" required>

<button name="login">
Login
</button>

</form>

</div>

</body>
</html>