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

<form method="post" action="update.php">
<input type="hidden" name="id" value="<?= $record[0] ?>">

<input name="first_name" value="<?= $record[1] ?>"><br>
<input name="last_name" value="<?= $record[2] ?>"><br>
<input name="username" value="<?= $record[7] ?>"><br>
<input name="department" value="<?= $record[9] ?>"><br>

<button>Update</button>
</form>