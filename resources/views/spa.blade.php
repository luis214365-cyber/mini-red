<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MiniRed</title>
    @vite(['resources/css/app.css', 'resources/js/spa/main.js'])
</head>
<body class="bg-gray-100 text-gray-900">
    <div id="app"></div>
    <script>
        window.MiniRed = {
            user: @json($user),
            csrfToken: @json(csrf_token()),
        };
    </script>
</body>
</html>
