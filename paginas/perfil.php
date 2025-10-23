<?php
session_start();
require '../components/conexao.php';

if (!isset($_SESSION['usuario_nome'])) die('Acesso negado');
$usuario_id = $_SESSION['usuario_id'];
$usuario_nome = $_SESSION['usuario_nome'];
$usuario_foto = $_SESSION['usuario_foto'];

// Buscar número de obras curtidas
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM liked_works WHERE user_id = ?");
$stmt->execute([$usuario_id]);
$total_curtidas = $stmt->fetch()['total'];

// Buscar obras curtidas (SEM LIMITE)
$stmt = $pdo->prepare("SELECT work_id FROM liked_works WHERE user_id = ?");
$stmt->execute([$usuario_id]);
$obras_curtidas = $stmt->fetchAll();

// Função para buscar VÁRIAS obras em PARALELO
function buscarVariasObrasTMDB($work_ids) {
    $apiKey = "e293e84786f06c94bf36414cc9240da4";
    $mh = curl_multi_init();
    $handles = [];
    
    // Prepara todas as requisições de filmes
    foreach ($work_ids as $work_id) {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => "https://api.themoviedb.org/3/movie/{$work_id}?api_key={$apiKey}&language=pt-BR",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 5,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYPEER => false,
        ]);
        curl_multi_add_handle($mh, $ch);
        $handles[$work_id] = ['handle' => $ch, 'tipo' => 'movie'];
    }
    
    // Executa TODAS em paralelo
    do {
        curl_multi_exec($mh, $running);
    } while ($running);
    
    // Processa resultados
    $resultados = [];
    foreach ($handles as $work_id => $info) {
        $response = curl_multi_getcontent($info['handle']);
        $data = json_decode($response, true);
        
        if (!isset($data['status_code'])) {
            $resultados[$work_id] = ['dados' => $data, 'tipo' => 'movie'];
        } else {
            // Se filme falhou, tenta como série
            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL => "https://api.themoviedb.org/3/tv/{$work_id}?api_key={$apiKey}&language=pt-BR",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 5,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_SSL_VERIFYPEER => false,
            ]);
            $response = curl_exec($ch);
            $data = json_decode($response, true);
            curl_close($ch);
            
            if (!isset($data['status_code'])) {
                $resultados[$work_id] = ['dados' => $data, 'tipo' => 'tv'];
            }
        }
        
        curl_multi_remove_handle($mh, $info['handle']);
    }
    
    curl_multi_close($mh);
    return $resultados;
}

// Busca TODAS as obras em paralelo
$work_ids = array_column($obras_curtidas, 'work_id');
$resultados = buscarVariasObrasTMDB($work_ids);
?>

<div class="tela-perfil">
    <button class="perfil-botao-sair" id="perfil-botao-sair"></button>
    <div class="usuario">
        <div class="perfil-foto" style="background-image: url('<?php echo $usuario_foto; ?>')"></div>
        <div class="perfil-texto">
            <label class="perfil-texto-nome"><?php echo htmlspecialchars($usuario_nome); ?></label>
            <label class="perfil-texto-editar">Editar perfil</label>
        </div>
    </div>
    <div class="estatisticas">
        <div class="estatistica-item">
            <label class="estatistica-titulo">Conteúdo assistido</label>
            <label class="estatistica-numero">84</label>
        </div>
        <div class="estatistica-item">
            <label class="estatistica-titulo">Fitas criadas</label>
            <label class="estatistica-numero">05</label>
        </div>
        <div class="estatistica-item">
            <label class="estatistica-titulo">Obras curtidas</label>
            <label class="estatistica-numero"><?php echo str_pad($total_curtidas, 2, '0', STR_PAD_LEFT);?></label>
        </div>
    </div>
    <div class="perfil-essencia">
        wdwdwd
    </div>

    <div class="lista">
        <div class="lista-cabecalho">
            <label class="lista-titulo">Minhas Fitas</label>
            <label style="color: red; font-weight: bold;">Ver mais</label>
        </div>
        <div class="lista-obras">
            <!-- Suas fitas aqui -->
        </div>
    </div>

    <div class="lista" style="padding-bottom: 70px;">
        <div class="lista-cabecalho">
            <label class="lista-titulo">Curtidas</label>
            <label style="color: red; font-weight: bold;">Ver mais</label>
        </div>
        <div class="lista-obras">
    <?php if (empty($obras_curtidas)): ?>
        <label style="color: #999; text-align: center;">Nenhuma obra curtida ainda</label>
    <?php else: ?>
        <?php foreach($obras_curtidas as $obra): 
            if (isset($resultados[$obra['work_id']])):
                $dados_obra = $resultados[$obra['work_id']]['dados'];
                $tipo = $resultados[$obra['work_id']]['tipo'];
                $titulo = $dados_obra['title'] ?? $dados_obra['name'] ?? 'Título não encontrado';
                $capa = $dados_obra['poster_path'] ? 
                    'https://image.tmdb.org/t/p/w500' . $dados_obra['poster_path'] : 
                    'https://via.placeholder.com/150x225/333333/ffffff?text=Sem+Imagem';
                $contentId = $tipo === 'movie' ? ($dados_obra['imdb_id'] ?? $dados_obra['id']) : $dados_obra['id'];
        ?>
            <a href="#" class="obra-link" data-content-id="<?php echo $contentId; ?>" data-tipo="<?php echo $tipo; ?>">
                <div class="obra">
                    <div class="obra-capa" style="background-image: url('<?php echo $capa; ?>'); background-size: cover;"></div>
                    <label class="obra-nome"><?php echo htmlspecialchars($titulo); ?></label>
                </div>
            </a>
        <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
    </div>
</div>