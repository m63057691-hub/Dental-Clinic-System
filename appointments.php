<?php
include "db.php";
include "header.php";


$sql = "SELECT appointments.id,
patients.name AS patient,
doctors.name AS doctor,
appointment_date
FROM appointments
JOIN patients ON appointments.patient_id = patients.id
JOIN doctors ON appointments.doctor_id = doctors.id";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Appointments</title>
<link rel="stylesheet" href="css/style.css" />
    <script src="js/script.js"></script>
<style>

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
    padding-top: 50px;
}
a{
    background-color: #2c3e50;
    color: white;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 5px;
}

a:hover{
    background-color: #2c3e50;
}
button{
    background-color:#2c3e50;
}
input{
width:60%;
padding:10px;
margin:10px 0;
}
button{
padding:8px 15px;
background:#2c3e50;
color:white;
border:none;
cursor:pointer;
transition:0.3s;
}

button:hover{
transform:scale(1.05);
background:#406080;
}
</style>
</head>

<body>

<h2>Appointments List</h2>

<a href="add_appointment.php">Add Appointment</a>
<input type="text" id="searchAppoimtment" 
onkeyup="searchTable('searchAppoimtment','AppoimtmentTable')" 
placeholder="Search Appoimtment">
<table id="AppoimtmentTable">
    <button onclick="toggleSidebar()">☰</button>
<table id="myTable">

<thead>
<tr>
<th>ID</th>
<th>Patient</th>
<th>Doctor</th>
<th>Date</th>
<th>Actions</th>
</tr> 
</thead>

<tbody>

<?php
while($row = $result->fetch_assoc()){
echo "<tr>";
echo "<td>".$row['id']."</td>";
echo "<td>".$row['patient']."</td>";
echo "<td>".$row['doctor']."</td>";
echo "<td>".$row['appointment_date']."</td>";

echo "<td>
<a href='edit_appointment.php?id=".$row['id']."'><button>Edit</button></a> |
<a href='delete_appointment.php?id=".$row['id']."'><button>Delete</button></a>
</td>";

echo "</tr>";
} 

?>

</tbody>

</table>

</body>
</html>
<?php include "footer.php"; ?>