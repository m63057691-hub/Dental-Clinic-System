<!DOCTYPE html>
<html>

<head>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
color:white;
position:fixed;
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
background:white;
padding:30px;
margin:20px;
width:200px;
box-shadow:0 0 10px rgba(0,0,0,0.2);
border-radius:10px;
text-align:center;
}

</style>

</head>

<body>

<div id="loader"></div>

<div class="container">

<div class="sidebar">

<h2>Dental Clinic</h2>

<a href="dashboard.php">Dashboard</a>
<a href="patients.php">Patients</a>
<a href="doctors.php">Doctors</a>
<a href="appointments.php">Appointments</a>
<a href="login.php">Logout</a>

</div>

<div class="main">