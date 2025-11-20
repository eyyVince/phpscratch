<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if(isset($_POST['submit']))
{
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $email = $_POST['email'];

    $host = "127.0.0.1";
    $username = "root";
    $password = "";
    $dbname = "db_user";

    $con = mysqli_connect($host, $username, $password, $dbname);

    if (!$con)
    {
        die("Connection failed: " . mysqli_connect_error());
    }

    $sql = "INSERT INTO contactform_entries (fname, lname, email)
            VALUES ('$fname', '$lname', '$email')";

    if (mysqli_query($con, $sql)) {
        echo "Entry added successfully!";
    } else {
        echo "Error: " . mysqli_error($con);
    }

    mysqli_close($con);
}
else {
    echo "Form was not submitted!";
}
?>
