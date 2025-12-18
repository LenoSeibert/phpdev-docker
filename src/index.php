<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Dev Environment</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            padding: 40px;
            max-width: 800px;
            width: 100%;
        }
        h1 { color: #333; margin-bottom: 30px; }
        .info-box {
            background: #f5f5f5;
            border-left: 4px solid #667eea;
            padding: 15px;
            margin: 15px 0;
        }
        .success { border-left-color: #28a745; }
        .error { border-left-color: #dc3545; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #667eea; color: white; }
        .status { display: inline-block; padding: 5px 10px; border-radius: 4px; font-size: 12px; }
        .status.ok { background: #28a745; color: white; }
        .status.fail { background: #dc3545; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🐘 Ambiente PHP Development</h1>

        <div class="info-box success">
            <strong>Servidor funcionando!</strong><br>
            PHP Version: <?php echo phpversion(); ?>
        </div>

        <h2>Informações do Sistema</h2>
        <table>
            <tr>
                <th>Configuração</th>
                <th>Valor</th>
            </tr>
            <tr>
                <td>PHP Version</td>
                <td><?php echo phpversion(); ?></td>
            </tr>
            <tr>
                <td>Server Software</td>
                <td><?php echo $_SERVER['SERVER_SOFTWARE']; ?></td>
            </tr>
            <tr>
                <td>Document Root</td>
                <td><?php echo $_SERVER['DOCUMENT_ROOT']; ?></td>
            </tr>
            <tr>
                <td>Memory Limit</td>
                <td><?php echo ini_get('memory_limit'); ?></td>
            </tr>
            <tr>
                <td>Upload Max Size</td>
                <td><?php echo ini_get('upload_max_filesize'); ?></td>
            </tr>
            <tr>
                <td>Post Max Size</td>
                <td><?php echo ini_get('post_max_size'); ?></td>
            </tr>
        </table>

        <h2>Extensões PHP</h2>
        <table>
            <tr>
                <th>Extensão</th>
                <th>Status</th>
            </tr>
            <?php
            $extensions = ['pdo', 'pdo_mysql', 'mysqli', 'zip', 'gd', 'mbstring'];
            foreach ($extensions as $ext) {
                $loaded = extension_loaded($ext);
                echo "<tr>";
                echo "<td>$ext</td>";
                echo "<td><span class='status " . ($loaded ? 'ok' : 'fail') . "'>" . ($loaded ? 'OK' : 'Não carregado') . "</span></td>";
                echo "</tr>";
            }
            ?>
        </table>

        <h2>Conexão com MariaDB</h2>
        <?php
        $db_host = getenv('DB_HOST') ?: 'mariadb';
        $db_name = getenv('DB_DATABASE') ?: 'phpdev_db';
        $db_user = getenv('DB_USERNAME') ?: 'phpdev_user';
        $db_pass = getenv('DB_PASSWORD') ?: 'phpdev_password';

        try {
            $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $pdo->query('SELECT VERSION() as version');
            $version = $stmt->fetch(PDO::FETCH_ASSOC);

            echo '<div class="info-box success">';
            echo '<strong>Conexão com MariaDB: OK</strong><br>';
            echo 'Versão: ' . $version['version'] . '<br>';
            echo 'Database: ' . $db_name;
            echo '</div>';
        } catch (PDOException $e) {
            echo '<div class="info-box error">';
            echo '<strong>Erro na conexão com MariaDB</strong><br>';
            echo 'Mensagem: ' . $e->getMessage();
            echo '</div>';
        }
        ?>

        <h2>Links Úteis</h2>
        <div class="info-box">
            <strong>phpMyAdmin:</strong> <a href="http://localhost:8081" target="_blank">http://localhost:8081</a><br>
            <em>Usuário: phpdev_user | Senha: phpdev_password</em>
        </div>
    </div>
</body>
</html>
