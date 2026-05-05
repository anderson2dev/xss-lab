<?php require_once "lib/auth.php"; ?>

<div class="mb-4">
<?php if (isAuthenticated()): ?>
  Logado como: <?php echo currentUser()['name']; ?>
  <a href="index.php?c=auth&a=logout" class="ml-2 text-red-400">Logout</a>
<?php else: ?>
  <a href="index.php?c=auth&a=login">Login</a>
<?php endif; ?>
</div>

<!DOCTYPE html>
<html>
<head>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white">

<div class="max-w-md mx-auto p-4">

<form method="POST" action="index.php?c=user&a=create">
  <input name="name" placeholder="Nome" class="w-full p-2 text-black mb-2">
  <input name="email" placeholder="Email" class="w-full p-2 text-black mb-2">
  <input name="age" placeholder="Idade" class="w-full p-2 text-black mb-2">
  <input name="photo" placeholder="Foto URL" class="w-full p-2 text-black mb-2">
  <input name="password" type="password" placeholder="Senha" class="w-full p-2 text-black mb-2">
  <button class="bg-green-500 px-4 py-2">Criar</button>
</form>

</div>
</body>
</html>