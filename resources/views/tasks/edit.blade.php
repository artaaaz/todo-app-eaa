<!DOCTYPE html>
<html>
<head>
<title>Edit</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-900 flex justify-center items-center h-screen">

<form action="/update/{{ $task->id }}" method="POST">
@csrf

<input type="text" name="title" value="{{ $task->title }}" 
class="w-full px-4 py-2 rounded text-black">

<button class="bg-green-500 px-4 py-2 rounded text-white mt-3">
Update
</button>

</form>

</body>
</html>
