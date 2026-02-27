<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MyBlog | Latest Insights</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { colors: { dark: '#0f172a', primary: '#6366f1', secondary: '#8b5cf6' } } }
        }
    </script>
</head>
<body class="bg-dark text-slate-300 min-h-screen selection:bg-primary/30">

    <section class="border-b border-indigo-900/50 bg-indigo-950/10">
        <div class="max-w-6xl mx-auto px-6 py-20 text-center">
            <h1 class="text-5xl md:text-6xl font-black text-white mb-6">Thoughts on <span class="bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">Code & Design</span></h1>
            <p class="text-xl text-slate-400 max-w-2xl mx-auto">A collection of tutorials, musings, and experiments in modern web development.</p>
        </div>
    </section>

    <main class="max-w-6xl mx-auto px-6 py-12 grid grid-cols-1 md:grid-cols-4 gap-12">
        
        <div class="md:col-span-3 space-y-8">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-2xl font-bold text-white">Latest Posts</h2>
            </div>
            
            @forelse($posts as $post)
                <article class="group relative bg-indigo-950/20 p-8 rounded-2xl border border-indigo-900/50 backdrop-blur-sm transition-all hover:border-secondary/50">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="text-secondary text-xs font-bold uppercase tracking-widest px-3 py-1 rounded-full border border-secondary/20">Category</span>
                        <time class="text-slate-500 text-xs font-mono">{{ $post->created_at->format('M d, Y') }}</time>
                    </div>
                    <h3 class="text-2xl font-bold mb-3 text-white group-hover:text-primary transition-colors">{{ $post->title }}</h3>
                    <p class="text-slate-400 leading-relaxed mb-6">{{ Str::limit($post->text, 150) }}</p>
                    <a href="#" class="inline-flex items-center gap-2 text-primary font-semibold text-sm hover:gap-3 transition-all">Read more &rarr;</a>
                </article>
            @empty
                <p class="text-slate-500 italic">No posts found.</p>
            @endforelse
        </div>

        <aside class="space-y-8">
            <div class="bg-indigo-950/20 p-6 rounded-xl border border-indigo-900/50">
                <h4 class="text-white font-bold mb-4">Search</h4>
                <input type="text" placeholder="Search posts..." class="w-full bg-dark border border-indigo-900/50 rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-primary">
            </div>

            <div class="bg-indigo-950/20 p-6 rounded-xl border border-indigo-900/50">
                <h4 class="text-white font-bold mb-4">Categories</h4>
                <ul class="space-y-2 text-sm text-slate-400">
                    <li><a href="#" class="hover:text-primary transition">Development</a></li>
                    <li><a href="#" class="hover:text-primary transition">Design Systems</a></li>
                    <li><a href="#" class="hover:text-primary transition">Productivity</a></li>
                </ul>
            </div>
        </aside>
    </main>

    <footer class="border-t border-indigo-900/50 py-10 mt-10 text-center">
        <p class="text-slate-500 text-sm">&copy; 2026 MyBlog. Built with Laravel & Tailwind.</p>
    </footer>

</body>
</html>