<?php
// Copy this file to connection_db.php and fill in your local database settings.
$con = mysqli_connect('localhost', 'root', '', 'YOUR_DATABASE_NAME');
if (!$con) { die('Connection failed: ' . mysqli_connect_error()); }
