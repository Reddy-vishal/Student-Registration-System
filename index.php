<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduRegister - Student Registration</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js" defer></script>
</head>
<body>

<div class="container">

    <div class="header">
        <h1>EduRegister</h1>
        <p>Student Online Registration System</p>
    </div>

    <form action="process.php" method="POST" id="registrationForm">

        <h2>Student Information</h2>

        <div class="form-grid">

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="fullname" placeholder="Enter your full name" required>
            </div>

            <div class="form-group">
                <label>USN</label>
                <input type="text" name="usn" placeholder="Enter your USN" required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="form-group">
                <label>Mobile Number</label>
                <input type="tel" name="mobile"
                       placeholder="Enter 10-digit mobile number"
                       pattern="[0-9]{10}" maxlength="10" required>
            </div>

            <div class="form-group">
                <label>Date of Birth</label>
                <input type="date" name="dob" required>
            </div>

            <div class="form-group">
                <label>Gender</label>
                <select name="gender" required>
                    <option value="">Select Gender</option>
                    <option>Male</option>
                    <option>Female</option>
                    <option>Other</option>
                </select>
            </div>

            <div class="form-group">
                <label>Course</label>
                <select name="course" required>
                    <option value="">Select Course</option>
                    <option>B.E.</option>
                    <option>B.Tech</option>
                    <option>BCA</option>
                    <option>MCA</option>
                    <option>M.Tech</option>
                </select>
            </div>

            <div class="form-group">
                <label>Branch</label>
                <select name="branch" required>
                    <option value="">Select Branch</option>
                    <option>Computer Science and Engineering</option>
                    <option>Information Science and Engineering</option>
                    <option>Electronics and Communication Engineering</option>
                    <option>Mechanical Engineering</option>
                    <option>Civil Engineering</option>
                </select>
            </div>

            <div class="form-group">
                <label>Year of Study</label>
                <select name="year" required>
                    <option value="">Select Year</option>
                    <option>1st Year</option>
                    <option>2nd Year</option>
                    <option>3rd Year</option>
                    <option>4th Year</option>
                </select>
            </div>

            <div class="form-group">
                <label>College Name</label>
                <input type="text" name="college" placeholder="Enter college name" required>
            </div>

            <div class="form-group full">
                <label>Address</label>
                <textarea name="address" rows="3"
                          placeholder="Enter your address" required></textarea>
            </div>

        </div>

        <div class="form-group checkbox-group">
            <label>
                <input type="checkbox" name="agreement"
                       value="Accepted" required>
                I confirm that the information provided is correct.
            </label>
        </div>

        <div class="button-group">
            <button type="submit" class="submit-btn">
                Submit Registration →
            </button>

            <button type="reset" class="reset-btn">
                Clear Form ↻
            </button>
        </div>

        <p class="note">* All fields are mandatory.</p>

    </form>
</div>

</body>
</html>
