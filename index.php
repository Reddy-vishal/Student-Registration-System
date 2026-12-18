
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header">
    <h2>EduRegister</h2>
    <span>Student Registration Portal</span>
</header>

<main class="container">
    <section class="intro">
        <p class="tag">ONLINE APPLICATION 2026</p>
        <h1>Begin Your Academic Journey</h1>
        <p>Complete the form below to register your details.</p>
    </section>

    <form action="process.php" method="POST" id="registrationForm">

        <h2>Personal Information</h2>

        <div class="form-grid">
            <div class="field">
                <label>Full Name *</label>
                <input type="text" name="fullname" placeholder="Enter your full name" required>
            </div>

            <div class="field">
                <label>USN / Student ID *</label>
                <input type="text" name="usn" placeholder="Enter your USN" required>
            </div>

            <div class="field">
                <label>Email Address *</label>
                <input type="email" name="email" placeholder="example@gmail.com" required>
            </div>

            <div class="field">
                <label>Mobile Number *</label>
                <input type="tel" name="mobile" pattern="[0-9]{10}" maxlength="10"
                       placeholder="10-digit mobile number" required>
            </div>

            <div class="field">
                <label>Date of Birth *</label>
                <input type="date" name="dob" required>
            </div>

            <div class="field">
                <label>Gender *</label>
                <select name="gender" required>
                    <option value="">Select gender</option>
                    <option>Male</option>
                    <option>Female</option>
                    <option>Other</option>
                    <option>Prefer not to say</option>
                </select>
            </div>
        </div>

        <h2>Academic Information</h2>

        <div class="form-grid">
            <div class="field">
                <label>Course *</label>
                <select name="course" required>
                    <option value="">Select course</option>
                    <option>B.E.</option>
                    <option>B.Tech</option>
                    <option>BCA</option>
                    <option>MCA</option>
                    <option>M.Tech</option>
                </select>
            </div>

            <div class="field">
                <label>Branch *</label>
                <select name="branch" required>
                    <option value="">Select branch</option>
                    <option>Computer Science Engineering</option>
                    <option>Information Science Engineering</option>
                    <option>Electronics and Communication</option>
                    <option>Mechanical Engineering</option>
                    <option>Civil Engineering</option>
                </select>
            </div>

            <div class="field">
                <label>Year of Study *</label>
                <select name="year" required>
                    <option value="">Select year</option>
                    <option>1st Year</option>
                    <option>2nd Year</option>
                    <option>3rd Year</option>
                    <option>4th Year</option>
                </select>
            </div>

            <div class="field">
                <label>College Name *</label>
                <input type="text" name="college" placeholder="Enter college name" required>
            </div>
        </div>

        <h2>Address Details</h2>

        <div class="field">
            <label>Address *</label>
            <textarea name="address" rows="4"
                      placeholder="Enter your address" required></textarea>
        </div>

        <div class="terms">
            <input type="checkbox" id="agree" required>
            <label for="agree">I confirm that the information provided is correct.</label>
        </div>

        <button type="submit">Submit Registration →</button>

        <p class="note">* All fields are mandatory.</p>
    </form>
</main>

<footer>
    <p>© 2026 EduRegister | Student Application Portal</p>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="script.js"></script>

</body>
</html>
