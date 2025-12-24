<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $courseMaterial->title }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="container mx-auto my-4">
        <h1 class="text-2xl font-bold">{{ $courseMaterial->title }}</h1>
        <p class="mt-2 text-gray-600">Uploaded by: {{ $courseMaterial->instructor->name }}</p>
        <p class="mt-2">Description: {{ $courseMaterial->description }}</p>

        <div class="mt-4">
            <h2 class="text-xl font-semibold">Download Material</h2>
            <a href="{{ route('materials.download', $courseMaterial->id) }}" class="text-blue-500 hover:underline">
                Download
            </a>
        </div>

        <div class="mt-4">
            <h2 class="text-xl font-semibold">Metadata</h2>
            <ul class="list-disc list-inside">
                <li>File Size: {{ $courseMaterial->file_size }} MB</li>
                <li>Uploaded At: {{ $courseMaterial->created_at->format('Y-m-d H:i:s') }}</li>
                <li>Type: {{ $courseMaterial->type }}</li>
            </ul>
        </div>

        <div class="mt-4">
            <h2 class="text-xl font-semibold">Comments</h2>
            <form action="{{ route('materials.comment', $courseMaterial->id) }}" method="POST">
                @csrf
                <textarea name="comment" rows="3" class="w-full border rounded p-2" placeholder="Leave a comment..."></textarea>
                <button type="submit" class="mt-2 bg-blue-500 text-white py-2 px-4 rounded">Submit</button>
            </form>
            <ul class="mt-2">
                @foreach($courseMaterial->comments as $comment)
                    <li class="border-b py-2">{{ $comment->content }} - <em>{{ $comment->user->name }}</em></li>
                @endforeach
            </ul>
        </div>
    </div>
</body>
</html>