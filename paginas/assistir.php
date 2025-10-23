<?php
session_start();
require '../components/conexao.php';

$obra_id = $_GET['obra_id'] ?? '';
$usuario_id = $_SESSION['usuario_id'];

// Verificar se já está curtido
$stmt = $pdo->prepare("SELECT * FROM liked_works WHERE user_id = ? AND work_id = ?");
$stmt->execute([$usuario_id, $obra_id]);
$curtido = $stmt->fetch() ? 'true' : 'false';
?>
<div class="tela-assistir" data-obra-id="<?php echo $obra_id; ?>" data-tipo="<?php echo $_GET['tipo'] ?? ''; ?>">
  <button class="assistir-botao-voltar" id="assistir-botao-voltar"></button>
  <!-- Imagem de capa e informações do cabeçalho -->
  <div class="assistir-obra-capa" id="assistir-obra-capa"></div>
  <div class="assistir-obra-informacoes">
    <label class="assistir-obra-tipo" id="assistir-obra-tipo"></label>
    <div class="assistir-obra-titulo-acoes">
      <label class="assistir-obra-titulo" id="assistir-obra-titulo"></label>
      <div>
        <svg width="40px" height="40px" viewBox="-9 -7 64 64" class="assistir-obra-curtir <?php echo $curtido === 'true' ? 'active' : ''; ?>" id="assistir-obra-curtir" data-obra-id="<?php echo $obra_id; ?>">
          <path
            d="M15 8C8.92487 8 4 12.9249 4 19C4 30 17 40 24 42.3262C31 40 44 30 44 19C44 12.9249 39.0751 8 33 8C29.2797 8 25.9907 9.8469 24 12.6738C22.0093 9.8469 18.7203 8 15 8Z" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
      </div>
    </div>
    <label class="assistir-obra-genero" id="assistir-obra-genero"></label>
  </div>

  <!-- Sinopse -->
  <label class="assistir-obra-sinopse" id="assistir-obra-sinopse"></label>

  <div class="assistir-obra-review">
    <div class="assistir-obra-review-item">
      <label class="review-texto" id="classificacao">+</label>
    </div>
    <div class="assistir-obra-review-item">
      <label class="review-texto" id="ano-lancamento"></label>
    </div>
    <div class="assistir-obra-review-item">
      <div class="assistir-obra-icone-estrela"></div>
      <label class="review-texto" id="avaliacao"></label>
    </div>
    <div class="assistir-obra-review-item">
      <div class="assistir-obra-icone-duracao"></div>
      <label class="review-texto" id="duracao"></label>
    </div>
  </div>
  <button class="assistir-botao-servidor" id="assistir-servidor1">Servidor 1</button>
  <button class="assistir-botao-servidor" id="assistir-servidor2">Servidor 2</button>
  <button class="assistir-botao-servidor" id="assistir-servidor3">Servidor 3</button>
  <button class="assistir-botao-servidor" id="assistir-servidor4">Servidor 4</button>
</div>

</div>