<html>
<title> Staff</title>
 <link rel="stylesheet" href="search_members.css">
 <link rel="stylesheet" href="font-awsome cdn ">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>


</br>
<form class="example" action="" method="POST" onclick="search()">
   
      <input type="text" placeholder="Type Name of the Book To Get Details..." name="search">
      <button type="submit" name="searchsubmit"><i class="fa fa-search"></i></button>
    
    
</form>



</body>
</html>
<?php


if(isset($_POST['searchsubmit'])){
// Connect to the database
$con = mysqli_connect("localhost", "root", "", "library_management_system");
$search = $_POST['search'];
if ($con) {
    // Query to select book data
    $sql = "SELECT * FROM members where SName='$search'";
    $result = mysqli_query($con, $sql);

    if ($result) {
        echo '
        <table>
                <tr>
                    <th>SIndex</th>
                    <th>SName</th>
                    <th>Address</th>
                    <th>PHN</th>
                    <th>IDN</th>
                </tr>';
        while ($row = mysqli_fetch_assoc($result)) {
            $idn = $row['IDN'];
            $SIndex = $row['SIndex'];
            $SName = $row['SName'];
            $address = $row['Address'];
            $PHN = $row['PHN'];

            echo "<tr>
                    <td>$SIndex</td>
                    
                    <td>$SName</td>
                    <td>$address</td>
                    <td>$PHN</td>
                    <td>$idn</td>
                  </tr>";
        }
        echo '</table>';
    } else {
        echo "Error: Unable to execute SQL query.";
    }

    // Close the database connection
    mysqli_close($con);
} else {
    echo "Error: Unable to connect to the database.";
}
}



else{
    // Connect to the database
$con = mysqli_connect("localhost", "root", "", "library_management_system");

if ($con) {
    // Query to select book data
    $sql = "SELECT * FROM members";
    $result = mysqli_query($con, $sql);

    if ($result) {
        echo '<table>
                <tr>
                    <th>SIndex</th>
                    <th>SName</th>
                    <th>Address</th>
                    <th>PHN</th>
                    <th>IDN</th>
                </tr>';
        while ($row = mysqli_fetch_assoc($result)) {
            $idn = $row['IDN'];
            $SName = $row['SName'];
            $SIndex = $row['SIndex'];
            $Address = $row['Address'];
            $PHN = $row['PHN'];

            echo "<tr>
                    <td>$SIndex</td>
                    <td>$SName</td>
                    <td>$Address</td>
                    <td>$PHN</td>
                    <td>$idn</td>
                  </tr>";
        }
        echo '</table>';
    } else {
        echo "Error: Unable to execute SQL query.";
    }

    // Close the database connection
    mysqli_close($con);
} else {
    echo "Error: Unable to connect to the database.";
}
}
?>