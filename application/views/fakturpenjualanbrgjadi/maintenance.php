<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Under Maintenance</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #ff7b00, #ff3f3f);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            overflow: hidden;
        }

        .container {
            text-align: center;
            animation: fadeIn 1.5s ease-in-out;
        }

        h1 {
            font-size: 4rem;
            font-weight: bold;
            margin-bottom: 1rem;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }

        .gear-container {
            margin: 2rem auto;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .gear {
            width: 60px;
            height: 60px;
            border: 8px solid #ffffff;
            border-top: 8px solid #ffcc00;
            border-radius: 50%;
            animation: spin 2s linear infinite;
        }

        .gear:nth-child(2) {
            animation-delay: -1s;
            margin-left: -20px;
        }

        a {
            text-decoration: none;
            color: #ffcc00;
            font-weight: bold;
            border: 2px solid #ffcc00;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: all 0.3s ease-in-out;
        }

        a:hover {
            background: #ffcc00;
            color: #ff3f3f;
        }

        @keyframes spin {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Under Maintenance</h1>
        <p>We're currently making improvements. Please check back later.</p>
        <div class="gear-container">
            <div class="gear"></div>
            <div class="gear"></div>
        </div>
        <a href="#">Contact MIS</a>
    </div>
</body>
</html>
