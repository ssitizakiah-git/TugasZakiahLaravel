<x-layout>
    <x-slot:title>{{ $title }}</x-slot>
    <h3 class="text-xl">Ini adalah Halaman Home Page</h3>
</x-layout>

<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-100">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    @vite('resources/css/app.css')
</head>

<body class="h-full">

    <div class="min-h-full">
        <x-navbar></x-navbar>

        <x-header>Home Page</x-header>

        <header class="bg-white shadow">
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                <h1 class="text-3xl font-bold tracking-tight text-gray-900">
                    Dashboard
                </h1>
            </div>
        </header>

        <main>
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                <div class="rounded-lg border border-dashed border-gray-300 p-10 text-center">
                    Zakiah cantik
                </div>
            </div>
        </main>

    </div>

</body>

</html>