<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Meu Site')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Zen+Kaku+Gothic+New:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Tailwind -->
    @vite('resources/css/app.css')

</head>

<body class="font-mono">

    <script> //script navbar
        const openMenu = document.getElementById('openMenu');
        const closeMenu = document.getElementById('closeMenu');
        const menu = document.getElementById('menu');

        openMenu.addEventListener('click', () => {
            menu.classList.remove('max-md:w-0');
            menu.classList.add('max-md:w-full');
        });

        closeMenu.addEventListener('click', () => {
            menu.classList.remove('max-md:w-full');
            menu.classList.add('max-md:w-0');
        });
    </script>

    <!-- Conteúdo das páginas -->
    @yield('content')

</body>

</html>
