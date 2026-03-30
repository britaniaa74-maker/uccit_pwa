<!DOCTYPE html>
<html>

<head>

<title>UCC IT App</title>

<style>

body{
font-family: Arial;
margin:0;
}

nav{
background:#002366;
padding:15px;
}

nav a{
color:white;
margin-right:20px;
text-decoration:none;
font-weight:bold;
}

.container{
padding:20px;
}

.fab{
position:fixed;
bottom:20px;
right:20px;
background:#002366;
color:white;
padding:15px;
border-radius:50%;
text-decoration:none;
}

</style>

</head>

<body>

<nav>

<a href="/">Home</a>
<a href="/directory">Directory</a>
<a href="/courses">Courses</a>
<a href="/admissions">Admissions</a>
<a href="/social">Social</a>

</nav>

<div class="container">

@yield('content')

</div>

<a href="mailto:hod@ucc.edu.jm" class="fab">Email</a>

</body>

</html>