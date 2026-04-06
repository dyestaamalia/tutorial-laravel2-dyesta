<!DOCTYPE html>
<html>
<head>
    <title>Registration</title>
</head>
<body>
<h2 style="margin-left:80px;">Registration</h2>

<form method="post" action="/register">
    @csrf
    <table>
        <tr>
            <td>Email</td>
            <td><input type="email" name="email" style="margin-left:5px;" required></td>
        </tr>
        <tr><td colspan="2" height="10"></td></tr>

        <tr>
            <td>Nama</td>
            <td><input type="text" name="name" style="margin-left:5px;" required></td>
        </tr>
        <tr><td colspan="2" height="10"></td></tr>

        <tr>
            <td>Password</td>
            <td><input type="password" name="password" style="margin-left:5px;" required></td>
        </tr>
        <tr><td colspan="2" height="10"></td></tr>

        <tr>
            <td></td>
            <td>
                <input type="submit" value="Register" style="background-color:#139013; border:1px solid #139013; color:white; padding:5px 10px; border-radius:5px;">
                <a href="/login" style="margin-left:45px; color:#007FFF;">Sudah punya akun? Login</a>
            </td>
        </tr>

        @if(session('success'))
        <tr>
            <td></td>
            <td>
                <p style="color:black; margin-top:5px;">{{ session('success') }}</p>
            </td>
        </tr>
        @endif
    </table>
</form>
</body>
</html>