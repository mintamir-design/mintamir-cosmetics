<?php
// the initial informations to be passed to the connection
$serverHostName = 'localhost';
$dbusername = "root";
$dbPassword = '';
$dbName = 'mintamer_cosmetics';

// Create a connection
$dbConnection = new mysqli($serverHostName,$dbusername,$dbPassword,$dbName);

// check the connection 
if($dbConnection->connect_error){
die("the Conection has faild". $dbConnection->connect_error);
}
else{
    echo("the database and the server has successfully been connected");
}

?>