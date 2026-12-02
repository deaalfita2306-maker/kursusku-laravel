<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KurusKu')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50:'#fdf2f8',100:'#fce7f3',200:'#fbcfe8',300:'#f9a8d4',
                            400:'#f472b6',500:'#ec4899',600:'#db2777',700:'#be185d',
                            800:'#9d174d',900:'#831843',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-brand-50 min-h-screen font-sans">

    @include('layouts.navigation')

    <main class="max-w-7xl mx-auto px-6 py-10">
        @yield('content')
    </main>

</body>
</html>