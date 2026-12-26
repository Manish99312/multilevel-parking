<?php require_once __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parking System Login</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>

        body{
            margin:0;
            padding:0;
            height:100vh;
            background:linear-gradient(135deg,#0f172a,#1e3a8a,#2563eb);
            display:flex;
            justify-content:center;
            align-items:center;
            font-family:Arial, Helvetica, sans-serif;
        }

        .login-box{

            width:400px;
            background:#fff;
            border-radius:15px;
            padding:35px;
            box-shadow:0px 10px 25px rgba(0,0,0,.3);

        }

        .logo{

            font-size:60px;
            color:#0d6efd;
            text-align:center;
        }

        h3{

            text-align:center;
            font-weight:bold;
            margin-top:10px;

        }

        p{

            text-align:center;
            color:gray;

        }

        .input-group-text{

            background:#0d6efd;
            color:white;
            border:none;

        }

        .form-control{

            height:45px;

        }

        .btn-login{

            background:#0d6efd;
            color:white;
            font-weight:bold;
            height:45px;

        }

        .btn-login:hover{

            background:#084298;
            color:white;

        }

        .footer{

            text-align:center;
            margin-top:20px;
            color:gray;
            font-size:14px;

        }

    </style>

</head>
<body>

<div class="login-box">

    <div class="logo">
        <i class="fa-solid fa-square-parking"></i>
    </div>

    <h3>Multilevel Parking System</h3>

    <p>Admin & Staff Login</p>

    <form action="login_check.php" method="POST">

        <div class="mb-3">

            <label class="form-label">Username</label>

            <div class="input-group">

                <span class="input-group-text">
                    <i class="fa-solid fa-user"></i>
                </span>

                <input
                type="text"
                name="username"
                class="form-control"
                placeholder="Enter Username"
                required>

            </div>

        </div>

        <div class="mb-3">

            <label class="form-label">Password</label>

            <div class="input-group">

                <span class="input-group-text">
                    <i class="fa-solid fa-lock"></i>
                </span>

                <input
                type="password"
                id="password"
                name="password"
                class="form-control"
                placeholder="Enter Password"
                required>

                <span class="input-group-text"
                onclick="showPassword()"
                style="cursor:pointer;background:#198754;">

                    <i class="fa-solid fa-eye" id="eye"></i>

                </span>

            </div>

        </div>

        <button class="btn btn-login w-100" name="login">
            <i class="fa-solid fa-right-to-bracket"></i>
            Login
        </button>

    </form>

    <div class="footer">

        © 2026 Multilevel Parking System

    </div>

</div>

<script>

function showPassword(){

var x=document.getElementById("password");
var eye=document.getElementById("eye");

if(x.type==="password")
{
    x.type="text";
    eye.className="fa-solid fa-eye-slash";
}
else
{
    x.type="password";
    eye.className="fa-solid fa-eye";
}

}

</script>

</body>
</html>
