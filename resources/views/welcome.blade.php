<!DOCTYPE html>
<html lang="en">
<c>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <script src="https://unpkg.com/htmx.org"></script>
</head>
<body class="m-8 bg-gray-100">
  <main class="container mx-auto max-w-5xl">
      <div class="pt-8 flex gap-x-4">
        <div class="w-full">
          <input class="bg-white border border-gray-400 p-2 w-full rounded-md" type="text" name="search-term" id="" required>
        </div>
        <button
          hx-get="/search"
          hx-target="#search-results"
          hx-include="[name='search-term']"
          class="bg-indigo-600 text-white text-lg font-semibold rounded-md px-3 py-1">
          Search
        </button>
      </div>

      <div id="search-results" class="mt-8"></div>
  </main>
</body>
</html>
