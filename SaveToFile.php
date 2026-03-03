<?php

$file = "data.txt";

$id = uniqid();

$skills = isset($_POST['skills']) ? implode(",", $_POST['skills']) : "";

$record = $id."|".
          $_POST['first_name']."|".
          $_POST['last_name']."|".
          $_POST['address']."|".
          $_POST['Country']."|".
          $_POST['gender']."|".
          $skills."|".
          $_POST['username']."|".
          $_POST['password']."|".
          $_POST['department'];

file_put_contents($file, $record.PHP_EOL, FILE_APPEND);

header("Location: view.php");
exit();
?>