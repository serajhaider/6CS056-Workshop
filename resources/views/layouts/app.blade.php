<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Training Institute') | Workshop 4</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900 antialiased">
  <div class="flex min-h-screen min-w-0 flex-col">
    @include('components.navbar')

    <main class="mx-auto flex w-full min-w-0 flex-1 max-w-7xl px-4 py-6 sm:px-6 sm:py-8 lg:px-8 lg:py-10">
      <div class="w-full min-w-0">
        @if (session('success'))
            <x-alert>{{ session('success') }}</x-alert>
        @endif
        @if (session('error'))
            <div class="mb-5 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">{{ session('error') }}</div>
        @endif

        @yield('content')
      </div>
    </main>

    @include('components.footer')
  </div>
</body>
</html>
