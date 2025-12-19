<!DOCTYPE html>
<html>
<head>
<title>Login Mahasiswa</title>
<style>
body{background:#4b6cb7;font-family:Arial;}
form{
    width:300px;
    margin:100px auto;
    background:white;
    padding:20px;
    border-radius:10px;
}
input,button{
    width:100%;
    margin:8px 0;
    padding:8px;
}
</style>
</head>
<body>

<form method="post" action="/login/mahasiswa/proses.php">
<h3>Login Mahasiswa</h3>
<input type="text" name="nim" placeholder="NIM" required>
<button type="submit">Login</button>
</form>

</body>
</html>
