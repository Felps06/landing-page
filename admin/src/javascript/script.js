const modal = document.getElementById("productModal");
const addProductBtn = document.getElementById("addProductBtn");
const cancelBtn = document.getElementById("cancelBtn");
const productForm = document.getElementById("productForm");
const productList = document.getElementById("productList");

let products = [];
let editing = false;

// abrir modal
addProductBtn.onclick = () => {
  editing = false;
  document.getElementById("modalTitle").innerText = "Adicionar Produto";
  productForm.reset();
  modal.style.display = "flex";
};

// fechar modal
cancelBtn.onclick = () => modal.style.display = "none";

// salvar produto
productForm.onsubmit = (e) => {
  e.preventDefault();

  const id = document.getElementById("productId").value;
  const name = document.getElementById("name").value;
  const description = document.getElementById("description").value;
  const price = document.getElementById("price").value;
  const imageFile = document.getElementById("image").files[0];

  let imageURL = "https://via.placeholder.com/300";

  if (imageFile) {
    imageURL = URL.createObjectURL(imageFile);
  }

  const product = {
    id: editing ? id : Date.now(),
    name,
    description,
    price,
    image: imageURL
  };

  if (editing) {
    const index = products.findIndex(p => p.id == id);
    products[index] = product;
  } else {
    products.push(product);
  }

  modal.style.display = "none";
  renderProducts();
};

// renderizar produtos
function renderProducts() {
  productList.innerHTML = "";

  products.forEach(prod => {
    productList.innerHTML += `
      <div class="product">
        <img src="${prod.image}">
        <h3>${prod.name}</h3>
        <p>${prod.description}</p>
        <b>R$ ${Number(prod.price).toFixed(2)}</b>

        <div class="actions">
          <button class="edit" onclick="editProduct(${prod.id})">Editar</button>
          <button class="delete" onclick="deleteProduct(${prod.id})">Excluir</button>
        </div>
      </div>
    `;
  });

  document.getElementById("totalProducts").innerText = products.length;
}

// editar
window.editProduct = (id) => {
  editing = true;

  const prod = products.find(p => p.id == id);

  document.getElementById("modalTitle").innerText = "Editar Produto";
  document.getElementById("productId").value = prod.id;
  document.getElementById("name").value = prod.name;
  document.getElementById("description").value = prod.description;
  document.getElementById("price").value = prod.price;

  modal.style.display = "flex";
};

// excluir
window.deleteProduct = (id) => {
  products = products.filter(p => p.id !== id);
  renderProducts();
};
