<!DOCTYPE html>
<html>

<head>

    <title>Users</title>
</head>

<body>
    <h1>Users Information</h1>
    @foreach ($users as $user)
    <h2>Name : {{ $user['name'] }}</h2>

    @endforeach
    <a href="/">Back to Home</a>
</body>

</html>