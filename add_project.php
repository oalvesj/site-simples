<?php
$file = 'projetos.json';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verifica se o arquivo existe, se não, cria um array vazio
    if (file_exists($file)) {
        $data = json_decode(file_get_contents($file), true);
        if (!is_array($data)) {
            $data = [];
        }
    } else {
        $data = [];
    }

    // Novo projeto vindo do formulário
    $newProject = [
        'title' => trim($_POST['title']),
        'desc' => trim($_POST['desc']),
        'img' => trim($_POST['img']),
    ];

    // Adiciona novo projeto
    $data[] = $newProject;

    // Salva de volta no JSON
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));

    // Redireciona para o index
    header('Location: index.php');
    exit;
}

// Se acessar diretamente, redireciona para o index
header('Location: index.php');
exit;
