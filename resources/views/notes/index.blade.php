<!DOCTYPE html>
<html>

<head>

    <title>Notes_List</title>
</head>

<body>
    <h1>Notes Lists</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($notes as $note)
            <tr>
                <td>{{ $note->id }}</td>
                <td>{{ $note->title }}</td>
                <td><a href="#">Edit</a>
                <a href="{{ url('/notes/'.$note->id) }}">view</a>
                    <a href="#">Delete</a>
                </td>
            </tr>

            @endforeach
        </tbody>
    </table>

</body>

</html>