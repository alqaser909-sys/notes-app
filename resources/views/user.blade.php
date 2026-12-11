<!DOCTYPE html>
<html>

<head>

    <title>User_Details</title>
</head>

<body>
    <h1>User Details</h1>
    <p><strong>Name : {{ $user['name'] }}</strong></p>
    <p><strong>Email : {{ $user['email'] }}</strong></p>

    <p><strong>Phone Number : {{ $user['phone_number'] }}</strong></p>
    <p><a href="/users"><strong>return to users </strong> </a></p>
    <p><a href="/"><strong>Home </strong> </a></p>


</body>

</html>