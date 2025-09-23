<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .form-container {
            max-height: 90vh;
            margin: 0 auto;
            /* overflow-y: auto; */
        }
    </style>
    <script>
        function validatePassword() {
            const password = document.getElementById("password").value;
            const confirmPassword = document.getElementById("confirm_password").value;

            const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;
            if (!passwordRegex.test(password)) {
                alert("Password must be at least 8 characters long, contain uppercase and lowercase letters, a number, and a special character.");
                return false;
            }
            
            if (password !== confirmPassword) {
                alert("Passwords do not match.");
                return false;
            }
            return true;
        }
    </script>
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="col-md-6 form-container">
            <h3 class="text-center mb-4">Sign Up</h3>
            <form action="process_signup.php" method="post" onsubmit="return validatePassword();">
                <!-- Employee Information -->
                <div class="form-group">
                    <label for="employee_id">Employee ID*</label>
                    <input type="number" class="form-control" id="employee_id" name="employee_id" required>
                </div>
                <div class="form-group">
                    <label for="employee_name">Employee Name*</label>
                    <input type="text" class="form-control" id="employee_name" name="employee_name" required>
                </div>
                <div class="form-group">
                    <label for="position">Position*</label>
                    <select class="form-control" id="position" name="position" required>
                        <option>Health & Safety Officer</option>
                        <option>Factory Worker</option>
                        <option>Delivery Driver</option>
                        <option>Accountant</option>
                        <option>Financial Analyst</option>
                        <option>Brand Developer</option>
                        <option>Industry Researcher</option>
                        <option>Product Designer</option>
                        <option>Front End Developer</option>
                        <option>Back End Developer</option>
                        <option>Full Stack Developer</option>
                        <option>Junior Developer</option>
                        <option>Cyber Security</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="department_id">Department* (You can find it on the contract)</label>
                    <select class="form-control" id="department_id" name="department_id" required>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="salary">Salary* (You can find it on the contract)</label>
                    <input type="number" class="form-control" id="salary" name="salary" required>
                </div>
                <div class="form-group">
                    <label for="email">Email*</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="date_of_birth">Date of Birth*</label>
                    <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" required>
                </div>
                <div class="form-group">
                    <label for="home_address">Home Address*</label>
                    <input type="text" class="form-control" id="home_address" name="home_address" required>
                </div>
                <div class="form-group">
                    <label for="hired_date">Hired Date* (You can find it on the contract)</label>
                    <input type="date" class="form-control" id="hired_date" name="hired_date" required>
                </div>
                <div class="form-group">
                    <label for="contract_type">Contract Type* (You can find it on the contract)</label>
                    <select class="form-control" id="contract_type" name="contract_type" required>
                        <option>Full-Time</option>
                        <option>Part-Time</option>
                        <option>Freelance</option>
                        <option>Internship</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="national_insurance_number">National Insurance Number*</label>
                    <input type="text" class="form-control" id="national_insurance_number" name="national_insurance_number" required>
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password">Password*</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <div class="form-group">
                    <label for="confirm_password">Confirm Password*</label>
                    <input type="password" class="form-control" id="confirm_password" required>
                </div>

                <!-- Optional Emergency Contact Information -->
                <h5 class="mt-4">Emergency Contact (Optional)</h5>
                <div class="form-group">
                    <label for="emergency_name">Emergency Contact Name</label>
                    <input type="text" class="form-control" id="emergency_name" name="emergency_name">
                </div>
                <div class="form-group">
                    <label for="relationship">Relationship</label>
                    <input type="text" class="form-control" id="relationship" name="relationship">
                </div>
                <div class="form-group">
                    <label for="phone_number">Phone Number</label>
                    <input type="tel" class="form-control" id="phone_number" name="phone_number">
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary btn-block">Sign Up</button>
            </form>
        </div>
    </div>
</body>
</html>
