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

<div class="max-w-3xl mx-auto p-4">

<h1 class="text-3xl mb-4">Legacy Reddit 😈</h1>

<form method="POST" action="index.php?c=thread&a=create">
  <input name="title" class="w-full p-2 text-black mb-2" placeholder="Título">
  <textarea name="content" class="w-full p-2 text-black"></textarea>
  <button class="bg-blue-500 px-4 py-2 mt-2">Postar</button>
</form>

<?php foreach ($threads as $t): ?>
  <div class="bg-gray-800 p-4 mt-2">
    <a href="index.php?c=thread&a=view&id=<?php echo $t['id']; ?>">
      <h2><?php echo $t['title']; ?></h2>
      <p><?php echo $t['content']; ?></p>
    </a>
  </div>
<?php endforeach; ?>

</div>
</body>
</html>