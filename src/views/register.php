<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-900 text-white">

<div class="max-w-md mx-auto mt-20 bg-gray-800 p-6 rounded">

<h1 class="text-2xl mb-4">
Criar conta
</h1>

<form
    method="POST"
    action="index.php?c=auth&a=doRegister"
>

<input
    type="text"
    name="name"
    placeholder="Nome"
    class="w-full p-2 text-black mb-2"
>

<input
    type="email"
    name="email"
    placeholder="Email"
    class="w-full p-2 text-black mb-2"
>

<input
    type="number"
    name="age"
    placeholder="Idade"
    class="w-full p-2 text-black mb-2"
>

<input
    type="text"
    name="photo"
    placeholder="URL da foto"
    class="w-full p-2 text-black mb-2"
>

<input
    type="password"
    name="password"
    placeholder="Senha"
    class="w-full p-2 text-black mb-2"
>

<button
    class="bg-green-600 px-4 py-2 rounded"
>
Criar conta
</button>

</form>

<a
    href="index.php?c=auth&a=login"
    class="block mt-4 text-blue-400"
>
Voltar ao login
</a>

</div>

</body>
</html>