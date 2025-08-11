<?php
require 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>How to Order & Pay</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            padding: 2rem 0;
            color: #333;
        }
        .guide-card {
            max-width: 800px;
            margin: 0 auto;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
            border-radius: 15px;
            background: white;
            padding: 2rem;
        }
        h1 {
            color: #2c3e50;
            font-weight: 600;
            position: relative;
            padding-bottom: 0.5rem;
            text-align: center;
        }
        h1::after {
            content: '';
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            bottom: 0;
            width: 50px;
            height: 3px;
            background: #2c3e50;
        }
        p, li {
            color: #495057;
            line-height: 1.6;
        }
        ol {
            padding-left: 1.5rem;
            margin-bottom: 1.5rem;
        }
        ol li {
            margin-bottom: 1rem;
            font-size: 1.1rem;
            position: relative;
            padding-left: 2rem;
        }
        ol li::before {
            content: '\f058'; /* Font Awesome check-circle icon */
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            color: #28a745;
            position: absolute;
            left: 0;
            top: 0.2rem;
            font-size: 1.2rem;
        }
        .note {
            background: #e9ecef;
            padding: 1rem;
            border-radius: 8px;
            border-left: 4px solid #2c3e50;
            font-weight: 500;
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
            .guide-card {
                padding: 1.5rem;
            }
            h1 {
                font-size: 1.8rem;
            }
            ol li {
                font-size: 1rem;
            }
            .note {
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card guide-card">
            <h1>How to Order & Pay</h1>
            <p class="mt-3">Follow these simple steps to enjoy your food:</p>
            <ol>
                <li>Visit the vendor page you want to order from.</li>
                <li>Check their menu and note down your choice.</li>
                <li>Call or message the vendor using their contact number.</li>
                <li>Make the payment using the provided UPI ID.</li>
                <li>Collect your order at the counter or get it delivered to your table.</li>
            </ol>
            <p class="note"><strong>Note:</strong> Always confirm your payment before collecting your order.</p>
            <div class="text-center mt-4">
                <a href="index.php" class="btn btn-primary"><i class="fas fa-arrow-left me-2"></i>Back to Home</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>