
<?php

$conn = mysqli_connect("localhost","root","","company");

$id = $_GET['id'];

$data = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT * FROM employees WHERE id='$id'"));

if(isset($_POST['update']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $qualification = $_POST['qualification'];
    $experience = $_POST['experience'];

    mysqli_query($conn,"UPDATE employees SET
    name='$name',
    email='$email',
    mobile='$mobile',
    qualification='$qualification',
    experience='$experience'
    WHERE id='$id'");

    header("Location:index.php");
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Employee</title>

<style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:#0f172a;
    overflow:hidden;
    position:relative;
}

/* BACKGROUND EFFECT */

body::before{
    content:'';
    position:absolute;
    width:400px;
    height:400px;
    background:#2563eb;
    border-radius:50%;
    top:-120px;
    left:-120px;
    filter:blur(120px);
    opacity:0.5;
}

body::after{
    content:'';
    position:absolute;
    width:350px;
    height:350px;
    background:#7c3aed;
    border-radius:50%;
    bottom:-120px;
    right:-120px;
    filter:blur(120px);
    opacity:0.5;
}

/* MAIN BOX */

.box{
    width:100%;
    max-width:500px;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(20px);
    border:1px solid rgba(255,255,255,0.1);
    padding:40px;
    border-radius:30px;
    box-shadow:0 15px 40px rgba(0,0,0,0.35);
    position:relative;
    z-index:10;
}

/* TITLE */

.box h2{
    color:white;
    text-align:center;
    margin-bottom:30px;
    font-size:32px;
    font-weight:700;
}

/* INPUT GROUP */

.input-group{
    margin-bottom:20px;
}

.input-group input{
    width:100%;
    padding:16px 18px;
    border:none;
    outline:none;
    border-radius:16px;
    background:rgba(255,255,255,0.08);
    color:white;
    font-size:15px;
    transition:0.3s;
    border:1px solid transparent;
}

.input-group input::placeholder{
    color:#cbd5e1;
}

.input-group input:focus{
    border-color:#3b82f6;
    box-shadow:0 0 20px rgba(59,130,246,0.35);
    background:rgba(255,255,255,0.12);
}

/* BUTTON */

button{
    width:100%;
    padding:16px;
    border:none;
    border-radius:16px;
    background:linear-gradient(135deg,#2563eb,#7c3aed);
    color:white;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
    transition:0.4s;
    margin-top:10px;
    box-shadow:0 10px 25px rgba(37,99,235,0.4);
}

button:hover{
    transform:translateY(-3px);
    box-shadow:0 15px 35px rgba(124,58,237,0.5);
}

/* RESPONSIVE */

@media(max-width:600px){

    .box{
        margin:20px;
        padding:30px 20px;
    }

    .box h2{
        font-size:26px;
    }

}

</style>

</head>
<body>

<div class="box">

<h2>Edit Employee</h2>

<form method="POST">

<div class="input-group">
<input type="text" name="name"
value="<?php echo $data['name']; ?>"
placeholder="Enter Name">
</div>

<div class="input-group">
<input type="email" name="email"
value="<?php echo $data['email']; ?>"
placeholder="Enter Email">
</div>

<div class="input-group">
<input type="text" name="mobile"
value="<?php echo $data['mobile']; ?>"
placeholder="Mobile Number">
</div>

<div class="input-group">
<input type="text" name="qualification"
value="<?php echo $data['qualification']; ?>"
placeholder="Qualification">
</div>

<div class="input-group">
<input type="text" name="experience"
value="<?php echo $data['experience']; ?>"
placeholder="Experience">
</div>

<button name="update">
Update Employee
</button>

</form>

</div>

</body>
</html>
