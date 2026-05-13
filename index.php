<?php
session_start();

$usuarios = ["frieren@mage.com", "himmel@herois.com"];
$senhas   = ["123456", "himmel123"];

$questoes = [
    1 => [
        "p" => "Qual é a raça da protagonista Frieren?",
        "opts" => ["Humano", "Elfo", "Anão", "Demônio"],
        "r" => "Elfo",
        "img" => "https://i.pinimg.com/originals/71/90/6c/71906c5eff4079a648c57aed47cc46fc.gif"
    ],
    2 => [
        "p" => "Quem era o herói que Frieren amava (mesmo sem perceber)?",
        "opts" => ["Eisen", "Heiter", "Himmel", "Stark"],
        "r" => "Himmel",
        "img" => "https://i.pinimg.com/originals/46/bd/7a/46bd7a7982a61c3fd9d64bc468deb498.gif"
    ],
    3 => [
        "p" => "Qual é o nome do feitiço básico de ataque (matador de demônios)?",
        "opts" => ["Zoltrak", "Explosion", "Fireball", "Teleport"],
        "r" => "Zoltrak",
        "img" => "https://media.tenor.com/-J0kOHQMBcYAAAAM/anime-frieren.gif"
    ]
];

$total_questoes = count($questoes);

if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit;
}

if (isset($_POST['acao_login'])) {
    $indice = array_search($_POST['email'], $usuarios);
    if ($indice !== false && $senhas[$indice] === $_POST['senha']) {
        $_SESSION['logado'] = true;
        $_SESSION['pergunta_atual'] = 1;
        $_SESSION['acertos'] = 0;
    } else { $erro = "Credenciais inválidas."; }
}

if (isset($_POST['acao_responder'])) {
    $num = $_SESSION['pergunta_atual'];
    $escolha = $_POST['resposta'] ?? "";

    if ($escolha === $questoes[$num]['r']) {
        $_SESSION['acertos']++;
    }

    if ($num < $total_questoes) {
        $_SESSION['pergunta_atual']++;
    } else {
        $_SESSION['finalizado'] = true;
        $_SESSION['bloqueio_ate'] = time() + 600;
    }
}

$bloqueado = false;
if (isset($_SESSION['bloqueio_ate'])) {
    if (time() < $_SESSION['bloqueio_ate']) {
        $bloqueado = true;
        $restante = ceil(($_SESSION['bloqueio_ate'] - time()) / 60);
    } else {
        unset($_SESSION['bloqueio_ate'], $_SESSION['finalizado']);
        $_SESSION['pergunta_atual'] = 1;
        $_SESSION['acertos'] = 0;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Quiz Sousou no Frieren</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f4f8; display: flex; justify-content: center; padding-top: 50px; }
        .container { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 100%; max-width: 450px; text-align: center; }
        img { max-width: 100%; border-radius: 10px; margin-bottom: 20px; height: 200px; object-fit: cover; }
        .opcao { display: block; background: #edf2f7; margin: 10px 0; padding: 12px; border-radius: 8px; cursor: pointer; transition: 0.3s; border: 2px solid transparent; text-align: left;}
        .opcao:hover { background: #e2e8f0; }
        input[type="radio"] { margin-right: 10px; }
        button { background: #4a90e2; color: white; border: none; padding: 12px; border-radius: 8px; width: 100%; cursor: pointer; font-weight: bold; margin-top: 15px; }
        .logout { display: inline-block; margin-top: 20px; color: #718096; text-decoration: none; font-size: 0.9em; }
    </style>
</head>
<body>

<div class="container">
    <?php if (!isset($_SESSION['logado'])): ?>
        <h2>Login Quiz</h2>
        <?php if (isset($erro)) echo "<p style='color:red'>$erro</p>"; ?>
        <form method="POST">
            <input type="email" name="email" placeholder="E-mail" required style="width:100%; padding:10px; margin-bottom:10px; border: 1px solid #ccc; border-radius: 5px;">
            <input type="password" name="senha" placeholder="Senha" required style="width:100%; padding:10px; margin-bottom:10px; border: 1px solid #ccc; border-radius: 5px;">
            <button type="submit" name="acao_login">Iniciar Jornada</button>
        </form>

    <?php elseif ($bloqueado): ?>
        <h2>Aguarde Jogadô...</h2>
        <p>Você precisa descansar. Volte em <?php echo $restante; ?> minuto(s).</p>
        <a href="?logout=true" class="logout">Sair</a>

    <?php elseif (isset($_SESSION['finalizado'])): ?>
        <h2>Jornada Concluída!</h2>
        <p>Você acertou <strong><?php echo $_SESSION['acertos']; ?></strong> de <?php echo $total_questoes; ?>.</p>
        <a href="?logout=true" class="logout">Finalizar e Sair</a>

    <?php else: ?>
        <?php 
            $id = $_SESSION['pergunta_atual'];
            $q = $questoes[$id];
        ?>
        <span>Questão <?php echo $id; ?> de <?php echo $total_questoes; ?></span>
        <h3><?php echo $q['p']; ?></h3>
        
        <?php if (!empty($q['img'])): ?>
            <img src="<?php echo $q['img']; ?>" alt="Questão">
        <?php endif; ?>

        <form method="POST">
            <?php foreach ($q['opts'] as $opcao): ?>
                <label class="opcao">
                    <input type="radio" name="radio_resposta" value="<?php echo $opcao; ?>" required>
                    <?php echo $opcao; ?>
                </label>
            <?php endforeach; ?>
            
            <input type="hidden" name="resposta" id="res_hidden">
            
            <button type="submit" name="acao_responder" onclick="document.getElementById('res_hidden').value = document.querySelector('input[name=radio_resposta]:checked').value">
                Confirmar Resposta
            </button>
        </form>
        <a href="?logout=true" class="logout">Abandonar Quiz</a>
    <?php endif; ?>
</div>

</body>
</html>