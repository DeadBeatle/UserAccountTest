<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0" >
        <title>Show User Info</title> 
        <style>
            .ccs_buttonStyle1 {
                background-color: lightblue;
                border: red;
                border-radius: 25px;
                color: black;
                padding-left: 10px;
                padding-right: 10px;
                padding-top: 10px;  
                padding-bottom: 10px;
                text-align: center;
                text-decoration: none;
                display: inline-block;
                font-size: 16px;
                font-weight: bold;
                margin: 4px 2px;
                cursor: pointer;
            }

        </style>
    </head>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
    <body bgcolor="lightgrey" >
        <h2>Show User Info</h2>
        <table border="1">
    <tr>
        <th>User ID</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Email</th>
    </tr>
    <?php
    // Connect to the database
    $conn = mysqli_connect('localhost', 'root', '', 'useraccount');
    if ($conn->connect_error) {
        die("Sushil Connection failed: " . $conn->connect_error);
        echo "Connection failed".PHP_EOL;
    }
    else {
          echo "Connected successfully".PHP_EOL;
            // Fetch user info from the database
            $sql = "SELECT UserFirstName, UserId, UserLastName, UserEmail FROM userinfo";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) 
            {
                // Output data of each row
                while($row = $result->fetch_assoc()) 
                {
                    echo "<tr><td>" . $row["UserId"]. "</td><td>" . $row["UserFirstName"]. "</td><td>" . $row["UserLastName"]. "</td><td>" . $row["UserEmail"]. "</td></tr>";
                }
            } else 
            {
                echo "<tr><td colspan='4'>0 results</td></tr>";
            }
    }
  
    $conn->close();
    ?>
        </table>
    </body>
</html>