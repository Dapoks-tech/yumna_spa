<!DOCTYPE html>
<html>
<head>
    <title>Login - Yumna Baby Spa</title>
    <style>
        body { font-family: Arial; background: #f0f0f0; display: flex; justify-content: center; padding-top: 50px; }
        .kotak-login { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 300px; }
        input { width: 100%; padding: 10px; margin: 8px 0; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #007bff; color: white; padding: 10px 15px; border: none; border-radius: 4px; width: 100%; cursor: pointer; font-weight: bold;}
    </style>
</head>
<body>

<div class="kotak-login">
    <h2 align="center">Yumna Baby Spa</h2>
    <form method="post" action="cek_login.php">
        <label>Username:</label>
        <input type="text" name="username" placeholder="Masukkan username" required>

        <label>Password:</label>
        <input type="password" name="password" placeholder="Masukkan password" required>

        <br><br>
        <button type="submit">LOGIN</button>
    </form>
</div>

</body>
</html>