<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth scroll-p-6">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>@yield('title', 'MinhaMarca')</title>

  {{-- Importa os assets via Vite --}}
  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <style>
    /* Fonte moderna do sistema com fallback */
    body {
      font-family:
        -apple-system,
        BlinkMacSystemFont,
        "Segoe UI",
        Roboto,
        Oxygen,
        Ubuntu,
        Cantarell,
        "Open Sans",
        "Helvetica Neue",
        sans-serif;
      scroll-behavior: smooth;
      background-image: radial-gradient(circle at center, rgba(124,58,237,0.05), transparent 70%);
    }
  </style>
</head>
<body
  class="flex flex-col min-h-screen bg-gradient-to-b from-gray-50 via-white to-gray-100
         dark:bg-gray-900 dark:text-gray-200 transition-colors duration-500 selection:bg-indigo-500 selection:text-white"
>

  {{-- Header --}}
  @include('layouts.partials.header')

  {{-- Conteúdo principal --}}
  <main
    class="flex-grow container max-w-7xl mx-auto px-6 sm:px-12 py-10
           bg-white dark:bg-gray-800 rounded-md shadow-md
           transition-colors duration-500"
  >
    @yield('content')
  </main>

  {{-- Footer --}}
  @include('layouts.partials.footer')

</body>
</html>
