<?php
require_once __DIR__ . '/LayoutView.php';

function _maintenanceSubMenu(array $labels, string $activeTable = ''): string {
    $html  = '<p>';
    $html .= '<a href="index.php?page=karbantartas">Attekintes</a> | ';
    $html .= '<a href="index.php?page=karbantartas&action=install">Adatgeneralas</a>';
    foreach ($labels as $key => $label) {
        $html .= ' | <a href="index.php?page=karbantartas&action=list&sub=' . $key . '">' . $label . '</a>';
    }
    $html .= '</p>';
    return $html;
}

function renderMaintenanceIndex(array $labels): void {
    ob_start(); ?>
    <h1>Karbantartas</h1>
    <?= _maintenanceSubMenu($labels) ?>
    <p>Valasszon muveletet a fenti menubol.</p>
    <?php
    renderLayout('Karbantartas', ob_get_clean(), 'karbantartas');
}

function renderMaintenanceInstall(array $log, array $labels): void {
    ob_start(); ?>
    <h1>Adatgeneralas</h1>
    <?= _maintenanceSubMenu($labels) ?>
    <ul>
        <?php foreach ($log as $line): ?>
            <li><?= $line ?></li>
        <?php endforeach; ?>
    </ul>
    <p><a href="index.php?page=karbantartas">Vissza</a></p>
    <?php
    renderLayout('Adatgeneralas', ob_get_clean(), 'karbantartas');
}

function renderMaintenanceList(string $table, string $tableLabel, array $records, array $columns, array $labels): void {
    ob_start(); ?>
    <h1><?= htmlspecialchars($tableLabel) ?></h1>
    <?= _maintenanceSubMenu($labels, $table) ?>
    <p><a href="index.php?page=karbantartas&action=add&sub=<?= $table ?>">+ Uj hozzaadasa</a></p>
    <?php if (empty($records)): ?>
        <p>Nincs adat.</p>
    <?php else: ?>
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <?php foreach ($columns as $col => $colLabel): ?>
                    <th><?= htmlspecialchars($colLabel) ?></th>
                <?php endforeach; ?>
                <th>Muveletek</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($records as $row): ?>
            <tr>
                <?php foreach ($columns as $col => $colLabel): ?>
                    <td><?= htmlspecialchars((string)($row[$col] ?? '')) ?></td>
                <?php endforeach; ?>
                <td>
                    <a href="index.php?page=karbantartas&action=edit&sub=<?= $table ?>&id=<?= $row['id'] ?>">Szerkeszt</a>
                    |
                    <a href="index.php?page=karbantartas&action=delete&sub=<?= $table ?>&id=<?= $row['id'] ?>">Torol</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
    <?php
    renderLayout($tableLabel, ob_get_clean(), 'karbantartas');
}

function renderMaintenanceForm(string $mode, string $table, string $tableLabel, array $record, array $fields, array $options, ?string $error, array $labels): void {
    $isEdit = $mode === 'edit';
    $title  = $isEdit ? "$tableLabel szerkesztese" : "Uj $tableLabel";
    ob_start(); ?>
    <h1><?= $title ?></h1>
    <?= _maintenanceSubMenu($labels, $table) ?>
    <?php if ($error): ?>
        <p><strong>Hiba: <?= htmlspecialchars($error) ?></strong></p>
    <?php endif; ?>
    <form method="POST">
        <?php foreach ($fields as $field): ?>
        <p>
            <label for="<?= $field['name'] ?>"><?= htmlspecialchars($field['label']) ?>:</label><br>
            <?php if ($field['type'] === 'select'): ?>
                <select name="<?= $field['name'] ?>" id="<?= $field['name'] ?>" required>
                    <option value="">-- Valasszon --</option>
                    <?php foreach ($options[$field['key']] ?? [] as $optId => $optLabel): ?>
                        <option value="<?= $optId ?>" <?= (isset($record[$field['name']]) && (string)$record[$field['name']] === (string)$optId) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($optLabel) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            <?php elseif ($field['type'] === 'number'): ?>
                <input type="number" name="<?= $field['name'] ?>" id="<?= $field['name'] ?>"
                       min="1" max="5" required
                       placeholder="<?= htmlspecialchars($field['placeholder'] ?? '') ?>"
                       value="<?= htmlspecialchars((string)($record[$field['name']] ?? '')) ?>">
            <?php else: ?>
                <input type="text" name="<?= $field['name'] ?>" id="<?= $field['name'] ?>"
                       required
                       placeholder="<?= htmlspecialchars($field['placeholder'] ?? '') ?>"
                       value="<?= htmlspecialchars((string)($record[$field['name']] ?? '')) ?>">
            <?php endif; ?>
        </p>
        <?php endforeach; ?>
        <p>
            <button type="submit"><?= $isEdit ? 'Mentes' : 'Hozzaadas' ?></button>
            <a href="index.php?page=karbantartas&action=list&sub=<?= $table ?>">Megsem</a>
        </p>
    </form>
    <?php
    renderLayout($title, ob_get_clean(), 'karbantartas');
}

function renderMaintenanceDelete(string $table, string $tableLabel, array $record, int $id, ?string $error, array $labels): void {
    ob_start(); ?>
    <h1>Torles megerositese</h1>
    <?= _maintenanceSubMenu($labels, $table) ?>
    <?php if ($error): ?>
        <p><strong>Hiba: <?= htmlspecialchars($error) ?></strong></p>
    <?php endif; ?>
    <p><strong>Biztosan torli ezt a rekordot?</strong></p>
    <?php if ($record): ?>
    <table border="1" cellpadding="5" cellspacing="0">
        <tbody>
            <?php foreach ($record as $key => $val): ?>
            <tr>
                <th><?= htmlspecialchars($key) ?></th>
                <td><?= htmlspecialchars((string)$val) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <br>
    <?php endif; ?>
    <form method="POST">
        <button type="submit">Igen, torlom</button>
        <a href="index.php?page=karbantartas&action=list&sub=<?= $table ?>">Megsem</a>
    </form>
    <?php
    renderLayout('Torles', ob_get_clean(), 'karbantartas');
}
