<?php
include "config/db.php";

    if(isset($_POST['register']))
    {
        $fname = $_POST['full_name'];
        $email = $_POST['email'];
        $ph_number= $_POST['phone'];
        $cnic = $_POST['cnic'];
        $address = $_POST['address'];
        $password = $_POST['password'];
        $cpassword = $_POST['confirmPassword'];
        $gender = $_POST['gender'];
        $hostel = $_POST['hostel'];

        // check password
        if($password == $cpassword)
        {
           $hash = password_hash($password,PASSWORD_DEFAULT);
        } else {
            $message =  '<div class="alert alert-danger" role="alert">Passwords do not match!</div>';
        }
         
        $stmt = "INSERT INTO hostel_register (full_name,email,phone,cnic,address,password,gender,hostel)
        VALUES ('$fname','$email','$ph_number','$cnic','$address','$hash','$gender','$hostel') ";
        $sql = mysqli_query($conn,$stmt);

       if($sql){
          echo '<div class="alert alert-success" role="alert">Registration Successful!</div>';
            // header("location: login.php");
        } else {
           $message = '<div class="alert alert-danger" role="alert">Registration Failed! </div>';
        }
    }
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Registration Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h4 class="card-title mb-4 text-center">User Registration</h4>
                        <form method="POST" id="registrationForm">
                            <!-- Full Name -->
                            <div class="mb-3">
                                <label for="fullName" class="form-label">Full Name</label>
                                <input type="text" name="full_name" class="form-control" id="fullName" placeholder="Enter your full name" required>
                            </div>
                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control" id="email" placeholder="Enter your email" required>
                            </div>
                            <!-- Phone -->
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" name="phone" placeholder="Enter your phone number" required>
                            </div>
                            <!-- CNIC / ID -->
                            <div class="mb-3">
                                <label for="cnic" class="form-label">CNIC / ID</label>
                                <input type="text" class="form-control" name="cnic" placeholder="Enter CNIC (e.g. 12345-1234567-1)" required>
                            </div>
                            <!-- Address -->
                            <div class="mb-3">
                                <label for="address" class="form-label">Address</label>
                                <textarea class="form-control" name="address" rows="2" placeholder="Enter your address" required></textarea>
                            </div>
                            <!-- Password -->
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" name="password" placeholder="Enter password" required>
                            </div>
                            <!-- Confirm Password -->
                            <div class="mb-3">
                                <label for="confirmPassword" class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" name="confirmPassword" placeholder="Confirm password" required>
                            </div>
                            <!-- Gender -->
                            <div class="mb-3">
                                <label class="form-label d-block">Gender</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="male" value="Male" required>
                                    <label class="form-check-label" for="male">Male</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="female" value="Female" required>
                                    <label class="form-check-label" for="female">Female</label>
                                </div>
                            </div>
                            <!-- Hostel Selection -->
                            <div class="mb-3">
                                <label for="hostel" class="form-label">Select Hostel</label>
                                <select class="form-select" name="hostel" required>
                                    <option value="">Choose Hostel</option>
                                    <option value="Green Hostel">Green Hostel</option>
                                    <option value="Blue Hostel">Blue Hostel</option>
                                    <option value="Red Hostel">Red Hostel</option>
                                </select>
                            </div>
                            <!-- Submit Button -->
                            <div class="d-grid">
                                <button type="submit" name="register" class="btn btn-primary">Register</button>
                            </div>
                            <p class="text-center mt-3 small text-muted">Already registered? <a href="#">Login here</a></p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>