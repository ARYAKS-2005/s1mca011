<?php
$conn=mysqli_connect("localhost","root","","COLLEGE");
if(!$conn){
die("Connection failed:".mysqli_connect_error());
}
$sql="SELECT * FROM student";
$result=mysqli_query($conn,$sql);
echo "<h2>Student Details</h2>";
echo "<table border='1' cellpadding='10' cellspacing='0'>";
echo "<tr><th>ID</th><th>Name</th><th>Age</th><th>Course</th></tr>";
if(mysqli_num_rows($result)>0){
while($row=mysqli_fetch_assoc($result)){
echo "<tr>";
echo "<td>".$row['id']."</td>";
echo "<td>".$row['name']."</td>";
echo "<td>".$row['age']."</td>";
echo "<td>".$row['course']."</td>";
echo "</tr>";
}
}
echo "</table>";
mysqli_close($conn);
?>
