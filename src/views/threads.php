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

<h1><?php echo $thread['title']; ?></h1>
<p><?php echo $thread['content']; ?></p>

<form method="POST" action="index.php?c=thread&a=comment">
  <input type="hidden" name="id" value="<?php echo $thread['id']; ?>">
  <textarea name="text" class="w-full p-2 text-black"></textarea>
  <button class="bg-purple-500 px-4 py-2 mt-2">Comentar</button>
</form>

<?php foreach ($thread['comments'] as $c): ?>
  <div class="bg-gray-700 p-2 mt-2">
    <p><?php echo $c['text']; ?></p>
  </div>
<?php endforeach; ?>

</div>
</body>
</html>