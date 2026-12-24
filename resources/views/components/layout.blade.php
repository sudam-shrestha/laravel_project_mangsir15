<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sunrise Secondary School</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css"
        integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg=="
        crossorigin="anonymous" referrerpolicy="no-referrer">
    {{-- <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script> --}}
    
    <script src="https://code.jquery.com/jquery-4.1.0.min.js"></script>


    {{-- Select 2 --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.2.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.2.0/dist/js/select2.min.js"></script>
    {{-- Select 2 --}}

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .container {
            width: 90%;
            margin: auto;
        }

        button {
            cursor: pointer;
        }
    </style>
</head>

<body class="bg-stone-50 text-slate-800 antialiased">

    {{-- Header / Navigation --}}
    <x-header />

    <main class="min-h-screen">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <x-footer />

    <script>
        const btn = document.getElementById('menu-btn');
        const menu = document.getElementById('menu');
        btn.addEventListener('click', () => {
            const open = menu.classList.toggle('hidden') === false;
            btn.setAttribute('aria-expanded', open);
        });
    </script>

    {{-- Select 2 --}}
    <script>
        $(document).ready(function() {
            $('.searchable').select2();
        });
    </script>
</body>

</html>
