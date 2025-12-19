<!DOCTYPE html>
<html>
<head>
<title>Login Admin</title>
<style>
body{background:black;color:white;font-family:Arial;}
form{
    width:300px;
    margin:100px auto;
    background:white;
    color:black;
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

<form method="post" action="/login/admin/proses.php">
<h3>Login Admin</h3>
<input type="text" name="user" placeholder="Username" required>
<input type="password" name="pass" placeholder="Password" required>
<button type="submit">Login</button>
</form>

</body>
</html>
