<?php
require_once __DIR__ . '/../Install.php';
require_once __DIR__ . '/../models/ClassModel.php';
require_once __DIR__ . '/../models/SubjectModel.php';
require_once __DIR__ . '/../models/StudentModel.php';
require_once __DIR__ . '/../models/GradeModel.php';
require_once __DIR__ . '/../views/MaintenanceView.php';

class MaintenanceController {

    private array $tables = ['classes', 'subjects', 'students', 'grades'];
    private array $labels = [
        'classes'  => 'Osztályok',
        'subjects' => 'Tantárgyak',
        'students' => 'Diákok',
        'grades'   => 'Jegyek',
    ];

    public function handle(string $action, string $sub): void {
        match($action) {
            'install' => $this->doInstall(),
            'list'    => $this->listTable($sub),
            'add'     => $this->addRecord($sub),
            'edit'    => $this->editRecord($sub),
            'delete'  => $this->deleteRecord($sub),
            default   => $this->index(),
        };
    }

    private function index(): void {
        renderMaintenanceIndex($this->labels);
    }

    private function doInstall(): void {
        renderMaintenanceInstall((new Install())->run(), $this->labels);
    }

    private function model(string $table): ?BaseModel {
        return match($table) {
            'classes'  => new ClassModel(),
            'subjects' => new SubjectModel(),
            'students' => new StudentModel(),
            'grades'   => new GradeModel(),
            default    => null,
        };
    }

    private function listTable(string $table): void {
        if (!in_array($table, $this->tables)) { $this->index(); return; }
        $m = $this->model($table);
        renderMaintenanceList($table, $this->labels[$table], $m->getAll(), $m->getColumns(), $this->labels);
    }

    private function addRecord(string $table): void {
        if (!in_array($table, $this->tables)) { $this->index(); return; }
        $m = $this->model($table); $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $m->insert($_POST);
                header("Location: index.php?page=karbantartas&action=list&sub=$table&msg=added"); exit;
            } catch (Exception $e) { $error = $e->getMessage(); }
        }
        renderMaintenanceForm('add', $table, $this->labels[$table], [], $m->getFormFields(), $m->getSelectOptions(), $error, $this->labels);
    }

    private function editRecord(string $table): void {
        if (!in_array($table, $this->tables)) { $this->index(); return; }
        $m = $this->model($table); $id = (int)($_GET['id'] ?? 0); $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $m->update($id, $_POST);
                header("Location: index.php?page=karbantartas&action=list&sub=$table&msg=edited"); exit;
            } catch (Exception $e) { $error = $e->getMessage(); }
        }
        renderMaintenanceForm('edit', $table, $this->labels[$table], $m->getById($id), $m->getFormFields(), $m->getSelectOptions(), $error, $this->labels);
    }

    private function deleteRecord(string $table): void {
        if (!in_array($table, $this->tables)) { $this->index(); return; }
        $m = $this->model($table); $id = (int)($_GET['id'] ?? 0); $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $m->delete($id);
                header("Location: index.php?page=karbantartas&action=list&sub=$table&msg=deleted"); exit;
            } catch (Exception $e) { $error = $e->getMessage(); }
        }
        renderMaintenanceDelete($table, $this->labels[$table], $m->getById($id), $id, $error, $this->labels);
    }
}
