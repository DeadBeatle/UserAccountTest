<?php 
if ($_SERVER["REQUEST_METHOD"] == "POST" ) 
    {
        //echo $_SERVER["REQUEST_METHOD"];       
        //echo $_POST["adduser"];
        $userfname = $userlname = $email= 
        //I am getting error here && isset( $_POST['submit'] )
        $connection = mysqli_connect('localhost', 'root', '', 'useraccount') or die("Connection failed: " . mysqli_connect_error());
       if ($connection == false) 
            {
            die("ERROR: Could not connect. " . mysqli_connect_error());
            }
        if (isset($_POST['fname']) && isset($_POST['lname']) && isset($_POST['email'])) 
            {
            $userfname = $_POST['fname'];
            echo $userfname .= PHP_EOL;
            $userlname = $_POST['lname'];
            echo $userlname .= PHP_EOL;
            $email = $_POST['email'];
            echo $email .= PHP_EOL;
            //$sql = "INSERT INTO userinfo (UserFirstName,userid, UserLastName, UserEmail) VALUES('$userfname', '7', '$userlname', '$email');";
            $sql = "INSERT INTO userinfo (UserFirstName, UserLastName, UserEmail) VALUES('$userfname', '$userlname', '$email');";
            $result = mysqli_query($connection, $sql) or die("". mysqli_error($connection));
            if ($result) 
                {
                echo "New record created successfully".PHP_EOL;;
                } 
                else 
                    {
                    echo "Error: line 19" . $sql . "<br>" . mysqli_error($connection); 
                }
            }
        else 
            {
            echo "Error: at line 6" ; 
            }
    // Here you would typically add code to save this information to a database
    echo "User information added: Username - " . htmlspecialchars($userfname) . htmlspecialchars($userlname). ", Email - " . htmlspecialchars($email);
}
else 
    {
    echo "Error: at line 2 " ;
}
?>