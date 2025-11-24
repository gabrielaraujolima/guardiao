<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        input:-webkit-autofill,
        textarea:-webkit-autofill,
        select:-webkit-autofill {
            -webkit-box-shadow: 0 0 0px 1000px white inset; /* Or your desired background color */
            -webkit-text-fill-color: black; /* Or your desired text color */
        }

       .layout-grid {
            display: grid;
            grid-template-areas:
                "header"
                "main"
                "footer";
            grid-template-rows: auto 1fr auto;
            min-height: 100vh;
       }

       .layout-grid header {
            grid-area: header;
       }

       .layout-grid main {
            grid-area: main;
       }

       .layout-grid footer {
            grid-area: footer;
       }
    </style>
</head>
<body class="bg-[#FFE6CB]">
    <div class="layout-grid">
        <header class="bg-[#F15A22] shadow-xl w-full sticky top-0 z-50">
            <div class="h-[60px] container mx-auto px-4 flex items-center gap-2">
                <img class="object-cover h-11" src="{{ Vite::asset('resources/images/brasao.png') }}" alt="Brasão Prefeitura">
                <p class="text-white">
                    <span class="text-3xl pr-2">SMS</span>
                    <span class="italic tracking-wide">Guardião</span>
                </p>
            </div>
        </header>
        <main class="container mx-auto px-4 py-4">
            {{ $slot }}
        </main>
        <footer class="text-white text-center bg-[#009889] w-full sticky bottom-0 p-1">
            <p>Copyright© 2025 | Prefeitura de Fortaleza - SEPOG - Suporte Técnico: suporte.guardiao@sepog.fortaleza.ce.gov.br</p>
        </footer>
    </div>
</body>
</html>