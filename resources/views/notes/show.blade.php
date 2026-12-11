<!DOCTYPE html>
<html>
<head>
    <title>Note Details</title>
</head>
<body>

    <h1>Note Details</h1>

    <p>
        <strong>ID:</strong>
        {{ $note->id }}
    </p>

    <p>
        <strong>User ID:</strong>
        {{ $note->user_id }}
    </p>

    <p>
        <strong>Title:</strong>
        {{ $note->title }}
    </p>

    <p>
        <strong>Content:</strong>
        {{ $note->content }}
    </p>

    <p>
        <strong>Archived:</strong>
        {{ $note->is_archived ? 'Yes' : 'No' }}
    </p>

    <p>
        <strong>Created At:</strong>
        {{ $note->created_at }}
    </p>

    <p>
        <strong>Updated At:</strong>
        {{ $note->updated_at }}
    </p>

    <h2>Tags</h2>

    <ul>
        @forelse ($note->tags as $tag)
            <li>{{ $tag->name }}</li>
        @empty
            <li>No Tags</li>
        @endforelse
    </ul>

    <a href="{{ url('/notes') }}">Back to Notes</a>

</body>
</html>