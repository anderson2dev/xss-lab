<?php if (isAuthenticated()): ?>

<form method="POST" action="index.php?c=thread&a=comment">
    <input type="hidden" name="id" value="<?php echo $thread['id']; ?>">

    <textarea
        name="text"
        class="w-full p-3 border text-black mt-4"
        placeholder="Escreva um comentário..."
    ></textarea>

    <button class="bg-blue-600 text-white px-5 py-3 mt-3 rounded">
        Comentar
    </button>
</form>

<?php else: ?>

<div class="bg-white border mt-6 p-10 text-center">
    <h2 class="text-2xl font-bold">
        Crie uma conta ou entre para comentar
    </h2>

    <p class="text-slate-500 mt-2">
        Você precisa estar logado para interagir com este tópico.
    </p>

    <div class="flex gap-6 mt-8">
        <a
            href="index.php?c=auth&a=register"
            class="flex-1 bg-blue-600 text-white py-3 rounded"
        >
            Criar conta
        </a>

        <a
            href="index.php?c=auth&a=login"
            class="flex-1 bg-blue-600 text-white py-3 rounded"
        >
            Entrar
        </a>
    </div>
</div>

<?php endif; ?>