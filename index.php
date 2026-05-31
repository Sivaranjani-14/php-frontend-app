<?php
echo "<h1>Welcome to the PHP Production Application!</h1>";
echo "<h3>Database Host: </h3>" . getenv('DB_HOST') . "<br>";
echo "<h3>Database Name: </h3>" . getenv('DB_NAME') . "<br>";

// Quick connection test
$link = mysqli_connect(getenv('DB_HOST'), getenv('DB_USER'), getenv('DB_PASSWORD'), getenv('DB_NAME'));
if (!$link) {
    echo "<p style='color:red;'>Database Connection Status: Failed</p>";
} else {
    echo "<p style='color:green;'>Database Connection Status: Successful!</p>";
    mysqli_close($link);
}
?>