<!DOCTYPE html>
<html >
<head>
  
    <title>User</title>
</head>
<body>
    <h1>User Information</h1>
   <h2>Name : {{ $user['name'] }}</h2>
   <p>Email : {{ $user['email'] }}</p>
   <p>Phone Number : {{ $user['phone_number'] }}</p>
   <a href="/">Back to Home</a>
</body>
</html>