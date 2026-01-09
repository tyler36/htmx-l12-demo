# HTMX

## Overview

[htmx](https://htmx.org/) gives you access to AJAX, CSS Transitions, WebSockets and Server Sent Events directly in HTML,
using attributes, so you can build modern user interfaces with the simplicity and power of hypertext.

## Quickstart

```html
  <script src="https://cdn.jsdelivr.net/npm/htmx.org@2.0.8/dist/htmx.min.js"></script>
  <!-- have a button POST a click via AJAX -->
  <button hx-get="/hello-world" class="bg-indigo-600 text-white p-4 text-lg font-semibold rounded-md">
    Click me
  </button>
```

```php
Route::get('/hello-world', function () {
    return '<p>Hello, World!</p>';
});
```
