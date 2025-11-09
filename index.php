<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gerador de Currículo - APO</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-light">
<div class="container py-4">
  <h1 class="mb-3">Gerador de Currículo — APO</h1>
  <form action="generate.php" method="post" id="cvForm">
    <div class="card mb-3 p-3">
      <h5>Dados Pessoais</h5>
      <div class="row g-2">
        <div class="col-md-6">
          <label class="form-label">Nome</label>
          <input name="nome" required class="form-control">
        </div>
        <div class="col-md-3">
          <label class="form-label">Data de Nascimento</label>
          <input type="date" id="nasc" name="nascimento" required class="form-control">
        </div>
        <div class="col-md-3">
          <label class="form-label">Idade</label>
          <input type="text" id="idade" name="idade" readonly class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">E-mail</label>
          <input name="email" type="email" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">Telefone</label>
          <input name="telefone" class="form-control">
        </div>
      </div>
    </div>

    <div class="card mb-3 p-3">
      <h5>Experiências Profissionais</h5>
      <div id="experiencias">
        <div class="experiencia mb-2 row g-2">
          <div class="col-md-4"><input name="exp_empresa[]" placeholder="Empresa" class="form-control"></div>
          <div class="col-md-4"><input name="exp_cargo[]" placeholder="Cargo" class="form-control"></div>
          <div class="col-md-3"><input name="exp_periodo[]" placeholder="Período" class="form-control"></div>
          <div class="col-md-1 d-flex align-items-center"><button type="button" class="btn btn-danger btn-sm remove-exp">-</button></div>
        </div>
      </div>
      <button type="button" id="addExp" class="btn btn-primary btn-sm">+ Adicionar experiência</button>
    </div>

    <div class="card mb-3 p-3">
      <h5>Formação / Cursos</h5>
      <div id="cursos">
        <div class="curso mb-2 row g-2">
          <div class="col-md-8"><input name="curso_nome[]" placeholder="Curso / Formação" class="form-control"></div>
          <div class="col-md-4"><input name="curso_instituicao[]" placeholder="Instituição / Ano" class="form-control"></div>
        </div>
      </div>
      <button type="button" id="addCurso" class="btn btn-primary btn-sm">+ Adicionar curso</button>
    </div>

    <div class="card mb-3 p-3">
      <h5>Habilidades / Observações</h5>
      <textarea name="habilidades" class="form-control" rows="4" placeholder="Ex: Java, HTML, CSS, Git..."></textarea>
    </div>

    <div class="d-flex gap-2">
      <button class="btn btn-success" type="submit">Gerar Currículo</button>
      <button class="btn btn-secondary" type="reset">Limpar</button>
    </div>
  </form>
</div>

<script src="assets/js/main.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>