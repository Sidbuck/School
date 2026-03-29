<?php
require_once __DIR__ . '/LayoutView.php';

function renderHome(): void {
    ob_start(); ?>
    <h1>School rendszer</h1>
    <p><a href="index.php?page=karbantartas">Karbantartas</a></p>
    <p><a href="index.php?page=szures">Szuresi opciok</a></p>
    <?php
    renderLayout('Fooldal', ob_get_clean(), '');
}
