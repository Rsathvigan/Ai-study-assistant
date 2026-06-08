<?php 
session_start();
if(!isset($_SESSION["loggedin"])){ header("location: login.php"); exit; }

// For demo, allow access. In real app, check if role == admin
$users = [
    ["name" => "John Smith", "email" => "john@test.com", "role" => "student", "status" => "Active"],
    ["name" => "Sarah Wilson", "email" => "sarah@test.com", "role" => "student", "status" => "Active"],
    ["name" => "Admin User", "email" => "admin@test.com", "role" => "admin", "status" => "Active"],
];

$notes = [
    ["title" => "AI Notes", "user" => "John"]

];