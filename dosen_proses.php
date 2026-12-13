<?php

require_once "app/Koneksi.php";
require_once "app/Dosen.php";

$koneksi = new Koneksi();
$obj = new Dosen($koneksi);

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'save':
        if (isset($_POST['save'])) {
            $obj->save();
        }
        break;

    case 'update':
        if (isset($_POST['update'])) {
            $obj->update();
        }
        break;

    case 'delete':
        if (isset($_GET['id'])) {
            $obj->delete($_GET['id']);
        }
        break;

    default:
        header("Location: index.php?page=dosen");
        break;
}

header("Location: index.php?page=dosen");
exit;
