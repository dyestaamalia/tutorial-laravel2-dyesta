<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
</head>
<body>
<h2 style="margin-left:80px;">Selamat datang, {{ $user->name }}</h2>
<a href="/logout" 
   style="margin-left:80px;
          background-color:#007FFF;   /* biru */
          border:1px solid #007FFF; 
          color:white; 
          padding:5px 10px; 
          border-radius:5px; 
          text-decoration:none;
          display:inline-block;">
    Logout
</a>

</body>
</html>