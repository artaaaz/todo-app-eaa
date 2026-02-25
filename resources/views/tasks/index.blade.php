<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Modern Todo List</title>
<script src="https://cdn.tailwindcss.com"></script>

<style>
body{
    background: linear-gradient(135deg,#667eea,#764ba2);
}
</style>
</head>

<body class="min-h-screen">

<!-- CONTAINER -->
<div class="max-w-4xl mx-auto pt-10 pb-20">

<!-- HEADER -->
<div class="bg-white/20 backdrop-blur-lg rounded-2xl shadow-xl p-6 text-center mb-6">
<h1 class="text-3xl font-bold text-white tracking-wide">✨ Modern Todo List</h1>
<p class="text-white/80 text-sm">Produktif setiap hari tanpa drama</p>
</div>

<!-- FORM TAMBAH -->
<div class="bg-white rounded-2xl shadow-lg p-6 mb-6">

<h2 class="text-xl font-semibold mb-4">Tambah Jadwal</h2>

<form action="/add" method="POST" class="grid md:grid-cols-3 gap-3">
@csrf

<input name="title" required
class="border p-3 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none"
placeholder="Apa yang harus dilakukan?">

<input type="date" name="deadline"
class="border p-3 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none">

<button class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-lg font-semibold hover:scale-105 transition">
Tambah
</button>

</form>

</div>

<!-- SEARCH -->
<div class="bg-white rounded-2xl shadow p-4 mb-6">
<form method="GET">
<input name="search"
class="w-full border p-3 rounded-lg outline-none focus:ring-2 focus:ring-purple-500"
placeholder="🔎 Cari kegiatan...">
</form>
</div>

<!-- TASK BELUM -->
<div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
<h2 class="text-lg font-bold mb-4 text-purple-700">📌 Belum Selesai</h2>

@foreach($tasks->where('is_done', false) as $task)
<div class="flex justify-between items-center bg-gray-50 p-4 rounded-lg mb-3 hover:shadow">

<div class="flex items-center gap-3">
<form action="/done/{{ $task->id }}" method="POST">
    @csrf
    <button class="bg-green-500 px-3 py-1 rounded text-white">
        Done
    </button>
</form>

<div>
<p class="font-semibold">{{ $task->title }}</p>
<small class="text-gray-500">Deadline: {{ $task->deadline ?? '-' }}</small>
</div>
</div>

<div class="flex gap-2">
<a href="/edit/{{ $task->id }}" class="bg-yellow-400 px-3 py-1 rounded text-white">Edit</a>
<a href="/delete/{{ $task->id }}" class="bg-red-500 px-3 py-1 rounded text-white">Hapus</a>
</div>

</div>
@endforeach

</div>

<!-- TASK SELESAI -->
<div class="bg-white rounded-2xl shadow-lg p-6">
<h2 class="text-lg font-bold mb-4 text-green-600">✅ Sudah Selesai</h2>

@foreach($tasks->where('is_done',true) as $task)
<div class="flex justify-between items-center bg-green-50 p-4 rounded-lg mb-3">

<div class="flex items-center gap-3">
<a href="/done/{{ $task->id }}">
<input type="checkbox" checked class="w-5 h-5">
</a>

<div>
<p class="line-through text-gray-500">{{ $task->title }}</p>
<small class="text-gray-400">Selesai</small>
</div>
</div>

<div class="flex gap-2">
<a href="/delete/{{ $task->id }}" class="bg-red-500 px-3 py-1 rounded text-white">Hapus</a>
</div>

</div>
@endforeach

</div>

<!-- FOOTER -->
<div class="text-center mt-10 text-white/80 text-sm">
Made with ea
</div>

</div>
</body>
</html>
