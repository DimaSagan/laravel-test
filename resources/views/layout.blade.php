<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite(['resources/css/app.scss', 'resources/js/app.js'])

</head>
<body>
    <div class="wrapper">
        <header class="header">
            @include('components.headerComponent')
        </header>
        <main class="page">
            @yield('content')
        </main>
        <footer class="footer">
            @include('components.footerComponent')
        </footer>
    </div>
</body>
</html>