<?php
include "db.php";

$doctors = $conn->query("SELECT * FROM doctors");
$patients = $conn->query("SELECT * FROM patients");
$appointments = $conn->query("SELECT * FROM appointments");

$doctors_count = $doctors->num_rows;
$patients_count = $patients->num_rows;
$appointments_count = $appointments->num_rows;
?>

<!DOCTYPE html>
<html>

<head>

<title>Dental Clinic System</title>

<script src="js/script.js"></script>

<style>

body{
margin:0;
font-family:Arial;
background:#f4f4f4;
}

.sidebar{
width:200px;
height:100vh;
background:#2c3e50;
position:fixed;
color:white;
}

.sidebar h2{
text-align:center;
padding:20px;
border-bottom:1px solid #444;
}

.sidebar a{
display:block;
color:white;
padding:12px 20px;
text-decoration:none;
transition:0.3s;
}

.sidebar a:hover{
background:#34495e;
padding-left:30px;
}

.main{
margin-left:200px;
padding:20px;
}

.card{
display:inline-block;
width:200px;
background:white;
padding:20px;
margin:20px;
border-radius:10px;
text-align:center;
box-shadow:0 4px 10px rgba(0,0,0,0.1);
transition:0.3s;
}

.card:hover{
transform:translateY(-8px);
box-shadow:0 10px 20px rgba(0,0,0,0.15);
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

.dark-mode{
background:#1e1e1e;
color:black;
}

</style>

</head>

<body>

<div class="sidebar">

<h2>Dental Clinic</h2>

<a href="dashboard.php">Dashboard</a>
<a href="patients.php">Patients</a>
<a href="doctors.php">Doctors</a>
<a href="appointments.php">Appointments</a>
<a href="login.php">Logout</a>

</div>

<div class="main">

<button onclick="toggleDarkMode()">Dark Mode</button>

<h1>Dashboard</h1>

<div class="card">
<h2><?php echo $patients_count; ?></h2>
<p>Total Patients</p>
</div>

<div class="card">
<h2><?php echo $appointments_count; ?></h2>
<p>Total Appointments</p>
</div>

<div class="card">
<h2><?php echo $doctors_count; ?></h2>
<p>Total Doctors</p>
</div>

</div>

</body>
</html>