<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'MyFinote')
    </title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
</head>

<body class="overflow-hidden bg-slate-100">
    <div class="flex h-screen">
        <x-sidebar />
        <main class="min-w-0 flex-1 overflow-y-auto">
            <div class="mx-auto max-w-7xl p-4 md:p-6">
                @yield('content')
            </div>
        </main>
    </div>
    <x-confirm-modal />
</body>
</html>