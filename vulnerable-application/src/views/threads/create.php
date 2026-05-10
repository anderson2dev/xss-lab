<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Criar novo tópico</title>
</head>

<body class="bg-[#eef1f5] text-slate-800 text-sm">

    <header class="bg-white border-b sticky top-0 z-50">
        <div class="px-8 py-3 flex justify-between items-center">
            <a href="index.php?c=thread&a=index" class="text-3xl font-bold italic hover:opacity-80 transition">
                Clube do Hardware
            </a>
            <div class="flex items-center gap-4">
                <a href="index.php?c=thread&a=createForm" class="font-bold">
                    + Postar
                </a>

                <span>
                    <?php echo currentUser()['name']; ?>
                </span>

                <a href="index.php?c=auth&a=logout" class="text-blue-600">
                    Sair
                </a>
            </div>
        </div>
        <div class="bg-blue-700 text-white px-8 py-3 text-xs">

        </div>

    </header>



    <div class="px-8">

        <h1 class="text-2xl font-bold mb-4">
            Criar novo tópico
        </h1>

        <form method="POST" action="index.php?c=thread&a=create" class="bg-white border border-slate-200">

            <div class="p-6">

                <label class="block text-sm font-bold mb-2">
                    Título
                    <span class="text-red-500 text-xs ml-2">
                        OBRIGATÓRIO
                    </span>
                </label>

                <input type="text" name="title" required class="w-full border border-slate-300 px-3 py-3 mb-6">

                <label class="block text-sm font-bold mb-2">
                    Conteúdo
                    <span class="text-red-500 text-xs ml-2">
                        OBRIGATÓRIO
                    </span>
                </label>

                <!-- TOOLBAR FAKE -->
                <div class="border border-slate-300 border-b-0 bg-white px-3 py-2 flex gap-4 text-slate-600">
                    <button type="button" class="font-bold">B</button>
                    <button type="button" class="italic">I</button>
                    <button type="button" class="underline">U</button>
                    <button type="button">S</button>
                    <button type="button">•</button>
                    <button type="button">“”</button>
                    <button type="button">&lt;&gt;</button>
                    <button type="button">@</button>
                    <button type="button">☷</button>
                    <button type="button">☰</button>
                    <button type="button">▦</button>
                </div>

                <textarea name="content" required
                    class="w-full h-[280px] border border-slate-300 p-4 resize-none"></textarea>

                <!-- ATTACH AREA FAKE -->
                <div class="border border-slate-300 border-t-0 bg-slate-50 px-4 py-5 flex justify-between items-center">

                    <div class="text-xs text-slate-600">
                        📎
                        <strong>
                            Arraste arquivos aqui para anexar ou escolha os arquivos...
                        </strong>

                        <div class="mt-2 text-slate-500">
                            Tipo de arquivos permitidos: jpg, txt, zip, png, gif, doc, pdf.
                            Tamanho total do arquivo: 2 MB
                        </div>
                    </div>

                    <button type="button" class="border bg-white px-3 py-2 rounded text-xs">
                        Inserir outra mídia ▾
                    </button>

                </div>

                <label class="flex items-center gap-3 mt-8 text-sm">
                    <input type="checkbox" checked>
                    Envie notificações quando outros responderem
                </label>

            </div>

            <div class="border-t bg-white py-5 text-center">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-8 py-3 rounded font-bold">
                    Publicar
                </button>
            </div>

        </form>



    </div>

</body>

</html>