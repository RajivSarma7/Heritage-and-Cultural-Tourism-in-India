<?php
// Update these values for your local XAMPP MySQL
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'heritage_db';

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_error) {
    die('DB Connect Error (' . $mysqli->connect_errno . ') ' . $mysqli->connect_error);
}
session_start();
?>