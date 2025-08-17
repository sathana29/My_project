<html>
<title> Staff</title>
 <link rel="stylesheet" href="search_book.css">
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
$sql = "SELECT * FROM books where Publication='$search'";
$result = mysqli_query($con, $sql);
        if ($result) {
        echo '
        
        <table>
                <tr>
                    <th>IDN</th>
                    <th>Name</th>
                    <th>Author</th>
                    <th>Publication</th>
                    <th>Stock</th>
                </tr>';
        while ($row = mysqli_fetch_assoc($result)) {
            $idn = $row['IDN'];
            $Name = $row['Name'];
            $author = $row['author'];
            $Publication = $row['Publication'];
            $Stock = $row['Stock'];

            echo "<tr>
                    <td>$idn</td>
                    <td>$Name</td>
                    <td>$author</td>
                    <td>$Publication</td>
                    <td>$Stock</td>
                  </tr>";
        }
        echo '</table><center><h1>Publication Result</h1></center>';
    }

  if ($con) {
    // Query to select book data
$sql = "SELECT * FROM books where Name='$search'";
$result = mysqli_query($con, $sql);

    if ($result) {
        echo '
        <table>
                <tr>
                    <th>IDN</th>
                    <th>Name</th>
                    <th>Author</th>
                    <th>Publication</th>
                    <th>Stock</th>
                </tr>';
        while ($row = mysqli_fetch_assoc($result)) {
            $idn = $row['IDN'];
            $Name = $row['Name'];
            $author = $row['author'];
            $Publication = $row['Publication'];
            $Stock = $row['Stock'];

            echo "<tr>
                    <td>$idn</td>
                    <td>$Name</td>
                    <td>$author</td>
                    <td>$Publication</td>
                    <td>$Stock</td>
                  </tr>";
        }
        echo '</table><center><h1>Name Result</h1></center>';
    } 
    else {
        echo "Error: Unable to execute SQL query.";
    }

    // Close the database connection
    mysqli_close($con);
} 
    }




else{
    $con = mysqli_connect("localhost", "root", "", "library_management_system");
    
    if ($con) {
        // Query to select book data
        $sql = "SELECT * FROM books";
        $result = mysqli_query($con, $sql);
    
        if ($result) {
            echo '
            <table>
                <tr>
                    <th>IDN</th>
                    <th>Name</th>
                    <th>Author</th>
                    <th>Publication</th>
                    <th>Stock</th>
                </tr>';
        while ($row = mysqli_fetch_assoc($result)) {
            $idn = $row['IDN'];
            $Name = $row['Name'];
            $author = $row['author'];
            $Publication = $row['Publication'];
            $Stock = $row['Stock'];

            echo "<tr>
                    <td>$idn</td>
                    <td>$Name</td>
                    <td>$author</td>
                    <td>$Publication</td>
                    <td>$Stock</td>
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