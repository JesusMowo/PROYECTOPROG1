<?php
$require_db = require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../models/Note.php';

$conn = getDB();
$errors = [];
$editNote = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'create') {
        $nombre = trim($_POST['nombreyapellido'] ?? '');
        $usuario = trim($_POST['usuario'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $nota = trim($_POST['nota'] ?? '');
        if ($nombre === '' || $email === '' || $nota === '') {
            $errors[] = 'Nombre, email y la nota son obligatorios.';
        } else {
            $fechanota = date('Y-m-d H:i:s');
            Note::create($conn, [
                'nombreyapellido' => $nombre,
                'usuario' => $usuario ?: null,
                'email' => $email,
                'nota' => $nota,
                'fechanota' => $fechanota
            ]);
            header('Location: ' . $_SERVER['REQUEST_URI'] . '#notas');
            exit;
        }
    } elseif ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $nombre = trim($_POST['nombreyapellido'] ?? '');
        $usuario = trim($_POST['usuario'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $nota = trim($_POST['nota'] ?? '');
        if ($id <= 0 || $nombre === '' || $email === '' || $nota === '') {
            $errors[] = 'Todos los campos son obligatorios para actualizar.';
        } else {
            $fechanota = date('Y-m-d H:i:s');
            Note::update($conn, $id, [
                'nombreyapellido' => $nombre,
                'usuario' => $usuario ?: null,
                'email' => $email,
                'nota' => $nota,
                'fechanota' => $fechanota
            ]);
            header('Location: ' . preg_replace('/\?.*/', '', $_SERVER['REQUEST_URI']) . '#notas');
            exit;
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            Note::delete($conn, $id);
        }
        header('Location: ' . preg_replace('/\?.*/', '', $_SERVER['REQUEST_URI']) . '#notas');
        exit;
    }
}

if (isset($_GET['edit_id'])) {
    $editId = (int)$_GET['edit_id'];
    if ($editId > 0) {
        $editNote = Note::find($conn, $editId);
    }
}

    $notes = Note::all($conn);

?>
