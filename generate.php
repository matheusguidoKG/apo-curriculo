<?php
function h($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

$nome = $_POST['nome'] ?? '';
$nascimento = $_POST['nascimento'] ?? '';
$idade = $_POST['idade'] ?? '';
$email = $_POST['email'] ?? '';
$telefone = $_POST['telefone'] ?? '';
$habilidades = $_POST['habilidades'] ?? '';

$exp_empresas = $_POST['exp_empresa'] ?? [];
$exp_cargos = $_POST['exp_cargo'] ?? [];
$exp_periodos = $_POST['exp_periodo'] ?? [];

$curso_nomes = $_POST['curso_nome'] ?? [];
$curso_instituicoes = $_POST['curso_instituicao'] ?? [];
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Currículo de <?=h($nome)?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    @media print { .no-print { display:none; } }
    body { padding:20px; font-family: Arial, sans-serif; }
    .section { margin-bottom: 16px; }
  </style>
</head>
<body>
  <div class="container">
    <div class="no-print mb-3">
      <button onclick="window.print()" class="btn btn-primary">Imprimir / Baixar (Ctrl+P)</button>
      <a href="index.php" class="btn btn-secondary">Voltar</a>
    </div>

    <h2><?=h($nome)?></h2>
    <p><strong>Data de nascimento:</strong> <?=h($nascimento)?> — <strong>Idade:</strong> <?=h($idade)?></p>
    <p><strong>E-mail:</strong> <?=h($email)?> — <strong>Telefone:</strong> <?=h($telefone)?></p>

    <?php if(count($exp_empresas)): ?>
      <div class="section">
        <h5>Experiências</h5>
        <ul>
        <?php
        for($i=0;$i<count($exp_empresas);$i++){
          $empresa = h($exp_empresas[$i] ?? '');
          $cargo = h($exp_cargos[$i] ?? '');
          $periodo = h($exp_periodos[$i] ?? '');
          if($empresa || $cargo || $periodo){
            echo "<li><strong>$cargo</strong> — $empresa <span class=\"text-muted\">($periodo)</span></li>";
          }
        }
        ?>
        </ul>
      </div>
    <?php endif; ?>

    <?php if(count($curso_nomes)): ?>
      <div class="section">
        <h5>Formação / Cursos</h5>
        <ul>
        <?php
        for($i=0;$i<count($curso_nomes);$i++){
          $c = h($curso_nomes[$i] ?? '');
          $inst = h($curso_instituicoes[$i] ?? '');
          if($c || $inst) echo "<li>$c <span class=\"text-muted\">- $inst</span></li>";
        }
        ?>
        </ul>
      </div>
    <?php endif; ?>

    <?php if(trim($habilidades)): ?>
      <div class="section">
        <h5>Habilidades</h5>
        <p><?=nl2br(h($habilidades))?></p>
      </div>
    <?php endif; ?>

  </div>
</body>
</html>