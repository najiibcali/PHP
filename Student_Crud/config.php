<?php

$conn = new mysqli("localhost", "root", "", "school_api");

if ($conn->connect_error) {
    die("Connection failed");
}

?>