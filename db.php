<?php

$conn = new mysqli(
"localhost",
"root",
"",
"fitnesshub"
);

if($conn->connect_error)
{
    die("Connection Failed");
}

?>