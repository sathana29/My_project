<?php

    if(isset($_POST['submit'])){
        $con = mysqli_connect("localhost","root","","library_management_system");
        $sql1 = "select UName,Password from admin  ;";
            $result1 = mysqli_query($con,$sql1);
            $check1 = mysqli_num_rows($result1);
            if ($check1>0){
          
             while ($row = mysqli_fetch_assoc($result1)){
                         $UserName=$row['UName'];
                         $Password=$row['Password'];
                  }
            
                }
        if($_POST['username']==$UserName){
            if($_POST["password"]==$Password){
                
               header('Location: das5544hasboasdar4545dadasdasdasdd545dasdasdasasdasjhgd1ajhs452dgas455@shdgjasdajhswe4545dajhsdashdasdasdhasjdajsd@');
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="logstyle.css">
    <title>Loging</title>
</head>
<body>
    <div class="signin-container" id="add">
        <h2>Loging</h2>
        <form class="signin-form" action="" method="POST">
           
            <label for="username">Username</label>
            <input type="tel" id="username" name="username" placeholder='Enter the Username' required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder='Enter the password' required>
           
            <button type="submit" name="submit">Login</button>
            
            
        </form>
    </div>
    <!-- <button onclick="addstudent()" >adds</button>
    <script>
        
        function addstudent() {
              
document.getElementById('add').innerHTML='<h2>Sign up</h2><form class="signin-form" action="" method="POST"> <label for="username">Full Name</label><input type="text" id="username" name="Name" required><label for="username">Address</label><input type="text" id="username" name="Phone" required><label for="username">Phone Number | whatsapp</label><input type="tel" id="username" name="Phone" required><label for="password">Password</label><input type="password" id="password" name="password" required><label for="password">Confirm Password</label><input type="password" id="password" name="passwordC" required><button type="submit" name="submit">ADD</button></form>';
        }
    </script> -->
</body>
</html>
