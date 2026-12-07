
<?php
session_start();

if (!isset($_SESSION["student"])) {
    header("Location: index.html");
    exit();
}

$student = $_SESSION["student"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registration Successful</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #19164c, #8061ca);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
    box-sizing: border-box;
}
.card {
    background: white;
    width: 550px;
    max-width: 100%;
    padding: 35px;
    border-radius: 18px;
    box-shadow: 0 12px 35px rgba(0,0,0,0.2);
}
h2 {
    color: #4d399f;
    text-align: center;
}
.message {
    text-align: center;
    color: #258451;
    margin-bottom: 25px;
}
.detail {
    padding: 12px;
    border-bottom: 1px solid #eee;
    color: #38334e;
    overflow-wrap: anywhere;
}
strong {
    color: #5b48a5;
}
a {
    display: block;
    background: #6249b8;
    color: white;
    text-decoration: none;
    text-align: center;
    padding: 13px;
    border-radius: 8px;
    margin-top: 25px;
}
</style>
</head>
<body>

<div class="card">
    <h2>✓ Registration Successful!</h2>
    <p class="message">Your application has been submitted successfully.</p>

    <?php foreach ($student as $key => $value): ?>
        <div class="detail">
            <strong><?= ucfirst($key) ?>:</strong>
            <?= $value ?>
        </div>
    <?php endforeach; ?>

    <a href="index.html">Back to Home</a>
</div>

</body>
</html>
