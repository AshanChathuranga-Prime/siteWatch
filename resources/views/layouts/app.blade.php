<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'SiteWatch')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="bg-slate-100 text-slate-800 antialiased">

    <div x-data="{ sidebarOpen: false }">

        <!-- Sidebar -->
        <aside class="fixed inset-y-0 left-0 z-40 w-64 bg-slate-900 text-white
            transform transition-transform duration-300
            -translate-x-full lg:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">

            <div class="flex h-16 items-center px-6 border-b border-slate-700">
                <h1 class="text-2xl font-bold text-blue-400">
                    SiteWatch
                </h1>
            </div>

            <nav class="mt-6 px-4 space-y-2">

                <a href="/"
                    class="block rounded-lg bg-blue-600 px-4 py-3 text-white">
                    Dashboard
                </a>

                <a href="#"
                    class="block rounded-lg px-4 py-3 text-slate-300 hover:bg-slate-800">
                    Sites
                </a>

                <a href="#"
                    class="block rounded-lg px-4 py-3 text-slate-300 hover:bg-slate-800">
                    Incidents
                </a>

                <a href="#"
                    class="block rounded-lg px-4 py-3 text-slate-300 hover:bg-slate-800">
                    Status Pages
                </a>

                <a href="#"
                    class="block rounded-lg px-4 py-3 text-slate-300 hover:bg-slate-800">
                    Settings
                </a>

            </nav>

        </aside>

        <!-- Main Content -->
        <div class="min-h-screen lg:pl-64">

            <!-- Header -->
            <header class="flex h-16 items-center justify-between
                bg-white border-b border-slate-200 px-6">

                <button
                    @click="sidebarOpen = !sidebarOpen"
                    class="lg:hidden text-2xl">
                    ☰
                </button>

                <h2 class="text-lg font-semibold">
                    @yield('page-heading', 'Dashboard')
                </h2>

                <div class="text-sm text-slate-500">
                    Admin
                </div>

            </header>

            <!-- Page Content -->
            <main class="p-6">

                @yield('content')

            </main>

        </div>

    </div>

</body>
</html>