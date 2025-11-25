<?php
// index.php
session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}
$username = htmlspecialchars($_SESSION['username']);
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Painel Administrativo | Loja</title>
  <link rel="stylesheet" href="src/css/style.css">
</head>
<body>
  <header class="topbar">
    <h1>Painel Administrativo</h1>
    <div class="actions">
      <span class="user">Olá, <?= $username ?></span>
      <button id="addProductBtn" class="btn add">+ Adicionar Produto</button>
      <button id="logoutBtn" class="btn logout">Sair</button>
    </div>
  </header>

  <section class="dashboard">
    <div class="info-cards">
      <div class="info-card">
        <h4>Total de Produtos</h4>
        <p id="totalProducts">0</p>
      </div>
      <div class="info-card">
        <h4>Vendas (mês)</h4>
        <p id="totalSales">R$ 0,00</p>
      </div>
    </div>
  </section>

  <hr>
  <main id="productList" class="product-list"></main>

  <!-- Modal (igual ao anterior) -->
  <div id="productModal" class="modal">
    <div class="modal-content">
      <h2 id="modalTitle">Adicionar Produto</h2>
      <form id="productForm" enctype="multipart/form-data">
        <input type="hidden" id="productId" name="id">
        <label>Nome:</label>
        <input id="name" name="name" type="text" required>
        <label>Descrição:</label>
        <textarea id="description" name="description" rows="3" required></textarea>
        <label>Preço:</label>
        <input id="price" name="price" type="number" step="0.01" required>
        <label>Imagem:</label>
        <input id="image" name="image" type="file" accept="image/*">
        <div class="buttons" style="margin-top:12px;">
          <button type="submit" class="save btn">Salvar</button>
          <button type="button" id="cancelBtn" class="cancel btn">Cancelar</button>
        </div>
      </form>
    </div>
  </div>

  <script src="src/js/script.js"></script>
</body>
</html>
