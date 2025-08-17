<?php
// Connect to the database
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
            $Stock = $row['Stock'];
            $Publication = $row['Publication'];

            echo "<tr>
                    <td>$idn</td>
                    <td>$Name</td>
                    <td>$author</td>
                    <td>$Publication</td>
                    <td>$Stock</td>
                    </tr>
                  ";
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">

    <title>Document</title>
</head>
<body>

<a href="search_book.php" class="searchtag">Search</a>
<form class="example" action="edit.php" method="POST" >
   
      <input type="text"  class="example"  placeholder="Enter IDN Number To Edit" name="search">
      <input type="submit" class="edit" value="Edit"   name="searchsubmit">
    
    
</form>

    
    
</form>
</body>
</html>