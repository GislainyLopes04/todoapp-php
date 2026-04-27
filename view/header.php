<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Gerenciador de Tarefas</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa; 
            color: #333;
        }
        .main-header {
            background-color: #ffffff;
            border-bottom: 1px solid #eee;
            padding: 2rem 0;
            margin-bottom: 2rem;
        }
        .header-title {
            font-weight: 600;
            letter-spacing: -1px;
            color: #0d6efd; 
        }
        .card-custom {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        .btn-add {
            border-radius: 8px;
            padding: 0.6rem 1.5rem;
            font-weight: 500;
        }
        .task-item {
            transition: transform 0.2s;
            border-left: 4px solid transparent;
        }
        .task-item:hover {
            transform: translateX(5px);
            border-left: 4px solid #0d6efd;
        }
    </style>
</head>
<body>
    <header class="main-header text-center">
        <h1 class="header-title">Gerenciador de Tarefas</h1>
    </header>