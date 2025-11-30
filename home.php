<!DOCTYPE html>
<html>
<head>
    <title>My Home Page</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #e6f2ff; /* Light blue background */
        }

        /* Header */
        .header {
            background: #0066cc; /* Blue */
            color: white;
            padding: 15px;
            text-align: center;
            font-size: 24px;
        }

        /* Navigation buttons */
        .nav {
            text-align: center;
            background: #004c99; /* Dark blue */
            padding: 10px 0;
        }

        .nav a {
            padding: 10px 20px;
            background: #0073e6; /* Button blue */
            color: white;
            text-decoration: none;
            margin: 5px;
            border-radius: 5px;
            display: inline-block;
        }

        .nav a:hover {
            background: #3399ff; /* Light blue hover */
        }

        /* Layout sections */
        .container {
            display: flex;
        }

        .left-bar {
            width: 20%;
            background: #ffcc99; /* Light orange */
            padding: 20px;
            height: 400px;
        }

        .content {
            width: 60%;
            background: #ffffff; /* White */
            padding: 20px;
            min-height: 400px;
        }

        .right-bar {
            width: 20%;
            background: #ffcc99; /* Matching left */
            padding: 20px;
            height: 400px;
        }

        /* Footer */
        .footer {
            background: #0066cc; /* Blue */
            color: white;
            padding: 10px;
            text-align: center;
            margin-top: 10px;
        }
    </style>
</head>

<body>

    <!-- Header -->
    <div class="header">Welcome to My Home Page</div>

    <!-- Navigation -->
    <div class="nav">
        <a href="home.php">Home</a>
        <a href="Contact.php">Contact</a>
        <a href="Features.php">Feature</a>
        <a href="index.php">About</a>
        <a href="login.php">Login</a>
     <!-- <button class="login-btn" onclick="window.location.href='login.php'">Login</button> -->

    </div>

    <!-- Page Layout -->
    <div class="container">
        <div class="left-bar">Left Bar</div>

        <div class="content">
           <h2>This Is My Home Page</h2>
            <p>Home 1.</p>
            <p>Home 2.</p>
            <p>Home 3.</p>
            
        </div>

        <div class="right-bar">Right Bar</div>
    </div>

    <!-- Footer -->
    <div class="footer">© 2025 My Website</div>

</body>
</html>