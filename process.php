
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["fullname"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $mobile = trim($_POST["mobile"] ?? "");
    $dob = trim($_POST["dob"] ?? "");
    $gender = trim($_POST["gender"] ?? "");
    $course = trim($_POST["course"] ?? "");
    $college = trim($_POST["college"] ?? "");
    $address = trim($_POST["address"] ?? "");

    if (
        strlen($name) < 3 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !preg_match("/^[0-9]{10}$/", $mobile) ||
        empty($dob) || empty($gender) ||
        empty($course) || empty($college) ||
        empty($address)
    ) {
        die("Invalid information. Please check all fields.");
    }

    $details = [
        "Full Name" => $name,
        "Email Address" => $email,
        "Mobile Number" => $mobile,
        "Date of Birth" => $dob,
        "Gender" => $gender,
        "Course" => $course,
        "College Name" => $college,
        "Address" => $address
    ];

} else {
    die("Please submit the registration form first.");
}

function safe($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Registration Successful</title>

<style>
body {
    font-family: Arial;
    background: linear-gradient(135deg,#19164c,#8061ca);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
    box-sizing: border-box;
}

.card {
    background: white;
    width: 500px;
    max-width: 100%;
    padding: 35px;
    border-radius: 18px;
    box-shadow: 0 10px 30px #222;
}

h2 {
    color: #6044ad;
    text-align: center;
}

.success {
    color: green;
    text-align: center;
}

.detail {
    padding: 12px;
    border-bottom: 1px solid #ddd;
    overflow-wrap: anywhere;
}

strong {
    color: #6044ad;
}

a {
    display: block;
    background: #6044ad;
    color: white;
    text-align: center;
    padding: 13px;
    text-decoration: none;
    border-radius: 8px;
    margin-top: 20px;
}
</style>
</head>

<body>

<div class="card">

<h2>✓ Registration Successful!</h2>

<p class="success">
Your application has been submitted successfully.
</p>

<?php foreach ($details as $key => $value) { ?>

<div class="detail">
<strong><?php echo safe($key); ?>:</strong>
<?php echo safe($value); ?>
</div>

<?php } ?>

<a href="index.html">Back to Home</a>

</div>

</body>
</html>
