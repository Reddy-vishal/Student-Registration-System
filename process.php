
<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Please submit the registration form first.");
}

function clean($value) {
    return htmlspecialchars(trim($value ?? ""), ENT_QUOTES, "UTF-8");
}

$fullname = clean($_POST["fullname"] ?? "");
$usn      = clean($_POST["usn"] ?? "");
$email    = trim($_POST["email"] ?? "");
$mobile   = clean($_POST["mobile"] ?? "");
$dob      = clean($_POST["dob"] ?? "");
$gender   = clean($_POST["gender"] ?? "");
$course   = clean($_POST["course"] ?? "");
$branch   = clean($_POST["branch"] ?? "");
$year     = clean($_POST["year"] ?? "");
$college  = clean($_POST["college"] ?? "");
$address  = clean($_POST["address"] ?? "");

if (
    $fullname === "" || $usn === "" || $mobile === "" ||
    $dob === "" || $gender === "" || $course === "" ||
    $branch === "" || $year === "" || $college === "" ||
    $address === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !preg_match("/^[0-9]{10}$/", $mobile)
) {
    exit("Invalid or incomplete registration details. Please go back and check the form.");
}

$email = htmlspecialchars($email, ENT_QUOTES, "UTF-8");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .result {
            background: white;
            max-width: 750px;
            margin: 50px auto;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(20,50,90,0.09);
        }

        .success {
            text-align: center;
            color: #13864b;
            margin-bottom: 25px;
        }

        .success h1 {
            margin-bottom: 10px;
        }

        .details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .detail {
            padding: 13px;
            background: #f1f5fb;
            border-radius: 8px;
            overflow-wrap: anywhere;
        }

        .detail strong {
            display: block;
            color: #1265a3;
            margin-bottom: 7px;
            font-size: 13px;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #1265a3;
        }

        @media(max-width: 600px) {
            .details {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <h2>EduRegister</h2>
    <span>Application Result</span>
</header>

<div class="result">

    <div class="success">
        <h1>✓ Registration Successful!</h1>
        <p>Your application details have been received.</p>
    </div>

    <h2>Student Information</h2>

    <div class="details">

        <div class="detail"><strong>Full Name</strong><?= $fullname ?></div>
        <div class="detail"><strong>USN / Student ID</strong><?= $usn ?></div>
        <div class="detail"><strong>Email</strong><?= $email ?></div>
        <div class="detail"><strong>Mobile</strong><?= $mobile ?></div>
        <div class="detail"><strong>Date of Birth</strong><?= $dob ?></div>
        <div class="detail"><strong>Gender</strong><?= $gender ?></div>
        <div class="detail"><strong>Course</strong><?= $course ?></div>
        <div class="detail"><strong>Branch</strong><?= $branch ?></div>
        <div class="detail"><strong>Year</strong><?= $year ?></div>
        <div class="detail"><strong>College</strong><?= $college ?></div>
        <div class="detail"><strong>Address</strong><?= nl2br($address) ?></div>

    </div>

    <a href="index.php" class="back">← Back to Registration Form</a>

</div>

</body>
</html>
