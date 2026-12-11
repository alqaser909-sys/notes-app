<!DOCTYPE html>
<html>

<head>

    <title>Users</title>
</head>

<body>
    <h1>Users List</h1>
    <ul>
        @foreach ($users as $user)
        <li>
            {{ $user['name'] }}
            <a href="{{ url('/user/'.$user['id']) }}">View Details</a>
        </li>

        @endforeach
        <p><a href="/"><strong>Home </strong> </a></p>

    </ul>
</body>

</html>