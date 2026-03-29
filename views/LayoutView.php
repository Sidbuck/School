<?php
function renderLayout(string $title, string $content, string $activePage = ''): void {
    $nav = [
        ''             => 'Fooldal',
        'karbantartas' => 'Karbantartas',
        'szures'       => 'Szuresi opciok',
    ];
    ?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title) ?> - School</title>
</head>
<body>
<nav>
    <?php foreach ($nav as $key => $label): ?>
        <a href="index.php<?= $key ? '?page=' . $key : '' ?>"><?= $label ?></a>
        <?= $key !== array_key_last($nav) ? ' | ' : '' ?>
    <?php endforeach; ?>
</nav>
<hr>
<?php
    if (isset($_GET['msg'])) {
        $msgs = [
            'added'   => 'Rekord sikeresen hozzaadva.',
            'edited'  => 'Rekord sikeresen modositva.',
            'deleted' => 'Rekord sikeresen torolve.',
        ];
        if (!empty($msgs[$_GET['msg']])) echo "<p><strong>" . $msgs[$_GET['msg']] . "</strong></p>";
    }
?>
<?= $content ?>
</body>
</html>
<?php
}
