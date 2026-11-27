<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
</head>
<body>

    <h1>Welcome to Notes Application</h1>

    <h2>Home Page</h2>

    <a href="/users">View Users</a>

    <ul>
        @foreach ($users as $user)
            <li>
                <a href="{{ '/user/'.$user['id'] }}">
                    {{ $user['name'] }} - View Details
                </a>
            </li>
        @endforeach
    </ul>

    <br><br>

    <a href="/about">About</a>

    <br><br>

    <a href="/contact">Contact</a>

</body>
</html>