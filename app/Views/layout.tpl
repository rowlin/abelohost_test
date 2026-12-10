<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{$title|default:'Blog'} — Abelohost Blog</title>
    <link rel="stylesheet" href="/assets/css/style.css?v=2">
</head>
<body>
<header class="site-header">
    <div class="container">
        <a class="logo" href="/">Abelohost</a>
    </div>
</header>

<main class="container">
    {block name=content}{/block}
</main>

<footer class="site-footer">
    <div class="container">
        <a href="https://github.com/rowlin/abelohost_test">Github</a>
    </div>
</footer>
</body>
</html>
