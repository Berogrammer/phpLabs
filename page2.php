<?php
$first = $_GET['first_name'] ?? '';
$last = $_GET['last_name'] ?? '';
$address = $_GET['address'] ?? '';
$gender = $_GET['gender'] ?? '';
$skills = $_GET['skills'] ?? [];
$department = $_GET['department'] ?? '';

$title = ($gender == "Male") ? "Mr." : "Miss";
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Review</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(135deg, #36d1dc, #5b86e5);
}
.review-card {
    max-width: 700px;
    margin: 80px auto;
    border-radius: 15px;
}
</style>
</head>

<body>

<div class="card shadow-lg p-4 review-card">
    <h3 class="text-center text-primary mb-4">Review</h3>

    <h5>
        Thanks <?php echo $title . " " . htmlspecialchars($first) . " " . htmlspecialchars($last); ?>
    </h5>

    <hr>

    <h6 class="text-secondary">Please Review Your Information:</h6>

    <p><strong>Name:</strong> 
        <?php echo htmlspecialchars($first) . " " . htmlspecialchars($last); ?>
    </p>

    <p><strong>Address:</strong> 
        <?php echo htmlspecialchars($address); ?>
    </p>

    <p><strong>Your Skills:</strong><br>
        <?php 
        if(!empty($skills)){
            foreach($skills as $skill){
                echo "- " . htmlspecialchars($skill) . "<br>";
            }
        } else {
            echo "No skills selected.";
        }
        ?>
    </p>

    <p><strong>Department:</strong> 
        <?php echo htmlspecialchars($department); ?>
    </p>

    <div class="text-center mt-4">
        <button onclick="window.print()" class="btn btn-success">Print</button>
        <a href="index.html" class="btn btn-secondary">Back</a>
    </div>

</div>

</body>
</html>