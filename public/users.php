<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Infra\FileUserRepository;
use App\Application\ListUsersService;

$repo = new FileUserRepository(__DIR__ . '/../storage/users.txt');
$service = new ListUsersService($repo);
$usuarios = $service->execute();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Usuários</title>
</head>
<body>
    <h1>Usuários Cadastrados</h1>
    
    <?php if (count($usuarios) == 0) { ?>
        <p>Nenhum usuário cadastrado.</p>
    <?php } else { ?>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>E-mail</th>
            </tr>
            <?php foreach ($usuarios as $u) { ?>
            <tr>
                <td><?= isset($u['id']) ? $u['id'] : '-' ?></td>
                <td><?= isset($u['nome']) ? $u['nome'] : (isset($u['name']) ? $u['name'] : '-') ?></td>
                <td><?= isset($u['email']) ? $u['email'] : '-' ?></td>
            </tr>
            <?php } ?>
        </table>
    <?php } ?>
    
    <a href="index.php">← Voltar</a>
</body>
</html>
