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
<<<<<<< HEAD
    </script>
=======
        .text-purple { color: #6929c4 !important; }
        .bg-purple { background-color: #6929c4 !important; }
        .bg-purple-subtle { background-color: #ece4fd !important; }
        .btn-purple {
            background-color: #6929c4;
            border-color: #6929c4;
            color: #ffffff;
        }
        .btn-purple:hover, .btn-purple:focus {
            background-color: #551c96;
            border-color: #551c96;
            color: #ffffff;
        }
        .btn-outline-purple {
            color: #6929c4;
            border-color: #6929c4;
        }
        .btn-outline-purple:hover {
            background-color: #6929c4;
            color: #ffffff;
        }
        .pagination {
            margin-bottom: 0;
            gap: 0.25rem;
            flex-wrap: wrap;
        }
        .pagination .page-link {
            color: #6929c4;
            border-radius: 0.375rem;
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
            line-height: 1.5;
        }
        .pagination .page-item.active .page-link {
            background-color: #6929c4;
            border-color: #6929c4;
            color: #ffffff;
        }
        .pagination .page-link:focus {
            box-shadow: 0 0 0 0.2rem rgba(105, 41, 196, 0.2);
        }
    </style>
    @stack('styles')
>>>>>>> 2583089 (uas-pertemuan-15)
</head>
<body class="bg-brand-50 min-h-screen font-sans">

    @include('layouts.navigation')

    <main class="max-w-7xl mx-auto px-6 py-10">
        @yield('content')
    </main>

</body>
</html>