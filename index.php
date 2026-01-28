<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Judul Mabim  -->
    <title>Mabim Fasilkom 2026</title> 
    <link rel="icon" href="assets/img/Logo unsub (3).webp">
    <!-- css internal -->
     <style>
        * {
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }
        body {
            margin: 0;
            height: 100vh;
            background: linear-gradient(135deg, #4f46e5, #06b6d4);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        /* content */
        .login-class {
            background: white;
            padding: 30px;
            width: 320px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgb( 0, 0, 0.15);
        }
        .login {
            color: palevioletred;
            text-align: center;
        }
     </style>
     <!-- css external -->
      <link rel="stylesheet" href="assets/css/style.css" />
</head>
<body>
    <!-- <h1>hello wolrd </h1>
    <h2>saya peserta mabim</h2> -->
    <div class="login-class">
        <h2 class="login" style="color: black">LOGIN</h2>
        <form action="login.php" method="post" onsubmit="return validasi();">
            <label for="">USERNAME</label>
            <input type="text" name="username" id="username"/>
            <label for="">PASSWORD</label>
            <input type="password" name="password" id="password"/>

            <div class="error" id="errorMsg"></div>
            <input type="submit" class="login-button" value="LOGIN"/>
        </form>
    </div>
    <script src="assets/js/script.js" ></script>
</body>
</html>
