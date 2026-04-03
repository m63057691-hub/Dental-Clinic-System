<?php
include "db.php";
include "header.php";


$id = $_GET['id'];

$patients = $conn->query("SELECT * FROM patients");
$doctors = $conn->query("SELECT * FROM doctors");
$data = $conn->query("SELECT * FROM appointments WHERE id=$id")->fetch_assoc();

if(isset($_POST['submit'])){

$patient = $_POST['patient_id'];
$doctor = $_POST['doctor_id'];
$date = $_POST['date'];

$sql = "UPDATE appointments 
SET patient_id='$patient', doctor_id='$doctor', appointment_date='$date'
WHERE id=$id";

$conn->query($sql);

header("Location: appointments.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Appointment</title>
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
select{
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

</style>
</head>
<body>
<h2>Edit Appointment</h2>
<form class = "box" method="POST">

Patient<br>
<select name="patient_id">
<?php
while($p = $patients->fetch_assoc()){
echo "<option value='".$p['id']."'>".$p['name']."</option>";
}
?>
</select>

<br><br>

Doctor<br>
<select name="doctor_id">
<?php
while($d = $doctors->fetch_assoc()){
echo "<option value='".$d['id']."'>".$d['name']."</option>";
}
?>
</select>

<br><br>

Date<br>
<input type="date" name="date" value="<?php echo $data['appointment_date']; ?>">

<br><br>

<button type="submit" name="submit">Update</button>

</form>
</body>
</html>
<?php include "footer.php"; ?>