<?php
include 'config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name      = $_POST['full_name'];
    $gender         = $_POST['gender'];
    $phone          = $_POST['phone'];
    $course         = $_POST['course'];
    $year_of_study  = $_POST['year_of_study'];
    $level          = $_POST['level'];
    $study_status   = $_POST['study_status'];
    $email          = $_POST['email'];
    $role           = $_POST['user_type'];
    $password_raw   = $_POST['password'];

    // Password validation
    if(!preg_match("/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[\W_]).{8,}$/", $password_raw)){
        $error = "Password must contain uppercase, lowercase, number, symbol and at least 8 characters.";
    } else {
        $password = password_hash($password_raw, PASSWORD_DEFAULT);

        $sql = "INSERT INTO members 
                (full_name, gender, phone, course, year_of_study, level, study_status, email, password, role)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ssssssssss",
            $full_name,
            $gender,
            $phone,
            $course,
            $year_of_study,
            $level,
            $study_status,
            $email,
            $password,
            $role
        );

        if ($stmt->execute()) {
            echo "<script>alert('Registration successful!'); window.location='login.php';</script>";
        } else {
            $error = "Registration failed. Try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register | DITSCF</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Montserrat:wght@600;700&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

<style>
:root {
    --navy: #0a3e5b;
    --gold: #e2a54d;
    --dark: #191919;
}

body {
    background: linear-gradient(rgba(10,62,91,0.9), rgba(10,62,91,0.9)),
                url('images/logo.jpg') center/cover no-repeat;
    font-family: 'Lato', sans-serif;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 15px;
}

.register-wrapper {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.register-card {
    background-color: rgba(255, 255, 255, 0.95);
    border-radius: 14px;
    width: 100%;
    max-width: 550px;
    padding: 40px;
    box-shadow: 0 12px 35px rgba(0,0,0,0.25);
}

.logo { width: 90px; margin-bottom: 10px; }
h4, h5 { font-family: 'Montserrat', sans-serif; color: var(--navy); text-align: center; }
.motto { text-align: center; color: var(--gold); font-size: 14px; margin-bottom: 25px; font-weight: 600; }

.form-label { font-weight: 600; color: var(--dark); }
.form-control, .form-select {
    font-size: 0.95rem;
    padding: 10px 12px;
    border: 1px solid #ced4da;
    border-radius: 4px;
}

/* Remove red border for text inputs */
input:invalid { box-shadow: none; }

.btn-register { background: var(--gold); border: none; font-weight: 600; }
.btn-register:hover { background: #d1943f; }
.btn-login { border: 2px solid var(--navy); color: var(--navy); font-weight: 600; }
.btn-login:hover { background: var(--navy); color: #fff; }

.error-msg { color: red; text-align: center; margin-bottom: 15px; }

.input-group-text { cursor: pointer; }

.password-wrapper { position: relative; }
#togglePassword { position: absolute; top: 50%; right: 10px; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: #666; }

#passwordMessage { font-size: 0.85rem; margin-top: 5px; }
.password-weak { color: red; }
.password-medium { color: orange; }
.password-strong { color: green; }

@media (max-width: 576px) {
    .register-card { padding: 30px 20px; }
    h4 { font-size: 1.4rem; }
    h5 { font-size: 1.1rem; }
    .form-control, .form-select { font-size: 0.9rem; }
    .btn-register, .btn-login { font-size: 0.95rem; padding: 10px; }
}
</style>
</head>

<body>
<div class="register-wrapper">
    <div class="register-card">

        <div class="text-center">
            <img src="images/logo.jpg" class="logo" alt="DITSCF Logo">
            <h4>DITSCF</h4>
            <div class="motto">ONE FAMILY FOR GOSPEL</div>
            <h5>Member Registration</h5>
        </div>

        <?php if(!empty($error)) { echo '<div class="error-msg">'.$error.'</div>'; } ?>

        <form method="POST" class="mt-4">

            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="full_name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Gender</label>
                <select name="gender" class="form-select" required>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Course</label>
                <select name="course" class="form-select" required>
                    <option value="">Select Course</option>
                    <option>Computer Engineering</option>
                    <option>Information Technology</option>
                    <option>Renewable and Electrical Engineering</option>
                    <option>Biomedical Engineering</option>
                    <option>Electrical Engineering</option>
                    <option>Civil Engineering</option>
                    <option>Mechanical Engineering</option>
                    <option>Mining Engineering</option>
                    <option>Oil and Gas Engineering</option>
                    <option>Communication System Technology</option>
                    <option>Multimedia and Film Technology</option>
                    <option>Laboratory Science</option>
                    <option>Food Science Technology</option>
                    <option>Telecommunication Engineering</option>
                    <option>Other</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Year of Study</label>
                <select name="year_of_study" class="form-select">
                    <option value="">Select Year</option>
                    <option>1st Year</option>
                    <option>2nd Year</option>
                    <option>3rd Year</option>
                    <option>4th Year</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Level</label>
                <select name="level" class="form-select">
                    <option value="">Select Level</option>
                    <option>Diploma</option>
                    <option>Bachelor</option>
                    <option>Masters</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Study Status</label>
                <select name="study_status" class="form-select">
                    <option value="">Select Status</option>
                    <option>Continuing</option>
                    <option>Postponed</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Registering As</label>
                <select name="user_type" class="form-select" required>
                    <option value="student">Student</option>
                    <option value="associate">Associate</option>
                    <option value="missionary">Missionary</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required
                       pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"
                       title="Please enter a valid email address">
            </div>

            <div class="mb-4 password-wrapper">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <input type="password" name="password" id="password" class="form-control" required
                           pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{6,}"
                           title="Password must contain uppercase, lowercase, number, symbol and at least 6 characters"
                           onkeyup="checkPasswordStrength()">
                    <span class="input-group-text" id="togglePassword">
                        <i class="fa fa-eye"></i>
                    </span>
                </div>
                <div id="passwordMessage">Enter a strong password</div>
            </div>

            <button type="submit" class="btn btn-register w-100 mb-2">Register</button>
            <a href="login.php" class="btn btn-login w-100">Already Registered? Login</a>

        </form>
    </div>
</div>

<script>
const togglePasswordBtn = document.getElementById('togglePassword');
const passwordInput = document.getElementById('password');
const passwordMessage = document.getElementById('passwordMessage');

togglePasswordBtn.addEventListener('click', function() {
    const icon = togglePasswordBtn.querySelector('i');
    if(passwordInput.type === 'password'){
        passwordInput.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
});

// Live password strength
passwordInput.addEventListener('input', function() {
    const val = passwordInput.value;
    let strength = 0;
    if(val.match(/[a-z]/)) strength++;
    if(val.match(/[A-Z]/)) strength++;
    if(val.match(/\d/)) strength++;
    if(val.match(/[\W_]/)) strength++;
    if(val.length >= 6) strength++;

    if(strength <= 2){
        passwordMessage.textContent = "Weak password";
        passwordMessage.className = "password-weak";
    } else if(strength === 3 || strength === 4){
        passwordMessage.textContent = "Medium password";
        passwordMessage.className = "password-medium";
    } else if(strength === 5){
        passwordMessage.textContent = "Strong password";
        passwordMessage.className = "password-strong";
    } else {
        passwordMessage.textContent = "Enter a strong password";
        passwordMessage.className = "";
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
