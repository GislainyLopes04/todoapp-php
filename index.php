<?php

require_once 'config.php';


require_once 'autoload.php';

use App\Model\Lista;

$listaModel = new Lista();


if (isset($_POST['acao'])) {
    if ($_POST['acao'] == 'cadastrar' && !empty($_POST['titulo'])) {
        $listaModel->salvar($_POST['titulo']);
    }
}

if (isset($_GET['excluir'])) {
    $listaModel->excluir($_GET['excluir']);
}

$tarefas = $listaModel->listarTodas();


include 'view/index.php';