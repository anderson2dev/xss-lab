<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title><?php echo $thread['title']; ?></title>
</head>

<body class="bg-[#eef1f5] text-slate-800 text-sm overflow-x-hidden">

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

                    <a href="index.php?c=thread&a=createForm" class="mr-4 font-bold">
                        + Postar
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





    <div class="px-8 flex gap-4">

        <main class="flex-1">

            <!-- HEADER DO TÓPICO -->
            <section class="bg-white border border-slate-200 mb-4 p-5">
                <h1 class="text-2xl font-bold mb-4">
                    <?php echo $thread['title']; ?>
                </h1>

                <div class="flex items-center gap-3">
                    <img src="<?php echo isset($thread['photo']) && $thread['photo'] ? $thread['photo'] : 'https://i.pravatar.cc/80'; ?>"
                        class="w-10 h-10 rounded-full object-cover">

                    <div>
                        <div class="font-bold">
                            Por <?php echo isset($thread['author']) ? $thread['author'] : 'Usuário'; ?>
                        </div>

                        <div class="text-xs text-slate-500">
                            <?php echo isset($thread['created_at']) ? $thread['created_at'] : 'agora'; ?>
                        </div>
                    </div>
                </div>
            </section>

            <!-- POST PRINCIPAL -->
            <article class="bg-white border border-slate-200 mb-5 flex">

                <aside class="w-[210px] shrink-0 border-r bg-white p-5 text-center">
                    <div class="font-bold text-lg mb-4">
                        <?php echo isset($thread['author']) ? $thread['author'] : 'Usuário'; ?>
                    </div>

                    <img src="<?php echo isset($thread['photo']) && $thread['photo'] ? $thread['photo'] : 'https://i.pravatar.cc/80'; ?>"
                        class="w-24 h-24 rounded-full object-cover mx-auto mb-4">

                    <div class="text-sm text-slate-600 mb-6">
                        Membro Júnior
                    </div>

                    <div class="text-xs text-slate-500 leading-6">
                        💬 3<br>
                        ⚪ 0<br>
                        📅 <?php echo isset($thread['created_at']) ? $thread['created_at'] : 'hoje'; ?><br>
                        ⚫ Offline
                    </div>
                </aside>

                <section class="flex-1 p-6">
                    <div class="text-xs text-slate-500 mb-5">
                        Postado <?php echo isset($thread['created_at']) ? $thread['created_at'] : 'agora'; ?>
                        <span class="float-right text-slate-400">#1</span>
                    </div>

                    <div class="leading-7 text-[15px] min-h-[180px]">
                        <?php echo $thread['content']; ?>
                    </div>

                    <div class="border-t mt-8 pt-3 text-xs text-slate-500 flex gap-4">
                        <span>+ mencionar</span>
                        <span>Citar</span>
                    </div>
                </section>

            </article>

            <!-- COMENTÁRIOS -->
            <?php
            $comments = isset($thread['comments']) ? $thread['comments'] : array();
            $postNumber = 2;
            ?>

            <?php foreach ($comments as $c): ?>

                <?php
                $commentAuthor = isset($c['author']) ? $c['author'] : 'Usuário';
                $commentPhoto = isset($c['photo']) && $c['photo'] ? $c['photo'] : 'https://i.pravatar.cc/80';
                $commentDate = isset($c['created_at']) ? $c['created_at'] : 'agora';
                ?>

                <article class="bg-white border border-slate-200 mb-5 flex">

                    <aside class="w-[210px] shrink-0 border-r bg-white p-5 text-center">
                        <div class="font-bold text-lg mb-4">
                            <?php echo $commentAuthor; ?>
                        </div>

                        <img src="<?php echo $commentPhoto; ?>" class="w-24 h-24 rounded-full object-cover mx-auto mb-4">

                        <div class="text-sm text-slate-600 mb-6">
                            Membro Pleno
                        </div>

                        <div class="text-xs text-slate-500 leading-6">
                            💬 3,7k<br>
                            🟢 1.633<br>
                            ⚫ Offline
                        </div>
                    </aside>

                    <section class="flex-1 p-6">
                        <div class="text-xs text-slate-500 mb-5">
                            Postado <?php echo $commentDate; ?>
                            <span class="float-right text-slate-400">#<?php echo $postNumber; ?></span>
                        </div>

                        <div class="leading-7 text-[15px] min-h-[120px]">
                            <?php echo $c['text']; ?>
                        </div>

                        <div class="border-t mt-8 pt-3 text-xs text-slate-500 flex gap-4">
                            <span>+ mencionar</span>
                            <span>Citar</span>
                        </div>
                    </section>

                </article>

                <?php $postNumber++; ?>

            <?php endforeach; ?>

            <!-- ÁREA DE RESPOSTA -->
            <?php if (isAuthenticated()): ?>

                <section class="bg-white border border-slate-200 mb-5 p-5 flex gap-4">
                    <img src="<?php echo currentUser()['photo']; ?>" class="w-10 h-10 rounded-full object-cover">

                    <form method="POST" action="index.php?c=thread&a=comment" class="flex-1">
                        <input type="hidden" name="id" value="<?php echo $thread['id']; ?>">

                        <textarea name="text" required placeholder="Responder"
                            class="w-full border border-slate-300 p-3 h-20 resize-none"></textarea>

                        <button class="mt-3 bg-blue-600 text-white px-5 py-2 rounded font-bold">
                            Responder
                        </button>
                    </form>
                </section>

            <?php else: ?>

                <section class="bg-white border border-slate-200 mb-5 p-8 text-center">
                    <h2 class="text-2xl font-bold">
                        Crie uma conta ou entre para comentar
                    </h2>

                    <p class="text-slate-500 mt-2">
                        Você precisa ser um usuário para fazer um comentário.
                    </p>

                    <div class="grid grid-cols-2 gap-6 mt-8">
                        <button onclick="openRegisterModal()" class="bg-blue-600 text-white py-3 rounded">
                            Criar uma nova conta
                        </button>

                        <button onclick="openLoginModal()" class="bg-blue-600 text-white py-3 rounded">
                            Entrar agora
                        </button>
                    </div>
                </section>

            <?php endif; ?>
            <div>
                <a href="index.php?c=thread&a=index" class="text-xs text-slate-600 mb-4 hover:opacity-80 transition">
                    ‹ Ir à lista de tópicos
                </a>
            </div>




        </main>

        <!-- SIDEBAR -->
        <aside class="w-[320px] shrink-0">


            <div class="bg-white border border-slate-200">

                <div class="px-4 py-3 font-bold border-b">
                    Últimos tópicos
                </div>


                <?php if (isset($recentThreads) && is_array($recentThreads)): ?>
                    <?php foreach ($recentThreads as $t): ?>

                        <?php
                        $author = isset($t['author']) ? $t['author'] : 'Usuário';
                        $photo = isset($t['photo']) && $t['photo'] ? $t['photo'] : 'https://i.pravatar.cc/80';
                        $commentsSide = isset($t['comments']) ? $t['comments'] : array();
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
                                <?php echo count($commentsSide); ?>
                            </div>
                        </a>

                    <?php endforeach; ?>
                <?php endif; ?>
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

                    <!-- TERMS -->
                    <div class="mb-6 flex items-start gap-3">

                        <input type="checkbox" required class="mt-1">

                        <div class="text-sm text-gray-600">
                            Eu concordo com os Termos de Uso
                        </div>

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
                    " class="text-blue-600 font-semibold">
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