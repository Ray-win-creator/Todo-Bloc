<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Todo App - Pemandangan Alam</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: linear-gradient(to bottom, #a7f3d0, #d1fae5, #fef3c7);
            background-attachment: fixed;
            font-family: 'Poppins', sans-serif;
            color: #064e3b;
        }
        .nature-card {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid #bbf7d0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .btn-green {
            background: #34d399;
            color: white;
            transition: 0.2s;
        }
        .btn-green:hover {
            background: #059669;
        }
        .btn-blue {
            background: #38bdf8;
            color: white;
        }
        .btn-blue:hover {
            background: #0ea5e9;
        }
        .btn-red {
            background: #ef4444;
            color: white;
        }
        .btn-red:hover {
            background: #dc2626;
        }
        .btn-yellow {
    background: #facc15;
    color: white;
}
.btn-yellow:hover {
    background: #eab308;
}
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <!-- Header -->
    <header class="p-4 bg-gradient-to-r from-green-300 to-blue-300 flex justify-between items-center shadow nature-card">
        <h1 class="text-3xl font-bold flex items-center gap-2">
            🌄 Todo Alam
        </h1>
        <nav class="space-x-3">
            <a href="{{ route('todo.index') }}" class="btn-blue px-3 py-2 rounded">Todos</a>
            <a href="{{ route('category.index') }}" class="btn-blue px-3 py-2 rounded">Categories</a>
            <a href="{{ route('todo.create') }}" class="btn-green px-3 py-2 rounded">Tambah Todo</a>
            <a href="{{ route('category.create') }}" class="btn-green px-3 py-2 rounded">Tambah Kategori</a>
        </nav>
    </header>

    <!-- Main -->
    <main class="flex-grow p-6">
        <div class="nature-card p-6 rounded-lg">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="p-4 text-center text-sm bg-gradient-to-r from-blue-300 to-green-300 shadow nature-card">
        <p>© 2025 Todo Alam 🌿 Hidup selaras dengan alam</p>
    </footer>

</body>
</html>
