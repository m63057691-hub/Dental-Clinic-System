<?php
include "db.php";
include "header.php";


if(isset($_POST['submit'])){

$name = $_POST['name'];
$phone = $_POST['phone'];
$age = $_POST['age'];

$sql = "INSERT INTO patients (name,phone,age) VALUES ('$name','$phone','$age')";

$conn->query($sql);

header("Location: patients.php");

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Patient</title>
<link rel="stylesheet" href="css/style.css" />

<style>
    body{
font-family: Arial;
background:#f0f2f5;
align-items:center;
height:100vh;
}

table{
width:60%;
margin:auto;
border-collapse:collapse;
}

th,td{
border:1px solid black;
padding:20px;
text-align:center;
}

h2{
text-align: center;
}
.box{
    text-align: center;
    width: 300px;
    margin-left: 250px;
        padding: 40px;
    width: 300px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    background: #2c3e50;
    color: white;
}
input{
width:100%;
padding:10px;
margin:10px 0;
}

button{
width:100%;
padding:10px;
background:#2c7be5;
color:white;
border:none;
border-radius:5px;
cursor:pointer;
}
button{
padding:8px 15px;
background:#3498db;
color:white;
border:none;
cursor:pointer;
transition:0.3s;
}

button:hover{
transform:scale(1.05);
background:#2980b9;
}
</style>
</head>

<body>

<h2>Add Patients</h2>
<div class="box" style="width:300px;margin-left:250px ">
<form method="POST">

<label>Name</label><br>
<input type="text" name="name" required><br><br>

<label>Phone</label><br>
<input type="text" name="phone" required><br><br>

<label>Age</label><br>
<input type="number" name="age" required><br><br>

<button type="submit" name="submit">Add Patient</button>

</form>
</div>
</body>
</html>
<?php include "footer.php"; ?>