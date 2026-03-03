
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Registration Form</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#4e73df,#1cc88a);
}

.card{
    border-radius:15px;
}

.captcha-box{
    background: linear-gradient(45deg,#ff9a9e,#fad0c4);
    border-radius:10px;
    font-size:22px;
    letter-spacing:4px;
    font-weight:bold;
    text-align:center;
    padding:8px;
    user-select:none;
}

.form-control:focus,.form-select:focus{
    border-color:#4e73df;
    box-shadow:0 0 5px rgba(78,115,223,.5);
}
</style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center vh-100">
<div class="card shadow-lg p-4" style="width:900px;">
<h3 class="text-center text-primary mb-4">Registration Form</h3>

<form method="post" action="SaveToFile.php" class="needs-validation" novalidate>

<div class="row">

<!-- First Name -->
<div class="col-md-6 mb-3">
<label class="form-label">First Name</label>
<input type="text" class="form-control" name="first_name" required>
<div class="invalid-feedback">Please enter first name.</div>
</div>

<!-- Last Name -->
<div class="col-md-6 mb-3">
<label class="form-label">Last Name</label>
<input type="text" class="form-control" name="last_name" required>
<div class="invalid-feedback">Please enter last name.</div>
</div>

<!-- Address -->
<div class="col-md-6 mb-3">
<label class="form-label">Address</label>
<textarea class="form-control" rows="2"  name="address" required></textarea>
<div class="invalid-feedback">Please enter address.</div>
</div>

<!-- Country -->
<div class="col-md-6 mb-3">
<label class="form-label">Country</label>
<select class="form-select" name="Country" required>
<option value="">Select Country</option>
<option>USA</option>
<option>UK</option>
<option>India</option>
<option>Canada</option>
</select>
<div class="invalid-feedback">Please select country.</div>
</div>

<!-- Gender -->
<div class="col-md-6 mb-3">
<label class="form-label d-block">Gender</label>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="gender" value="Male"required>
<label class="form-check-label">Male</label>
</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="gender"value="Female" required>
<label class="form-check-label">Female</label>
</div>
<div class="invalid-feedback d-block"></div>
</div>

<!-- Skills -->
<div class="col-md-6 mb-3">
<label class="form-label d-block">Skills</label>
<div class="form-check form-check-inline">
<input class="form-check-input" name="skills[]"type="checkbox" value="HTML">
<label class="form-check-label">HTML</label>
</div>
<div class="form-check form-check-inline">
<input class="form-check-input" name="skills[]" type="checkbox"value="CSS">
<label class="form-check-label">CSS</label>
</div>
<div class="form-check form-check-inline">
<input class="form-check-input" name="skills[]" type="checkbox" value="JavaScript">
<label class="form-check-label">JavaScript</label>
</div>
</div>

<!-- Username -->
<div class="col-md-6 mb-3">
<label class="form-label">Username</label>
<input type="text" class="form-control" name="username"required>
<div class="invalid-feedback">Enter username.</div>
</div>

<!-- Password -->
<div class="col-md-6 mb-3">
<label class="form-label">Password</label>
<input type="password" class="form-control" name="password" minlength="6" required>
<div class="invalid-feedback">Minimum 6 characters required.</div>
</div>

<!-- Department -->
<div class="col-md-6 mb-3">
<label class="form-label">Department</label>
<select name="department" class="form-select" required>
<option value="">Select Department</option>
<option value="IT">IT</option>
<option value="HR">HR</option>
<option value="Finance">Finance</option>
<option value="Marketing">Marketing</option>
</select>
<div class="invalid-feedback">Select department.</div>
</div>

<!-- CAPTCHA -->
<div class="col-md-6 mb-3">
<label class="form-label">CAPTCHA</label>
<div id="captchaCode" class="captcha-box mb-2"></div>
<input type="text" id="captchaInput" class="form-control" placeholder="Enter CAPTCHA" required>
<div class="invalid-feedback">Incorrect CAPTCHA.</div>
</div>

</div>

<!-- Buttons -->
<div class="text-center mt-3">
<button class="btn btn-success px-4 me-2" type="submit">Submit</button>
<button class="btn btn-secondary px-4" type="reset">Reset</button>
<button type="button" onclick="generateCaptcha()" class="btn btn-warning px-3 ms-2">Refresh</button>
</div>

</form>
</div>
</div>

<script>
let generatedCaptcha = "";

function generateCaptcha(){
const chars="ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
generatedCaptcha="";
for(let i=0;i<6;i++){
generatedCaptcha+=chars.charAt(Math.floor(Math.random()*chars.length));
}
document.getElementById("captchaCode").innerText=generatedCaptcha;
}

(() => {
'use strict';
const form=document.querySelector('.needs-validation');
form.addEventListener('submit',function(event){
const userInput=document.getElementById("captchaInput").value;
if(!form.checkValidity()||userInput!==generatedCaptcha){
event.preventDefault();
event.stopPropagation();
}
form.classList.add('was-validated');
},false);
})();

generateCaptcha();
</script>

</body>
</html>