<?php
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

<a href="search_members.php" class="searchtag">Search</a>
      
    
    
</form>
</body>
</html>