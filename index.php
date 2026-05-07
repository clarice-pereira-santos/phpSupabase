<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Projeto PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            background-color: #f0f4f8;
        }
        .container {
            background: white;
            padding: 2rem 3rem;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            text-align: center;
        }
        h1 {
            color: #4f46e5;
            margin-bottom: 0.5rem;
        }
        p {
            color: #555;
            font-size: 1.1rem;
        }
        .info {
            margin-top: 1.5rem;
            background: #f3f4f6;
            border-radius: 8px;
            padding: 1rem;
            font-size: 0.95rem;
            color: #333;
            text-align: left;
        }
        .info span {
            color: #4f46e5;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Bem-vindo ao PHP!</h1>
        <p>Seu servidor Apache com PHP está funcionando.</p>
        <div class="info">
            <p><span>Versão PHP:</span> <?php echo phpversion(); ?></p>
            <p><span>Servidor:</span> <?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Apache'; ?></p>
            <p><span>Data/Hora:</span> <?php echo date('d/m/Y H:i:s'); ?></p>
            <p><span>Sistema:</span> <?php echo php_uname('s') . ' ' . php_uname('r'); ?></p>
        </div>
    </div>
</body>
</html>
