<?php
$file = "data.txt";
$id = $_GET['id'];

$data = file($file, FILE_IGNORE_NEW_LINES);
$newData = [];

foreach($data as $line){
    $row = explode("|", $line);
    if($row[0] != $id){
        $newData[] = $line;
    }
}

file_put_contents($file, implode(PHP_EOL, $newData).PHP_EOL);

header("Location: view.php");
exit();
?>