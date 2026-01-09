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
  <main class="container mx-auto p-8 bg-white rounded-md">
      <button hx-get="/hello-world" hx-target="#content" class="bg-indigo-600 text-white p-4 text-lg font-semibold rounded-md">
        Click me
      </button>

      <div class="pt-8" id="content"></div>
  </main>
</body>
</html>
