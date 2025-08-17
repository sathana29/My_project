<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
</body>
</html>
<?php
$con = mysqli_connect("localhost","root","","library_management_system");
if(isset($_POST['delete'])){
    $value = $_POST['get'];
   
    $sqla = "delete FROM M_B_base where IDN='$value'";
    $sra = mysqli_query($con, $sqla);
if($sra){
    $sql = "delete FROM books where IDN='$value'";
    $sr = mysqli_query($con, $sql);
    if($sr){
       header('Location: dashboard.php');
}
}
}

if(isset($_POST['search'])){
$con = mysqli_connect("localhost","root","","library_management_system");
$search = $_POST['search'];
$sql = "SELECT IDN,Name,author,Stock FROM books where IDN='$search'";
$result = mysqli_query($con, $sql);
echo '<script type="text/javascript">document.getElementById("dashbox").style.display = "none";</script>';
if ($result) {
    echo '<br><br><br><br><br><br><br><br><br><br><br>
    <table>
            <tr>
                <th>IDN</th>
                <th>Name</th>
                <th>Author</th>
                <th>Stock</th>
            </tr>';
    while ($row = mysqli_fetch_assoc($result)) {
        $idn = $row['IDN'];
        $Name = $row['Name'];
        $author = $row['author'];
        $Stock = $row['Stock'];
        // <button type="submit" name="bookaddsubmit">ADD</button></form>';
       
        echo "<tr>
            <div class='add'>
            <form class='signin-form' action='editpress.php' method='POST'>
            <td>$idn<input type='text' id='username' value='$idn' name='idn' hidden></td>
            <td><input type='text' id='username' name='Name' value='$Name' required></td>
                <td><input type='text' id='username' value='$author' name='author' required></td>
                <td><select name='stock' class='selectstok' ><option value='available'>available</option><option value='unavailable'>unavailable</option></select></td>
                <input type='submit' class='done' value='Done' name='submit'></form>
                </div>
              </tr><form action='' method='POST' >
              <input type='submit' class='delete' value='Delete' name='delete'>
              <input type='text' value='$idn' name='get' hidden> </form> 
            ";
       
    }
    echo '</table>';
    
} 
}
// Close the database connection

 


?>
