<?php
$file = "data.txt";
$id = $_GET['id'];
$data = file($file, FILE_IGNORE_NEW_LINES);

foreach($data as $line){
    $row = explode("|", $line);
    if($row[0] == $id){
        $record = $row;
        break;
    }
}
?>

<h3>User Details</h3>

<ul>
<li>Name: <?= $record[1]." ".$record[2] ?></li>
<li>Address: <?= $record[3] ?></li>
<li>Country: <?= $record[4] ?></li>
<li>Gender: <?= $record[5] ?></li>
<li>Skills: <?= $record[6] ?></li>
<li>Username: <?= $record[7] ?></li>
<li>Department: <?= $record[9] ?></li>
</ul>

<a href="view.php">Back</a>