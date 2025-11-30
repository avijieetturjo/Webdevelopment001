<!DOCTYPE html>
<html>
<head>
  <title>Login</title>

  <style>
    body {
      font-family: Arial;
      background-color: #f5f5dc;
    }

    .box {
      width: 300px;
      margin: 40px auto;
      padding: 20px;
      background: white;
      border: 1px solid #ccc;
      text-align: center;
    }

    input, button {
      width: 90%;
      padding: 8px;
      margin-top: 10px;
    }

    button {
      background: lightcoral;
      color: white;
      border: none;
    }

    #logoutBox {
      display: none;
    }
  </style>

  <script>
    function loginUser() {
      document.getElementById("loginBox").style.display = "none";
      document.getElementById("logoutBox").style.display = "block";
    }

    function logoutUser() {
      document.getElementById("logoutBox").style.display = "none";
      document.getElementById("loginBox").style.display = "block";
    }
  </script>

</head>
<body>

  <!-- LOGIN FORM -->
  <div class="box" id="loginBox">
    <h3>Login</h3>

    <input type="text" placeholder="Username" required><br>
    <input type="password" placeholder="Password" required><br>

    <button onclick="loginUser()">Login</button>
  </div>

  <!-- LOGOUT SECTION -->
  <div class="box" id="logoutBox">
    <h3>You are logged in!</h3>
    <button onclick="logoutUser()">Logout</button>
  </div>

</body>
</html>
