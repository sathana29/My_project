<?php
    $con = mysqli_connect("localhost","root","","library_management_system");
    $IDN = $_POST['idn'];
    $Name = $_POST['Name'];
    $author = $_POST['author'];
    $stock = $_POST['stock'];
    $sql="update books set IDN = '$IDN',Name='$Name',author='$author',Stock='$stock' where IDN='$IDN';";
    $sr = mysqli_query($con, $sql);

    if ($sr){
       header('Location: dashboard.php');
    }
?>