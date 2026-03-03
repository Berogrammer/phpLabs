<?php
$file = "data.txt";
$id = $_POST['id'];

$data = file($file, FILE_IGNORE_NEW_LINES);

foreach($data as &$line){
    $row = explode("|", $line);

    if($row[0] == $id){
        $row[1] = $_POST['first_name'];
        $row[2] = $_POST['last_name'];
        $row[7] = $_POST['username'];
        $row[9] = $_POST['department'];

        $line = implode("|", $row);
    }
}

file_put_contents($file, implode(PHP_EOL, $data).PHP_EOL);

header("Location: view.php");
exit();
?>