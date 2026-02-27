<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>All Posts</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900 min-h-screen py-10 px-6">

    <main class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold mb-8">All Posts</h1>

        <div class="space-y-6">
            @forelse($posts as $post)
                <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
                    <h2 class="text-xl font-semibold mb-2">{{ $post->title }}</h2>
                    <p class="text-gray-600 leading-relaxed">{{ $post->text }}</p>
                </div>
            @empty
                <div class="text-center p-10 border-2 border-dashed border-gray-300 rounded-xl">
                    <p class="text-gray-500">No posts found.</p>
                </div>
            @endforelse
        </div>
    </main>

</body>
</html>