<?php
require 'db.php';
require 'email_helper.php';
session_start();

$message = '';
$vendor_id = isset($_GET['vendor_id']) ? intval($_GET['vendor_id']) : 0;

// Validate vendor_id
if ($vendor_id <= 0) {
    $message = "Invalid vendor ID.";
}

// CSRF token generation
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $message = "Invalid CSRF token.";
    } else {
        $vendor_id = intval($_POST['vendor_id']);
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $message_text = trim($_POST['message'] ?? '');
        $created_at = date('Y-m-d H:i:s');

        // Input validation
        if (empty($name) || empty($email) || empty($message_text)) {
            $message = "All fields are required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = "Invalid email format.";
        } elseif ($vendor_id <= 0) {
            $message = "Invalid vendor ID.";
        } else {
            try {
                // Insert feedback into database
                $stmt = $pdo->prepare("INSERT INTO feedback (vendor_id, name, email, message, created_at) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$vendor_id, $name, $email, $message_text, $created_at]);

                // Send email notification to admin
                $emailBody = "
                    <h3>New Feedback Submitted</h3>
                    <p><strong>Vendor ID:</strong> {$vendor_id}</p>
                    <p><strong>Name:</strong> " . htmlspecialchars($name) . "</p>
                    <p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>
                    <p><strong>Message:</strong> " . nl2br(htmlspecialchars($message_text)) . "</p>
                    <p><strong>Submitted At:</strong> {$created_at}</p>
                ";
                $altBody = "Vendor ID: {$vendor_id}\nName: {$name}\nEmail: {$email}\nMessage: {$message_text}\nSubmitted At: {$created_at}";

                $emailResult = sendEmail(
                    'pathanakil0415@gmail.com', // Admin email
                    'Smart Bazar Admin',
                    'New Feedback Submission - Smart Bazar',
                    $emailBody,
                    $altBody
                );

                if ($emailResult['success']) {
                    $message = "Feedback submitted successfully! Thank you.";
                } else {
                    $message = "Feedback submitted, but email notification failed: " . $emailResult['error'];
                }

                // Redirect after 3 seconds to show the message
                header("Refresh: 3; url=vendor.php?id=" . $vendor_id);
            } catch (PDOException $e) {
                $message = "Database error: " . $e->getMessage();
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
    <title>Submit Feedback</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            padding: 2rem 0;
            color: #333;
        }
        .feedback-card {
            max-width: 500px;
            margin: 0 auto;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
            border-radius: 15px;
            background: white;
            padding: 2rem;
        }
        h2 {
            color: #2c3e50;
            font-weight: 600;
            position: relative;
            padding-bottom: 0.5rem;
            text-align: center;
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
        .alert {
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .btn {
            border-radius: 8px;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }
        .btn:hover {
            transform: scale(1.05);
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
            .feedback-card {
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
    <div class="container">
        <div class="card feedback-card">
            <h2>Submit Feedback</h2>

            <?php if ($message): ?>
            <div class="alert alert-<?= strpos($message, 'successfully') !== false ? 'success' : 'danger' ?> text-center">
                <?= htmlspecialchars($message) ?>
            </div>
            <?php endif; ?>

            <form method="POST">
                <input type="hidden" name="vendor_id" value="<?= $vendor_id ?>">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                <div class="mb-3">
                    <label for="name" class="form-label">Your Name</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                        <input type="text" id="name" name="name" class="form-control" placeholder="Enter your name" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Your Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="message" class="form-label">Your Feedback</label>
                    <textarea id="message" name="message" class="form-control" rows="5" placeholder="Write your feedback here" required></textarea>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-50"><i class="fas fa-paper-plane me-2"></i>Submit</button>
                    <a href="vendor.php?id=<?= $vendor_id ?>" class="btn btn-secondary w-50"><i class="fas fa-arrow-left me-2"></i>Back</a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>