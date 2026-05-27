<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Perfil de <?php echo currentUser()['name']; ?></title>
</head>

<body class="bg-[#eef1f5] text-slate-800 text-sm">

    <header class="bg-white border-b sticky top-0 z-50">
        <div class="px-8 py-3 flex justify-between items-center">
            <a href="index.php?c=thread&a=index" class="text-3xl font-bold italic hover:opacity-80 transition">
                Clube do Hardware
            </a>

            <div class="flex items-center gap-4">
                <a href="index.php?c=thread&a=index" class="text-sm text-slate-500 hover:text-slate-700">
                    Voltar ao fórum
                </a>
                <a href="index.php?c=auth&a=logout" class="text-blue-600">
                    Sair
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-3xl mx-auto px-8 py-10">
        <div class="bg-white border border-slate-200 rounded-xl p-8 shadow-sm">
            <div class="flex flex-col items-center gap-4 text-center">
                <img src="<?php echo currentUser()['photo'] ?: 'https://i.pravatar.cc/150'; ?>"
                    class="w-32 h-32 rounded-full object-cover border border-slate-200" alt="Avatar" />
                <h1 class="text-3xl font-bold">
                    <?php echo currentUser()['name']; ?>
                </h1>
                <p class="text-slate-500">Perfil do usuário</p>
            </div>

            <div class="mt-10 grid gap-4 md:grid-cols-2">
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                    <div class="text-xs uppercase tracking-wide text-slate-500 mb-2">Email</div>
                    <div class="text-base font-semibold text-slate-800"><?php echo currentUser()['email']; ?></div>
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                    <div class="text-xs uppercase tracking-wide text-slate-500 mb-2">Idade</div>
                    <div class="text-base font-semibold text-slate-800"><?php echo currentUser()['age']; ?></div>
                </div>
            </div>
        </div>
    </main>

</body>

</html>
