<?php

require "db.php";

$skills = isset($_POST['skills']) ? implode(",",$_POST['skills']) : "";

$sql="INSERT INTO emp
(first_name,last_name,address,country,gender,skills,username,password,department)
VALUES
(?,?,?,?,?,?,?,?,?)";

$stmt=$pdo->prepare($sql);

$stmt->execute([

$_POST['first_name'],
$_POST['last_name'],
$_POST['address'],
$_POST['Country'],
$_POST['gender'],
$skills,
$_POST['username'],
$_POST['password'],
$_POST['department']

]);

header("Location:view.php");
exit();