<?php
$serverName = "DESKTOP-Q3LKDIH\SQLEXPRESS";
$connectionOptions = array(
    "Database" => "PotonikeDB",
    "CharacterSet" => "UTF-8"
);

$conn = sqlsrv_connect($serverName, $connectionOptions);
