<?php
$msg="";
if(isset($_POST['btn'])){
 $name=$_POST['nametxt'];
 $gender=$_POST['gtxt'];
 $html=$_POST['htmltxt'];
 $css=$_POST['csstxt'];
 $php=$_POST['phptxt'];

 $file="stu_list.txt";
 if(file_exists($file))
  $data="\n$name; $gender; $html; $css; $php";
 else
  $data="$name; $gender; $html; $css; $php";
 file_put_contents($file, $data,FILE_APPEND);
 $msg="One Record Inserted.";
}
?>
<!DOCTYPE html>
<html>
<head>
 <title>PHP Add Data into file</title>
</head>
<body>
<h1>Register Students</h1>
<form method="post">
<table>
 <tr>
  <td>Name</td>
  <td><input type="text" name="nametxt" size="40"></td>
 </tr>
 <tr>
  <td>Gender</td>
  <td><input type="radio" name="gtxt" value="Male" checked>Male
   <input type="radio" name="gtxt" value="Female">Female
  </td>
 </tr>
 <tr>
  <td>HTML</td>
  <td><input type="text" name="htmltxt" size="40"></td>
 </tr>
 <tr>
  <td>CSS</td>
  <td><input type="text" name="csstxt" size="40"></td>
 </tr>
 <tr>
  <td>PHP</td>
  <td><input type="text" name="phptxt" size="40"></td>
 </tr>
 <tr>
  <td></td>
  <td><input type="submit" name="btn" value="Add Student"></td>
 </tr>
</table>
</form>
<?php echo $msg?>
<h2>Student List</h2>
<table border="1" cellpadding="5" cellspacing="0">
 <tr>
  <th>No</th>
  <th>Student Name</th>
  <th>Gender</th>
  <th>HTML</th>
  <th>CSS</th>
  <th>PHP</th>
 </tr>
<?php
if(file_exists("stu_list.txt")){
 $handle=fopen("stu_list.txt","r");
 $i=1;
 while(!feof($handle)){
  $rw=explode(";",fgets($handle));
  echo "<tr>";
  echo "<td>".$i++;
  echo "<td>".$rw[0];
  echo "<td>".$rw[1];
  echo "<td>".$rw[2];
  echo "<td>".$rw[3];
  echo "<td>".$rw[4];
  echo "</tr>";
 }
 fclose($handle);
}
?>
</table>
</body>
</html>