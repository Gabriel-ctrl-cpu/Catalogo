<?php
// 1. Definição do Array de Produtos (multidimensional)
// Cada produto é um array associativo
$produtos = [
[
'nome' => 'Smartphone XYZ',
'preco' => 1299.99,
'descricao' => 'Um smartphone com câmera de alta resolução e bateria de longa duração,
perfeito para o dia a dia.',
'categoria' => 'Eletrônicos'
],
[
'nome' => 'Notebook Gamer Ultra',
'preco' => 7500.00,
'descricao' => 'Notebook potente com processador de última geração, 32GB RAM e placa de
vídeo dedicada para jogos.',
'categoria' => 'Eletrônicos'
],
[
'nome' => 'Teclado Mecânico RGB',
'preco' => 250.50,
'descricao' => 'Teclado com switches azuis, retroiluminação RGB personalizável e layout ABNT2.',
'categoria' => 'Periféricos'
],
[
'nome' => 'Mouse Sem Fio Ergonômico',
'preco' => 99.90,
'descricao' => 'Mouse confortável e preciso, ideal para longas horas de trabalho ou estudo, com
bateria de longa duração.',
'categoria' => 'Periféricos'
],
[
'nome' => 'Livro: Aprenda PHP em 24h',
'preco' => 49.99,
'descricao' => 'Guia completo para iniciantes em PHP, abordando desde o básico até tópicos
avançados.',
'categoria' => 'Livros'
],
[
'nome' => 'Fone de Ouvido Bluetooth',
'preco' => 180.00,
'descricao' => 'Fone com cancelamento de ruído, som de alta fidelidade e até 20h de bateria.',
'categoria' => 'Eletrônicos'
],
[
'nome' => 'teste',
'preco' => 180.00,
'descricao' => 'Fone com cancelamento de ruído, som de alta fidelidade e até 20h de bateria.',
'categoria' => 'Eletrônicos'
]
];
// 3. Lógica para Busca de Produtos (com Formulário GET)
// Variável para armazenar os produtos a serem exibidos (pode ser filtrada)
$produtosParaExibir = $produtos;
$termoBusca = '';
// Verifica se o parâmetro 'busca' existe na URL (via $_GET)
if (isset($_GET['busca']) && !empty($_GET['busca'])) {
$termoBusca = strtolower(htmlspecialchars($_GET['busca'])); // Sanitiza e converte para
$produtosFiltrados = [];
foreach ($produtos as $produto) {
// Verifica se o termo de busca está no nome ou na descrição do produto
if (stripos($produto['nome'], $termoBusca) !== false ||
stripos($produto['descricao'], $termoBusca) !== false) {
$produtosFiltrados[] = $produto;
}
}
$produtosParaExibir = $produtosFiltrados;
}
// 4. Lógica para "Adição" de Novo Produto (com Formulário POST)
// Verifica se o formulário de adição foi submetido via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_produto'])) {
$nome = htmlspecialchars($_POST['nome'] ?? 'Não informado');
$preco = htmlspecialchars($_POST['preco'] ?? 'Não informado');
$descricao = htmlspecialchars($_POST['descricao'] ?? 'Não informada');
$categoria = htmlspecialchars($_POST['categoria'] ?? 'Não informada');
?>
<div class="message">
<h3>✔ Produto Recebido para Análise!</h3>
<p>Os dados do produto "<strong><?php echo $nome; ?></strong>" foram recebidos
com sucesso!</p>
<ul>
<li>**Preço**: R$ <?php echo number_format((float)$preco, 2, ',', '.'); ?></li>
<li>**Descrição**: <?php echo $descricao; ?></li>
<li>**Categoria**: <?php echo $categoria; ?></li>
</ul>
<p>**(Lembre-se: Neste exercício, os dados não foram realmente adicionados ao catálogo
para
demonstração.)**</p>
</div>
<?php
}
$jsonFilePath = 'produtos.json'; // Nome do arquivo JSON
 // Função para ler produtos do JSON
 function getProdutosFromJson($filePath) {
 if (file_exists($filePath)) {
 $jsonData = file_get_contents($filePath);
 $produtos = json_decode($jsonData, true); // true para array associativo
 return is_array($produtos) ? $produtos : []; // Garante que seja um array
 }
 return []; // Retorna array vazio se o arquivo não existir
 }
 function saveProdutosToJson($filePath, $produtosArray) {
 $jsonData = json_encode($produtosArray, JSON_PRETTY_PRINT |
JSON_UNESCAPED_UNICODE);
 return file_put_contents($filePath, $jsonData);
 }
 // 1. Carrega os produtos do arquivo JSON
 $produtos = getProdutosFromJson($jsonFilePath);
 // Variável para armazenar os produtos a serem exibidos (pode ser filtrada)
 $produtosParaExibir = $produtos;
 $termoBusca = '';
 // 3. Lógica para Busca de Produtos (com Formulário GET)
 if (isset($_GET['busca']) && !empty($_GET['busca'])) {
 $termoBusca = strtolower(htmlspecialchars($_GET['busca']));
 $produtosFiltrados = [];
 foreach ($produtos as $produto) {
 if (stripos($produto['nome'], $termoBusca) !== false ||
 stripos($produto['descricao'], $termoBusca) !== false) {
 $produtosFiltrados[] = $produto;
 }
 }
 $produtosParaExibir = $produtosFiltrados;
 }
 // 4. Lógica para ADICIONAR NOVO Produto (com Formulário POST) e PERSISTIR
 if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_produto'])) {
 // Validar e sanitizar dados do POST
 $nome = trim($_POST['nome'] ?? '');
 $preco = (float)($_POST['preco'] ?? 0);
 $descricao = trim($_POST['descricao'] ?? '');
 $categoria = trim($_POST['categoria'] ?? '');
 // Validação básica
 if (empty($nome) || $preco <= 0 || empty($descricao) || empty($categoria)) {
 echo '<div class="error-message">Por favor, preencha todos os campos e insira um preço
válido para o novo produto.</div>';
 } else {
 // Cria o array do novo produto
 $novoProduto = [
 'nome' => htmlspecialchars($nome),
 'preco' => $preco, // Preço como float, não string
 'descricao' => htmlspecialchars($descricao),
 'categoria' => htmlspecialchars($categoria)
 ];
 $produtos[] = $novoProduto;
 // Salva o array atualizado de volta no arquivo JSON
 if (saveProdutosToJson($jsonFilePath, $produtos)) {
 echo '<div class="message">';
 echo '<h3>✔ Produto Adicionado com Sucesso!</h3>';
 echo '<p>O produto "<strong>' . htmlspecialchars($novoProduto['nome']) .
'</strong>" foi adicionado ao catálogo.</p>';
 echo '<ul>';
 echo '<li>**Preço**: R$ ' . number_format($novoProduto['preco'], 2, ',', '.') . '</li>';
 echo '<li>**Descrição**: ' . htmlspecialchars($novoProduto['descricao']) . '</li>';
 echo '<li>**Categoria**: ' . htmlspecialchars($novoProduto['categoria']) . '</li>';
 echo '</ul>';
 echo '</div>';
 // Atualiza a lista de exibição para incluir o novo item imediatamente
 $produtosParaExibir = $produtos;
 } else {
 echo '<div class="error-message">Erro ao salvar o produto. Verifique as permissões do
arquivo.</div>';
 }
 }
 }
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Produtos</title>
    <link rel="stylesheet" href="index.css">
</head>

<body>
    <div class="container">
        <h1>Catálogo de Produtos</h1>
        <h2>Buscar Produtos</h2>
        <form action="" method="GET">
            <label for="busca">Pesquisar por Nome ou Descrição:</label>
            <input type="text" id="busca" name="busca" placeholder="Ex: smartphone, teclado">
            <button type="submit">Buscar</button>
        </form>

            <h2>Produtos Disponíveis
                 <?php echo !empty($termoBusca) ? '(Filtrados por: "' . $termoBusca . '")' : ''; ?></h2>
            <div class="product-list">
                 <?php
// 2. Exibir Todos os Produtos (com foreach) ou os produtos filtrados
                if (empty($produtosParaExibir)) {
                    echo '<p class="no-results">Nenhum produto encontrado com o termo "' . htmlspecialchars($termoBusca) . '".</p>';
                }else {
                foreach ($produtosParaExibir as $produto) {
                    ?>
                <div class="product-card">
                    <h3><?php echo htmlspecialchars($produto['nome']); ?></h3>
                    <p class="price">R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></p>
                    <p><strong>Categoria:</strong> <?php echo htmlspecialchars($produto['categoria']);
            ?></p>
                    <p><strong>Descrição:</strong> <?php echo htmlspecialchars($produto['descricao']);
            ?></p>
                    </div>
            <?php
                }
            }
            ?>
</div>
<hr style="margin-top: 40px; border-color: #ccc;">
        
        </div>
        <hr>
        <h2>Adicionar Novo Produto</h2>
        <form action="" method="POST">
            <label for="nome_novo">Nome do Produto:</label>
            <input type="text" id="nome_novo" name="nome" required>
            <label for="preco_novo">Preço:</label>
            <input type="number" id="preco_novo" name="preco" step="0.01" min="0" required>
            <label for="descricao_nova">Descrição:</label>
            <textarea id="descricao_nova" name="descricao" rows="3" required></textarea>
            <label for="categoria_nova">Categoria:</label>
            <input type="text" id="categoria_nova" name="categoria" required>
            <button type="submit" name="submit_produto">Adicionar Produto</button>
        </form>
    </div>
</body>

</html>