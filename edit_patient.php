<?php
include "db.php";
include "header.php";


if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql = "SELECT * FROM patients WHERE id=$id";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
}

if(isset($_POST['submit'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $age = $_POST['age'];

    $sql = "UPDATE patients SET name='$name', phone='$phone', age='$age' WHERE id=$id";
    $conn->query($sql);
    header("Location: patients.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Patient</title>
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

</style>
</head>
<body>

<h2>Edit Patient</h2>
<div class="box" style="width:300px;margin-left:250px ">
<form method="POST">
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<label>Name</label><br>
<input type="text" name="name" value="<?php echo $row['name']; ?>" required><br><br>

<label>Phone</label><br>
<input type="text" name="phone" value="<?php echo $row['phone']; ?>" required><br><br>

<label>Age</label><br>
<input type="number" name="age" value="<?php echo $row['age']; ?>" required><br><br>

<button type="submit" name="submit">Update Patient</button>
</form>
</div>
</body>
</html>
<?php include "footer.php"; ?>