<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Fórum</title>
</head>

<body class="bg-[#eef1f5] text-slate-800 text-sm">

    <header class="bg-white border-b sticky top-0 z-50">
        <div class="px-8 py-3 flex justify-between items-center">
            <a href="index.php?c=thread&a=index" class="text-3xl font-bold italic hover:opacity-80 transition">
                Clube do Hardware
            </a>

            <div class="flex items-center gap-3">
                <?php if (isAuthenticated()): ?>
                    <a href="index.php?c=user&a=profile" class="inline-flex items-center gap-2 text-slate-800 hover:opacity-80">
                        <img src="<?php echo currentUser()['photo'] ?: 'https://i.pravatar.cc/40'; ?>"
                            class="w-8 h-8 rounded-full object-cover border border-slate-200" alt="Avatar" />
                        <span class="text-sm leading-none">Olá, <?php echo currentUser()['name']; ?></span>
                    </a>

                    <a href="index.php?c=auth&a=logout" class="text-blue-600">
                        Sair
                    </a>
                <?php else: ?>

                    <button onclick="openLoginModal()" class="mr-4 text-sm">
                        Entrar
                    </button>

                    <button onclick="openRegisterModal()" class="bg-blue-600 text-white px-4 py-2 rounded text-sm">
                        Cadastre-se
                    </button>
                <?php endif; ?>
            </div>
        </div>

        <div class="bg-blue-700 text-white px-8 py-3 text-xs">

        </div>
    </header>

    </div>

    <div class="px-8 flex gap-4">

        <main class="flex-1">

            <section class="bg-white border border-slate-200 mb-4">
                <div class="px-4 py-3 font-bold border-b">
                    Hardware
                </div>

                <?php foreach ($pagedThreads as $t): ?>

                    <?php
                    $comments = isset($t['comments']) ? $t['comments'] : array();
                    $author = isset($t['author']) ? $t['author'] : 'Usuário';
                    $photo = isset($t['photo']) && $t['photo'] ? $t['photo'] : 'https://i.pravatar.cc/80';
                    $created = isset($t['created_at']) ? $t['created_at'] : 'agora';
                    ?>

                    <a href="index.php?c=thread&a=view&id=<?php echo $t['id']; ?>"
                        class="flex items-center px-4 py-6 border-b hover:bg-slate-50">
                        <div class="w-9 h-9 rounded-full bg-blue-100 mr-4 flex items-center justify-center">
                            💬
                        </div>

                        <div class="flex-1">
                            <div class="font-semibold">
                                <?php echo $t['title']; ?>
                            </div>

                            <div class="text-xs text-slate-500 mt-1">
                                Por <?php echo $author; ?>, <?php echo $created; ?>
                            </div>
                        </div>

                        <div class="text-right text-xs text-slate-500 mr-10 w-20">
                            <strong class="block text-slate-700">
                                <?php echo count($comments) + 1; ?>
                            </strong>
                            posts
                        </div>

                        <div class="w-[360px] flex items-center gap-3">
                            <img src="<?php echo $photo; ?>" class="w-9 h-9 rounded-full object-cover">

                            <div class="truncate">
                                <div class="font-semibold truncate">
                                    <?php echo $t['title']; ?>
                                </div>

                                <div class="text-xs text-slate-500">
                                    Por <?php echo $author; ?>
                                </div>
                            </div>
                        </div>
                    </a>

                <?php endforeach; ?>

            </section>

            <div class="flex justify-between items-center mt-4">

                <?php if (isAuthenticated()): ?>
                    <a href="index.php?c=thread&a=createForm"
                        class="bg-blue-600 text-white px-5 py-3 rounded font-semibold">
                        Criar novo tópico
                    </a>
                <?php else: ?>
                    <a href="index.php?c=auth&a=login" class="bg-blue-600 text-white px-5 py-3 rounded font-semibold">
                        Entre para criar tópico
                    </a>
                <?php endif; ?>

                <div class="flex gap-2">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a href="index.php?c=thread&a=index&page=<?php echo $i; ?>"
                            class="px-3 py-2 border bg-white <?php echo $i == $page ? 'font-bold text-blue-600' : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>
                </div>

            </div>

        </main>

        <aside class="w-[320px] shrink-0">

            <div class="bg-white border border-slate-200">
                <div class="px-4 py-3 font-bold border-b">
                    Últimos tópicos
                </div>

                <?php foreach ($recentThreads as $t): ?>

                    <?php
                    $author = isset($t['author']) ? $t['author'] : 'Usuário';
                    $photo = isset($t['photo']) && $t['photo'] ? $t['photo'] : 'https://i.pravatar.cc/80';
                    $comments = isset($t['comments']) ? $t['comments'] : array();
                    ?>

                    <a href="index.php?c=thread&a=view&id=<?php echo $t['id']; ?>"
                        class="flex gap-3 px-4 py-4 border-b hover:bg-slate-50">
                        <img src="<?php echo $photo; ?>" class="w-9 h-9 rounded-full object-cover">

                        <div class="flex-1 min-w-0">
                            <div class="font-semibold text-xs leading-4 truncate">
                                <?php echo $t['title']; ?>
                            </div>

                            <div class="text-xs text-slate-500 mt-1">
                                Por <?php echo $author; ?>
                            </div>
                        </div>

                        <div
                            class="w-6 h-6 rounded-full bg-slate-100 text-slate-500 text-xs flex items-center justify-center">
                            <?php echo count($comments); ?>
                        </div>
                    </a>

                <?php endforeach; ?>

            </div>

        </aside>

    </div>

    <!-- REGISTER MODAL -->
    <div id="registerModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50">

        <div class="bg-white w-[520px] rounded shadow-2xl overflow-hidden">

            <!-- HEADER -->
            <div class="flex justify-between items-center px-6 py-4 border-b">

                <h2 class="text-2xl font-bold">
                    Cadastre-se
                </h2>

                <button onclick="closeRegisterModal()" class="text-2xl text-gray-500 hover:text-black">
                    ×
                </button>

            </div>

            <!-- CONTENT -->
            <div class="p-6">

                <div class="my-6 border-t"></div>

                <!-- FORM -->
                <form method="POST" action="index.php?c=auth&a=doRegister" enctype="multipart/form-data">

                    <!-- NAME -->
                    <div class="mb-4">

                        <label class="block text-sm font-bold mb-2">
                            Nome
                        </label>

                        <input type="text" name="name" required class="w-full border rounded px-4 py-3">

                    </div>

                    <!-- EMAIL -->
                    <div class="mb-4">

                        <label class="block text-sm font-bold mb-2">
                            Email
                        </label>

                        <input type="email" name="email" required class="w-full border rounded px-4 py-3">

                    </div>

                    <!-- AGE -->
                    <div class="mb-4">

                        <label class="block text-sm font-bold mb-2">
                            Idade
                        </label>

                        <input type="number" name="age" required class="w-full border rounded px-4 py-3">

                    </div>

                    <!-- PHOTO -->
                    <div class="mb-4">

                        <label class="block text-sm font-bold mb-2">
                            Upload da Foto
                        </label>

                        <div class="flex flex-col gap-3 md:flex-row md:items-center">
                            <div class="flex-1">
                                <input id="registerPhotoInput" type="file" name="photo" accept="image/*"
                                    class="w-full border rounded px-4 py-3" onchange="previewRegisterPhoto(event)" />
                                <p class="text-xs text-slate-500 mt-2">
                                    Escolha uma imagem para seu perfil.
                                </p>
                            </div>

                            <img id="registerPhotoPreview" src="" alt="Pré-visualização"
                                class="hidden w-24 h-24 rounded-full object-cover border border-slate-200" />
                        </div>

                    </div>

                    <!-- PASSWORD -->
                    <div class="mb-4">

                        <label class="block text-sm font-bold mb-2">
                            Senha
                        </label>

                        <input type="password" name="password" required class="w-full border rounded px-4 py-3">

                    </div>



                    <!-- SUBMIT -->
                    <button class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded font-semibold">
                        Criar Conta
                    </button>

                </form>

            </div>

        </div>

    </div>

    <!-- LOGIN MODAL -->
    <div id="loginModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50">

        <div class="bg-white w-[520px] rounded shadow-2xl overflow-hidden">

            <!-- HEADER -->
            <div class="flex justify-between items-center px-6 py-4 border-b">

                <h2 class="text-2xl font-bold">
                    Entrar
                </h2>

                <button onclick="closeLoginModal()" class="text-2xl text-gray-500 hover:text-black">
                    ×
                </button>

            </div>

            <!-- CONTENT -->
            <div class="p-6">

               
                <div class="my-6 border-t"></div>

                <!-- FORM -->
                <form method="POST" action="index.php?c=auth&a=doLogin">

                    <!-- EMAIL -->
                    <div class="mb-4">

                        <label class="block text-sm font-bold mb-2">
                            Email
                        </label>

                        <input type="email" name="email" required class="w-full border rounded px-4 py-3">

                    </div>

                    <!-- PASSWORD -->
                    <div class="mb-4">

                        <label class="block text-sm font-bold mb-2">
                            Senha
                        </label>

                        <input type="password" name="password" required class="w-full border rounded px-4 py-3">

                    </div>

                    <!-- REMEMBER -->
                    <div class="mb-6 flex items-start gap-3">

                        <input type="checkbox" class="mt-1">

                        <div class="text-sm text-gray-600">
                            Lembrar dados
                        </div>

                    </div>

                    <!-- SUBMIT -->
                    <button class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded font-semibold">
                        Entrar
                    </button>

                </form>

                <!-- REGISTER -->
                <div class="mt-8 text-center">

                    <div class="text-gray-500 mb-3">
                        Ainda não possui conta?
                    </div>

                    <button onclick="
                        closeLoginModal();
                        openRegisterModal();
                    "class="text-blue-600 font-semibold">
                        Criar conta
                    </button>

                </div>

            </div>

        </div>

    </div>
</body>

<script>

    /*
    |--------------------------------------------------------------------------
    | REGISTER
    |--------------------------------------------------------------------------
    */

    function openRegisterModal() {

        const modal =
            document.getElementById(
                'registerModal'
            );

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeRegisterModal() {

        const modal =
            document.getElementById(
                'registerModal'
            );

        modal.classList.remove('flex');
        modal.classList.add('hidden');
    }

    /*
    |--------------------------------------------------------------------------
    | PHOTO PREVIEW
    |--------------------------------------------------------------------------
    */

    function previewRegisterPhoto(event) {
        const preview = document.getElementById('registerPhotoPreview');
        const file = event.target.files[0];

        if (!file) {
            preview.src = '';
            preview.classList.add('hidden');
            return;
        }

        const reader = new FileReader();
        reader.onload = function (e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }

    /*
    |--------------------------------------------------------------------------
    | LOGIN
    |--------------------------------------------------------------------------
    */

    function openLoginModal() {

        const modal =
            document.getElementById(
                'loginModal'
            );

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeLoginModal() {

        const modal =
            document.getElementById(
                'loginModal'
            );

        modal.classList.remove('flex');
        modal.classList.add('hidden');
    }

    /*
    |--------------------------------------------------------------------------
    | BACKDROP CLOSE
    |--------------------------------------------------------------------------
    */

    document
        .getElementById('registerModal')
        .addEventListener(
            'click',
            function (e) {

                if (e.target === this) {

                    closeRegisterModal();
                }
            }
        );

    document
        .getElementById('loginModal')
        .addEventListener(
            'click',
            function (e) {

                if (e.target === this) {

                    closeLoginModal();
                }
            }
        );

</script>

</html>