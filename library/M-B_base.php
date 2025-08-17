<?php
// Connect to the database
$con = mysqli_connect( "localhost", "root", "", "library_management_system");

if ($con) {
    echo '
        <table>
                <tr>
                    <th>Member Name</th>
                    <th>Book Name</th>
                    <th>Borrow Date</th>
                    <th>Return Date</th>
                </tr>';
    // Query to select book data
    
            $sql = "SELECT * FROM M_B_base";
            $result = mysqli_query($con, $sql);
            if ($result) {
                // $sql = "SELECT * FROM M_B_base";
                // $result = mysqli_query($con, $sql);

                while ($row = mysqli_fetch_assoc($result)) {
                    $BDate = $row['BDate'];
                    $RDate = $row['RDate'];
                    $ind = $row['IDN'];
                    $SIndex = $row['SIndex'];
                    $sql1 = "SELECT SName FROM members where SIndex=$SIndex";
                    $result1 = mysqli_query($con, $sql1);
                     if ($result1) {
                        while ($row1 = mysqli_fetch_assoc($result1)) {
                            $SName = $row1['SName'];
                        }
                    }
                    $sql2 = "SELECT Name FROM books where IDN='$ind'";
                    $result2 = mysqli_query($con, $sql2);
                     if ($result2) {
                        while ($row2 = mysqli_fetch_assoc($result2)) {
                            $Name = $row2['Name'];
                        }
                    }
                            echo "<tr><td>$SName</td><td>$Name</td>
                            <td>$BDate</td><td>$RDate</td></tr>";
                            
                        }
                        echo '</table>';
                    }
            }
            
    //     }
    // }
        
    

    
    

    // Close the database connection
    mysqli_close($con);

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

      
    
    
</form>
</body>
</html>