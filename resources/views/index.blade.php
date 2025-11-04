<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ICS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Passions+Conflict&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 font-sans flex flex-col min-h-screen">

    <div class="flex-grow">
        <nav class="bg-white shadow">
            <div class="   sm:flex  container mx-auto px-6 py-4 hidden justify-between items-center">
                <p class="text-2xl font-passions text-indigo-600">icsociety</p>
                
                <div class="space-x-4">
                    <a href="" class="text-gray-600 hover:text-indigo-500">Login</a>
                    <a href="" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Daftar</a>
                </div>
            </div>
        </nav>
        {{-- Mobile --}}
        <nav class="sm:hidden flex justify-between mx-auto px-6 py-4 shadow items-center justify-items-center">
            <div>
                <p class="text-2xl font-passions text-indigo-600">icsociety</p>
            </div>
            <div>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-8">
  <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
</svg>

            </div>
        </nav>

        <header class="container mx-auto px-6 py-24 text-center">
            <h1 class="text-4xl md:text-6xl font-bold text-gray-800 mb-4">
                Welcome to Inert Computer Society
            </h1>
            
            <p class="text-lg text-gray-600 mb-8 max-w-2xl mx-auto">
                Driven by Knowledge. United by Code.
            </p>
            
            <a href="" 
               class="bg-indigo-600 text-white text-lg font-semibold py-3 px-8 rounded-full shadow-lg hover:bg-indigo-700 transition duration-300 transform hover:scale-105">
                Start Free
            </a>
        </header>
    </div> <footer class="bg-gray-800 text-gray-300 py-5"> <div class="container mx-auto px-6 text-center">
            <div class="flex justify-center space-x-6 mb-4">
                <a href="" class="hover:text-white">Instagram</a>
                <a href="" class="hover:text-white">Discord</a>
                <a href="" class="hover:text-white">GitHub</a>
            </div>
            <p class="text-sm">&copy; 2025 ICS.</p>
        </div>
    </footer>

</body>
</html>