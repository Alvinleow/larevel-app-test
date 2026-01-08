<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Laravel Styling Demo')</title>

    {{-- Load Tailwind via Vite --}}
    @vite('resources/css/app.css')
</head>

<body class="p-6 bg-gray-50 min-h-screen">

    {{-- Main page content --}}
    @yield('content')

</body>
</html>
