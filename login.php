<?php
// login.php
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            /* background:linear-gradient(135deg,#0d6efd,#5aa9ff); */
        }

        .login-box{
            width:400px;
            background:#fff;
            padding:40px;
            border-radius:15px;
            box-shadow:0 10px 30px rgba(0,0,0,.25);
        }

        .login-box h2{
            text-align:center;
            color:black;
            margin-bottom:10px;
        }

        .login-box p{
            text-align:center;
            color:#666;
            margin-bottom:30px;
        }

        .input-box{
            margin-bottom:20px;
        }

        .input-box label{
            display:block;
            margin-bottom:8px;
            color:black;
            font-weight:bold;
        }

        .input-box input{
            width:100%;
            padding:12px;
            border:1px solid #ccc;
            border-radius:8px;
            font-size:16px;
            outline:none;
            transition:.3s;
        }

        .input-box input:focus{
            border-color:#0d6efd;
            box-shadow:0 0 8px rgba(13,110,253,.3);
        }

        .btn{
            width:100%;
            padding:13px;
            border:none;
            background:#0d6efd;
            color:#fff;
            font-size:18px;
            border-radius:8px;
            cursor:pointer;
            transition:.3s;
        }

        .btn:hover{
            background:#0b5ed7;
        }

        .register-link{
            text-align:center;
            margin-top:20px;
        }

        .register-link a{
            color:#0d6efd;
            text-decoration:none;
            font-weight:bold;
        }

        .register-link a:hover{
            text-decoration:underline;
        }

        @media(max-width:450px){
            .login-box{
                width:90%;
                padding:30px;
            }
        }

    </style>
</head>
<body>

<div class="login-box">

    <h2>Login</h2>

    <form action="login_process.php" method="POST">

        <div class="input-box">
            <label>Username</label>
            <input type="text" name="username" placeholder="Enter Username" required>
        </div>

        <div class="input-box">
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter Password" required>
        </div>

        <button type="submit" name="login" class="btn">Login</button>

    </form>

</div>

</body>
</html>