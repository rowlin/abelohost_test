<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{$title|default:'Блог'} — Abelohost Blog</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container">
        <a class="logo" href="/">Abelohost Blog</a>
    </div>
</header>

<main class="container">
    {block name=content}{/block}
</main>

<footer class="site-footer">
    <div class="container">© 2026 Abelohost Blog</div>
</footer>
</body>
</html>
