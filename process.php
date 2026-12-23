<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

function clean($data) {
    return htmlspecialchars(trim($data ?? ""), ENT_QUOTES, "UTF-8");
}

$fullname = clean($_POST["fullname"] ?? "");
$usn = clean($_POST["usn"] ?? "");
$email = clean($_POST["email"] ?? "");
$mobile = clean($_POST["mobile"] ?? "");
$dob = clean($_POST["dob"] ?? "");
$gender = clean($_POST["gender"] ?? "");
$course = clean($_POST["course"] ?? "");
$branch = clean($_POST["branch"] ?? "");
$year = clean($_POST["year"] ?? "");
$college = clean($_POST["college"] ?? "");
$address = clean($_POST["address"] ?? "");

$errors = [];

if (
    !$fullname || !$usn || !$email || !$mobile ||
    !$dob || !$gender || !$course || !$branch ||
    !$year || !$college || !$address
) {
    $errors[] = "All fields are required.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email address.";
}

if (!preg_match("/^[0-9]{10}$/", $mobile)) {
    $errors[] = "Invalid mobile number.";
}

if (!isset($_POST["agreement"])) {
    $errors[] = "Please accept the confirmation checkbox.";
}

if ($errors) {
    echo "<h2>Registration Error</h2>";
    foreach ($errors as $error) {
        echo "<p>" . htmlspecialchars($error) . "</p>";
    }
    echo '<a href="index.php">Go Back</a>';
    exit;
}

$details = [
    "Full Name" => $fullname,
    "USN" => $usn,
    "Email Address" => $email,
    "Mobile Number" => $mobile,
    "Date of Birth" => $dob,
    "Gender" => $gender,
    "Course" => $course,
    "Branch" => $branch,
    "Year of Study" => $year,
    "College Name" => $college,
    "Address" => $address
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful | EduRegister</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="result-container">

    <div class="success-banner">
        <div class="success-icon">✓</div>
        <h1>Registration Successful!</h1>
        <p>Your registration has been submitted successfully.</p>
    </div>

    <div class="result-content">

        <div class="details-heading">
            <h2>Registration Details</h2>
            <p>Please review your submitted information below.</p>
        </div>

        <table class="details-table">
            <?php foreach ($details as $label => $value): ?>
                <tr>
                    <th><?php echo $label; ?></th>
                    <td><?php echo $value; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <div class="result-footer">
            <p>Thank you for registering with EduRegister!</p>
            <a href="index.php" class="back-btn">
                ← Register Another Student
            </a>
        </div>

    </div>

</div>

</body>
</html>
