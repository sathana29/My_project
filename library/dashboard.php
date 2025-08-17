
<?php
$errorcase = "noncase";

if(isset($_POST['recovery'])){
    $Username = $_POST['UserName'];
    $Password= $_POST['Password'];
    $Phone = $_POST['phone'];
    $con = mysqli_connect("localhost","root","","library_management_system");
    $sql1 = "select Mobile from admin ;";
        $result1 = mysqli_query($con,$sql1);
        $check1 = mysqli_num_rows($result1);
        if ($check1>0){
      
         while ($row = mysqli_fetch_assoc($result1)){
            $Moblie=$row['Mobile'];
         }
        }
    if ($Moblie==$Phone){
        
        $sql="update admin set UName = '$Username' , Password = '$Password' where Mobile='$Phone';";
        $sr = mysqli_query($con, $sql);
        echo '<script>alert("Successfully Updated")</script>';
    }
    else{
        $errorcase = 'case';
    }
}
if(isset($_POST['returnbook'])){
        $SIndex = $_POST['SIndex'];
        $IDN= $_POST['IDN'];
       
        // add index 
        $con = mysqli_connect("localhost","root","","library_management_system");
        $sql1 = "select Stock from books where IDN='$IDN';";
            $result1 = mysqli_query($con,$sql1);
            $check1 = mysqli_num_rows($result1);
            if ($check1>0){
          
             while ($row = mysqli_fetch_assoc($result1)){
                         $Stock=$row['Stock'];
                         
                  }
            
                }
           
            if ($Stock=="unavailable"){
            $sql="update members set IDN = NULL where SIndex=$SIndex;";
            $sr = mysqli_query($con, $sql);
            $sql="update books set Stock='available' where IDN='$IDN';";
            $sr = mysqli_query($con, $sql);
            $date = date("Y-m-d");
            $sql= "update M_B_base set RDate='$date' where IDN='$IDN';";
            $sr = mysqli_query($con, $sql);
         }
         

        }






if(isset($_POST['givebook'])){
    
        $SIndex = $_POST['SIndex'];
        $IDN= $_POST['IDN'];
       
        // add index 
        $con = mysqli_connect("localhost","root","","library_management_system");
        $sql1 = "select Stock from books where IDN='$IDN';";
            $result1 = mysqli_query($con,$sql1);
            $check1 = mysqli_num_rows($result1);
            if ($check1>0){
          
             while ($row = mysqli_fetch_assoc($result1)){
                         $Stock=$row['Stock'];
                         
                  }
            
                }
           

                
                // $sql2 = "SELECT RDate FROM M_B_base where SIndex='$SIndex'";
                //     $result2 = mysqli_query($con, $sql2);
                //      if ($result2) {
                //         while ($row2 = mysqli_fetch_assoc($result2)) {
                //             $RDate = $row2['RDate'];
                //         }
                //     }
                
            $sql2 = "SELECT SName FROM members where SIndex=$SIndex;";
                    
            $result2 = mysqli_query($con, $sql2);
            if ($result2) {
               while ($row2 = mysqli_fetch_assoc($result2)) {
                            $SName = $row2['SName'];
            
            
                   
            
            if ($Stock=="available"){
            $sql="update members set IDN='$IDN' where SIndex=$SIndex;";
            $sr = mysqli_query($con, $sql);
            $sql="update books set Stock='unavailable' where IDN='$IDN';";
            $sr = mysqli_query($con, $sql);
            $date = date("Y-m-d");
            $sql= "insert into M_B_base (SIndex,IDN,BDate) values ($SIndex,'$IDN','$date')";
            $sr = mysqli_query($con, $sql);
            
         }
        
         else{
            echo "<div class='error' ><div class='error_box'><h1><font color='red'>Something Went to wrong</font></h1></div></div>";
            $errorcase = 'case';
            
            echo '<script>alert("This book is not available")</script>';
        }
    }
        
        }
         else{
            echo "<div class='error' ><div class='error_box'><h1><font color='red'>Something Went to wrong</font></h1></div></div>";
            $errorcase = 'case';
            echo '<script>alert("Wrong Student Index")</script>';
        }
        

        }
    
       
        


if(isset($_POST['studentaddsubmit'])){
$SName = $_POST['SName'];
$phone= $_POST['Phone'];
$address = $_POST['Address'];
// add index 
$con = mysqli_connect("localhost","root","","library_management_system");
$sql1 = "select * from members;";
    $result1 = mysqli_query($con,$sql1);
    $check1 = mysqli_num_rows($result1);
    if ($check1>0){
  
     while ($row = mysqli_fetch_assoc($result1)){
		 $index=$row['SIndex'];
		 
	  }
    $ind=$index+1;
        }
   
    
    $sql="insert into members(SIndex, SName, Address, PHN) values ('$ind','$SName','$address','$phone');";
    $sr = mysqli_query($con, $sql);


 }
 if(isset($_POST['bookaddsubmit'])){
        $Name = $_POST['Name'];
$idn = $_POST['idn'];
$author = $_POST['author'];
$stock = $_POST['stock'];
$Publication = $_POST['Publication'];



    $con = mysqli_connect("localhost","root","","library_management_system");
    
    $sql="insert into books(IDN,Name,author,Stock,Publication) values ('$idn','$Name','$author','$stock','$Publication');";
    $sr = mysqli_query($con, $sql);


 }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" type="text/css" href="logstyle.css">
    <link rel="stylesheet" type="text/css" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DashBoard</title>
</head>
<body>
<a href="log.php" class="logout">Logout</a>
<div class="bar">
        <header>DashBoard</header>
        <ul>
            <li><a onclick="active()" id="tab"  href="#">Add Member</a></li>
            <li><a onclick="active1()" id="tab1" href="#">Add Books</a></li>
            <li><a href="#" id="tab2" onclick="active2()">Give Books</a></li>
            <li><a href="#" id="tab3" onclick="active3()">Books</a></li>
            <li><a href="#" id="tab4" onclick="active4()">Return Books</a></li>
            <li><a href="#" id="tab5" onclick="active5()">Members</a></li>
            <li ><a href="#" id="tab6" onclick="active6()">M-B Base</a></li>
            <li ><a href="#" id="tab7" onclick="active7()">Account</a></li>
        </ul>
</div>
<?php
$count=0;
$countS=0;
$giveBooks = 0;
$con = mysqli_connect("localhost","root","","library_management_system");
$sql1 = "select Stock from books;";
    $result1 = mysqli_query($con,$sql1);
    $check1 = mysqli_num_rows($result1);
    if ($check1>0){
  
     while ($row = mysqli_fetch_assoc($result1)){
                 $Stock=$row['Stock'];
                 $giveBooks = $giveBooks+1;
                 if ($Stock=="available"){
                    $count = $count+1;
                 }

                 
          }
    
        }
$sql1 = "select SIndex from members;";
    $result1 = mysqli_query($con,$sql1);
    $check1 = mysqli_num_rows($result1);
    if ($check1>0){
  
     while ($row = mysqli_fetch_assoc($result1)){
                 $SIndex=$row['SIndex'];
                 $countS = $countS+1;
                 

                 
          }
    
        }
   
   
 
?>

<!-- <a class="books">Available Books : <?php echo $count; ?></a>$giveBooks -->
<div class="dashbox" id="dashbox">
    <img src="image.png" alt="">
    <a class="members">All Books : <?php echo $giveBooks; ?></a><br><br><br>
    <a class="members">Available Books : <?php echo $count; ?></a><br><br><br>
    <a class="members">Members : <?php echo $countS; ?></a><br><br><br>
    <a class="members">Borrow Books : <?php echo $giveBooks-$count; ?></a><br><br><br><br>
    <a class="books" onclick="active()" id="tab"  href="#">Add Member</a>&nbsp;&nbsp;&nbsp;&nbsp;
    <a class="books" onclick="active1()" id="tab1" href="#">Add Books</a>&nbsp;&nbsp;&nbsp;&nbsp;
    <a class="books"  href="#" id="tab2" onclick="active2()">Give Books</a>&nbsp;&nbsp;&nbsp;&nbsp;
    <a class="books" href="#" id="tab4" onclick="active4()">Return Books</a>
</div>
<?php
if ($errorcase == "case"){
echo "<div class='error' ><div class='error_box'><h1><font color='red'>Something Went to wrong</font></h1></div></div>";
}
$errorcase = "noncase";
?>
<div class="signin-container" id="add"></div>
<script>document.getElementById('add').style='display:none';</script>
<div  id="adds"><div>
<script type="text/javascript">
    function active() {
        document.getElementById('dashbox').style='display:none';
        document.getElementById('adds').innerHTML='';
        document.getElementById('add').style='padding:20px';
        document.getElementById('add').style='width:300px';
              document.getElementById('tab').style='background:#031822';
              document.getElementById('tab1').style='background:#042331';
                document.getElementById('tab2').style='background:#042331';
                document.getElementById('tab3').style='background:#042331';
                document.getElementById('tab4').style='background:#042331';
                document.getElementById('tab5').style='background:#042331';
                document.getElementById('tab6').style='background:#042331';
              
              document.getElementById('add').innerHTML='<h2>Add Member</h2><form class="signin-form" action="" method="POST"> <label for="username">Full Name</label><input type="text" id="username" name="SName" required><label for="username">Address</label><input type="text" id="username" name="Address" required><label for="username">Phone Number | whatsapp</label><input type="tel" id="username" name="Phone" required><button type="submit" name="studentaddsubmit">ADD</button></form>';
                      
    }
    function active1() {
        document.getElementById('dashbox').style='display:none';
        document.getElementById('adds').innerHTML='';
        document.getElementById('add').style='padding:20px';
        document.getElementById('add').style='width:300px';
        document.getElementById('tab1').style='background:#031822';
        document.getElementById('tab').style='background:#042331';
        document.getElementById('tab2').style='background:#042331';
        document.getElementById('tab3').style='background:#042331';
        document.getElementById('tab4').style='background:#042331';
        document.getElementById('tab5').style='background:#042331';
        document.getElementById('tab6').style='background:#042331';
        document.getElementById('add').innerHTML='<h2>Add Book</h2><form class="signin-form" action="" method="POST"><label for="username">Full Name</label><input type="text" id="username" name="Name" required><label for="username">Index</label><input type="text" id="username" name="idn" required><label for="username">author</label><input type="text" id="username" name="author" required><label for="Publication">Publication</label><input type="text" id="username" name="Publication" required><label >Stock</label><select name="stock" class="selectstok" ><option value="available">available</option><option value="unavailable">unavailable</option></select><button type="submit" name="bookaddsubmit">ADD</button></form>';
        document.getElementById('search').innerHTML='';
}
function press() {
    // document.getElementById('add').style='body:#031822';
    //     document.getElementById('tab3').style='background:#031822';
    //     document.getElementById('tab').style='background:#042331';
    //     document.getElementById('tab1').style='background:#042331';
    //     document.getElementById('tab2').style='background:#042331';
    //     document.getElementById('tab4').style='background:#042331';
    //     document.getElementById('tab5').style='background:#042331';
    //     document.getElementById('add').style='width:0px';
    //     document.getElementById('add').style='padding:0px';
    //     document.getElementById('add').innerHTML='';
    //     var xhr = new XMLHttpRequest();
    // xhr.onreadystatechange = function() {
    //     if (xhr.readyState == 4 && xhr.status == 200) {
    //         // Update the content of 'adds' div with the retrieved data
    //         document.getElementById('adds').innerHTML = xhr.responseText;
    //     }
    // };
    // xhr.open("GET", "get_books.php", true);
    // xhr.send();
       
}
function active2() {
    document.getElementById('dashbox').style='display:none';
        document.getElementById('adds').innerHTML='';
        document.getElementById('add').style='padding:20px';
        document.getElementById('add').style='width:300px';
        document.getElementById('tab2').style='background:#031822';
        document.getElementById('tab').style='background:#042331';
        document.getElementById('tab1').style='background:#042331';
        document.getElementById('tab3').style='background:#042331';
        document.getElementById('tab4').style='background:#042331';
        document.getElementById('tab5').style='background:#042331';
        document.getElementById('tab6').style='background:#042331';
        document.getElementById('add').innerHTML='<h2>Give Book</h2><form class="signin-form" action="" method="POST"><label for="username">Student Index</label><input type="text" id="username" name="SIndex" required><label for="username">Book Index</label><input type="text" id="username" name="IDN" required><button type="submit" name="givebook">ADD</button> </form>';
        document.getElementById('search').innerHTML='';
        document.getElementById('dashbox').style='display:none';
}
function active3() {
    document.getElementById('dashbox').style='display:none';
        document.getElementById('add').style='body:#031822';
        document.getElementById('tab3').style='background:#031822';
        document.getElementById('tab').style='background:#042331';
        document.getElementById('tab1').style='background:#042331';
        document.getElementById('tab2').style='background:#042331';
        document.getElementById('tab4').style='background:#042331';
        document.getElementById('tab5').style='background:#042331';
        document.getElementById('tab6').style='background:#042331';
        document.getElementById('add').style='width:0px';
        document.getElementById('add').style='padding:0px';
        document.getElementById('add').innerHTML='';
        var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function() {
        if (xhr.readyState == 4 && xhr.status == 200) {
            // Update the content of 'adds' div with the retrieved data
            document.getElementById('adds').innerHTML = xhr.responseText;
        }
    };
    xhr.open("GET", "get_books.php", true);
    xhr.send();
    
       
    
}

function active4() {
    document.getElementById('dashbox').style='display:none';
        document.getElementById('adds').innerHTML='';
        document.getElementById('add').style='padding:20px';
        document.getElementById('add').style='width:300px';
        document.getElementById('tab4').style='background:#031822';
        document.getElementById('tab').style='background:#042331';
        document.getElementById('tab1').style='background:#042331';
        document.getElementById('tab3').style='background:#042331';
        document.getElementById('tab2').style='background:#042331';
        document.getElementById('tab5').style='background:#042331';
        document.getElementById('tab6').style='background:#042331';
        document.getElementById('add').innerHTML='<h2>Return Book</h2><form class="signin-form" action="" method="POST"><label for="username">Student Index</label><input type="text" id="username" name="SIndex" required><label for="username">Book Index</label><input type="text" id="username" name="IDN" required><button type="submit" name="returnbook">ADD</button> </form>';
        document.getElementById('search').innerHTML='';
  
}function active5() {
    
    document.getElementById('dashbox').style='display:none';
        document.getElementById('add').style='body:#031822';
        document.getElementById('tab5').style='background:#031822';
        document.getElementById('tab').style='background:#042331';
        document.getElementById('tab1').style='background:#042331';
        document.getElementById('tab3').style='background:#042331';
        document.getElementById('tab4').style='background:#042331';
        document.getElementById('tab2').style='background:#042331';
        document.getElementById('tab6').style='background:#042331';
        document.getElementById('add').style='width:0px';
        document.getElementById('add').style='padding:0px';
        document.getElementById('add').innerHTML='';
        
        var xhr1 = new XMLHttpRequest();
    xhr1.onreadystatechange = function() {
        if (xhr1.readyState == 4 && xhr1.status == 200) {
            // Update the content of 'adds' div with the retrieved data
            document.getElementById('adds').innerHTML = xhr1.responseText;
        }
    };
    xhr1.open("GET", "get_members.php", true);
    xhr1.send();
}
function active6() {
        
    document.getElementById('dashbox').style='display:none';
        document.getElementById('tab6').style='background:#031822';
        document.getElementById('tab').style='background:#042331';
        document.getElementById('tab1').style='background:#042331';
        document.getElementById('tab2').style='background:#042331';
        document.getElementById('tab4').style='background:#042331';
        document.getElementById('tab5').style='background:#042331';
        document.getElementById('tab3').style='background:#042331';
        document.getElementById('add').style='width:0px';
        document.getElementById('add').style='padding:0px';
        document.getElementById('add').innerHTML='';
        var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function() {
        if (xhr.readyState == 4 && xhr.status == 200) {
            // Update the content of 'adds' div with the retrieved data
            document.getElementById('adds').innerHTML = xhr.responseText;
        }
    };
    xhr.open("GET", "M-B_base.php", true);
    xhr.send();
    
       
    
}



function active7() {
        
        document.getElementById('dashbox').style='display:none';
            document.getElementById('tab7').style='background:#031822';
            document.getElementById('tab6').style='background:#042331';
            document.getElementById('tab1').style='background:#042331';
            document.getElementById('tab2').style='background:#042331';
            document.getElementById('tab4').style='background:#042331';
            document.getElementById('tab5').style='background:#042331';
            document.getElementById('tab3').style='background:#042331';
            document.getElementById('add').style='padding:20px';
        document.getElementById('add').style='width:300px';
            document.getElementById('adds').innerHTML='';
            
            document.getElementById('add').innerHTML='<h2>Settings</h2><form class="signin-form" action="" method="POST"><label for="username">Change Username</label><input type="text" id="username" name="UserName" required><label for="username">Change Password</label><input type="text" id="username" name="Password" required><label for="username">Recovery Mobile Number</label><input type="text" id="username" name="phone" required><button type="submit" name="recovery">Confirm</button> </form>';
        
    }




// function search() {
//     document.getElementById('dashbox').style='display:none';
//         document.getElementById('add').style='body:#031822';
//         document.getElementById('tab3').style='background:#031822';
//         document.getElementById('tab').style='background:#042331';
//         document.getElementById('tab1').style='background:#042331';
//         document.getElementById('tab2').style='background:#042331';
//         document.getElementById('tab4').style='background:#042331';
//         document.getElementById('tab5').style='background:#042331';
//         document.getElementById('tab6').style='background:#042331';
//         document.getElementById('add').style='width:0px';
//         document.getElementById('add').style='padding:0px';
//         document.getElementById('add').innerHTML='';
//         var xhr = new XMLHttpRequest();
//     xhr.onreadystatechange = function() {
//         if (xhr.readyState == 4 && xhr.status == 200) {
//             // Update the content of 'adds' div with the retrieved data
//             document.getElementById('adds').innerHTML = xhr.responseText;
//         }
//     };
//     xhr.open("GET", "edit.php", true);
//     xhr.send();
    
       
    
// }
</script>
</body>
</html>