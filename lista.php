<?php
require_once __DIR__ . '/../db/conexao.php';
include __DIR__ . '/../partials/header.php';

$sql = "SELECT p.*, c.nome AS categoria_nome FROM produtos p LEFT JOIN categoria c ON p.categoria_id = c.id WHERE 1=1";

if (!empty($_GET['nome'])) {
    $nome = $conn->real_escape_string($_GET['nome']);
    $sql .= " AND p.nome LIKE '%$nome%'";
}

$sql .= " ORDER BY p.id DESC";
$resultado = $conn->query($sql);
?>

<style>
body { background: #e9ebef !important; }
.pagina { max-width: 1100px; margin: 0 auto; padding: 30px 20px; text-align: center; }
.pagina h2 { font-size: 26px; color: #1a1f36; margin-bottom: 25px; }
.caixa-branca { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
.busca { display: flex; gap: 10px; }
.busca input { flex: 1; padding: 14px; border: 1px solid #ddd; border-radius: 8px; font-size: 15px; }
.btn-marinho { padding: 14px 25px; background: #1e2340; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 15px; }
.grade { margin-top: 25px; display: flex; flex-wrap: wrap; gap: 15px; justify-content: center; }
.card { background: white; padding: 15px; width: 220px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); text-align: center; }
.card img { width: 100%; max-height: 220px; object-fit: cover; border-radius: 8px; background: #f5f5f5; }
.card h3 { margin: 15px 0 5px; font-size: 20px; }
.card p { margin: 4px 0; color: #555; }
.btn-comprar { width: 100%; margin-top: 15px; padding: 14px; background: #1e2340; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 15px; }
</style>

<div class="pagina">
    <h2>Nossos Produtos</h2>

    <div class="caixa-branca">
        <form class="busca" method="GET">
            <input type="text" name="nome" placeholder="Buscar produto..." value="<?php echo $_GET['nome'] ?? ''; ?>">
            <button class="btn-marinho">Buscar</button>
        </form>
    </div>

    <div class="grade">
        <?php while ($produto = $resultado->fetch_assoc()): ?>
            <div class="card">
                <img src="<?php echo !empty($produto['imagem']) ? $produto['imagem'] : '/projeto/assets/imagens/produto-padrao.jpg'; ?>" alt="<?php echo $produto['nome']; ?>">
                <h3><?php echo $produto['nome']; ?></h3>
                <p>Categoria: <?php echo $produto['categoria_nome']; ?></p>
                <p><b>R$ <?php echo $produto['preco']; ?></b></p>
                <a href="cadastro_cliente.php"><button type="button" class="btn-comprar">Comprar</button></a>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>