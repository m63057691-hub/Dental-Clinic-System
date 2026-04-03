<?php
include "db.php";
include "header.php";


$sql = "SELECT * FROM doctors";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Doctors</title>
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
background: #406080;
}
</style>
</head>

<body>

<h2>Doctors List</h2>

<a href="add_doctor.php">Add Doctor</a>
<input type="text" id="searchDoctor" 
onkeyup="searchTable('searchDoctor','doctorTable')" 
placeholder="Search Doctor">

<table id="doctorTable">
    <button onclick="toggleSidebar()">☰</button>
<table id="myTable">

<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Specialization</th>
<th>Phone</th>
<th>Actions</th>
</tr>
</thead>

<tbody>

<?php
while($row = $result->fetch_assoc()){
?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['specialization']; ?></td>
<td><?php echo $row['phone']; ?></td>

<td>
<a href="edit_doctor.php?id=<?php echo $row['id']; ?>">Edit</a>
<a href="delete_doctor.php?id=<?php echo $row['id']; ?>">Delete</a>
</td>

</tr>

<?php } ?>

</tbody>

</table>
</body>
</html>
<?php include "footer.php"; ?>