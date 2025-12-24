
<?php
// Enter your Host, username, password, database below.
// Default XAMPP settings: root user, no password
$con = mysqli_connect("localhost","root","","register");

// Check connection
if (mysqli_connect_errno()) {
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
}
?>