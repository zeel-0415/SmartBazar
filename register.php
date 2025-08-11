<?php
require 'db.php';
session_start();

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash(trim($_POST['password']), PASSWORD_BCRYPT);
    $role = $_POST['role'];

    // Vendor fields
    $category = $_POST['category'] ?? '';
    $description = $_POST['description'] ?? '';
    $location = $_POST['location'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $upi_id = $_POST['upi_id'] ?? '';
    $image_path = '';

    if (!in_array($role, ['vendor', 'visitor'])) {
        $message = "Invalid role selected.";
    } else {
        // Check email exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            $message = "Email already registered.";
        } else {
            // Insert into users
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$name, $email, $password, $role])) {
                $user_id = $pdo->lastInsertId();

                // Handle vendor details if role is vendor
                if ($role === 'vendor') {
                    if (!empty($_FILES['image']['name'])) {
                        $filename = time() . "_" . basename($_FILES['image']['name']);
                        move_uploaded_file($_FILES['image']['tmp_name'], "Uploads/" . $filename);
                        $image_path = $filename;
                    }

                    $stmtVendor = $pdo->prepare("
                        INSERT INTO vendors (user_id, name, category, description, location, phone, upi_id, image_path, status) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')
                    ");
                    $stmtVendor->execute([$user_id, $name, $category, $description, $location, $phone, $upi_id, $image_path]);
                }

                $message = "Registration successful! You can now login.";
            } else {
                $message = "Registration failed.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            color: #333;
            padding: 2rem 0;
        }
        .register-card {
            max-width: 500px;
            width: 100%;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
            border-radius: 15px;
            background: white;
            padding: 2rem;
        }
        .form-label {
            color: #2c3e50;
            font-weight: 600;
        }
        .form-control, .input-group-text {
            border-radius: 8px;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        .form-control:focus {
            border-color: #2c3e50;
            box-shadow: 0 0 8px rgba(44, 62, 80, 0.2);
        }
        .input-group-text {
            background: #e9ecef;
            color: #2c3e50;
        }
        .password-wrapper {
            position: relative;
        }
        .password-wrapper .form-control {
            padding-right: 40px;
        }
        .password-wrapper .toggle-password {
            position: absolute;
            top: 50%;
            right: 10px;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6c757d;
            transition: color 0.3s ease;
        }
        .password-wrapper .toggle-password:hover {
            color: #2c3e50;
        }
        #vendorFields {
            transition: all 0.3s ease;
        }
        .btn {
            border-radius: 8px;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }
        .btn:hover {
            transform: scale(1.05);
        }
        .alert {
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        h2 {
            color: #2c3e50;
            font-weight: 600;
            position: relative;
            padding-bottom: 0.5rem;
        }
        h2::after {
            content: '';
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            bottom: 0;
            width: 50px;
            height: 3px;
            background: #2c3e50;
        }
        .text-center a {
            color: #2c3e50;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        .text-center a:hover {
            color: #1a252f;
        }
        @media (max-width: 576px) {
            .register-card {
                padding: 1.5rem;
            }
            h2 {
                font-size: 1.5rem;
            }
            .form-control, .btn {
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <div class="card register-card">
        <h2 class="text-center mb-4">Register</h2>

        <?php if ($message): ?>
        <div class="alert alert-<?= strpos($message, 'successful') !== false ? 'success' : 'danger' ?> text-center"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="name" class="form-label">Full Name</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" id="name" name="name" class="form-control" placeholder="Enter your name" required>
                </div>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required>
                </div>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group password-wrapper">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
                    <i class="fas fa-eye toggle-password" onclick="togglePassword()"></i>
                </div>
            </div>
            <div class="mb-3">
                <label for="role" class="form-label">Role</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                    <select name="role" id="role" class="form-control" required onchange="toggleVendorFields()">
                        <option value="">-- Select Role --</option>
                        <option value="vendor">Vendor</option>
                        <option value="visitor">Visitor</option>
                    </select>
                </div>
            </div>

            <!-- Vendor extra fields -->
            <div id="vendorFields" style="display:none;">
                <div class="mb-3">
                    <label for="category" class="form-label">Category</label>
                    <input type="text" id="category" name="category" class="form-control" placeholder="Enter category">
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" class="form-control" rows="4" placeholder="Describe your business"></textarea>
                </div>
                <div class="mb-3">
                    <label for="location" class="form-label">Location</label>
                    <input type="text" id="location" name="location" class="form-control" placeholder="Enter location">
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label">Phone</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-phone"></i></span>
                        <input type="text" id="phone" name="phone" class="form-control" placeholder="Enter phone number">
                    </div>
                </div>
                <div class="mb-3">
                    <label for="upi_id" class="form-label">UPI ID</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-wallet"></i></span>
                        <input type="text" id="upi_id" name="upi_id" class="form-control" placeholder="Enter UPI ID">
                    </div>
                </div>
                <div class="mb-3">
                    <label for="image" class="form-label">Upload Document</label>
                    <input type="file" id="image" name="image" class="form-control" accept="image/*,.pdf">
                </div>
            </div>

            <button type="submit" class="btn btn-success w-100 mb-2">Register</button>
            <p class="text-center mt-3">Already have an account? <a href="login.php" class="text-decoration-none">Login here</a></p>
        </form>
    </div>

    <script>
        function toggleVendorFields() {
            const role = document.getElementById('role').value;
            document.getElementById('vendorFields').style.display = (role === 'vendor') ? 'block' : 'none';
        }

        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.querySelector('.toggle-password');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>