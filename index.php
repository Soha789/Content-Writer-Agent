<?php
// Start the session to track if user clicked "Get Started"
session_start();

// Check if the "Get Started" button was clicked
$showEmbed = isset($_GET['start']) && $_GET['start'] == 'true';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Content Writer</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .welcome-container {
            text-align: center;
            background: white;
            padding: 60px 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 500px;
            animation: fadeIn 0.8s ease-in;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h1 {
            color: #333;
            font-size: 2.5em;
            margin-bottom: 20px;
        }

        p {
            color: #666;
            font-size: 1.2em;
            margin-bottom: 40px;
            line-height: 1.6;
        }

        .get-started-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 50px;
            font-size: 1.2em;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .get-started-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }

        .embed-container {
            width: 100vw;
            height: 100vh;
            margin: 0;
            padding: 0;
        }

        .embed-container iframe {
            width: 100%;
            height: 100%;
            border: none;
        }
    </style>
</head>
<body>
    <?php if (!$showEmbed): ?>
        <!-- Welcome Screen -->
        <div class="welcome-container">
            <h1>👋 Welcome!</h1>
            <p>Get ready to experience our amazing Content Writer tool. Click the button below to get started!</p>
            <a href="?start=true" class="get-started-btn">Get Started</a>
        </div>
    <?php else: ?>
        <!-- Embedded Content -->
        <div class="embed-container">
            <iframe src="https://v0-content-writer-agent-rosy.vercel.app/" 
                    title="Content Writer Tool"
                    allowfullscreen>
            </iframe>
        </div>
    <?php endif; ?>
</body>
</html>
