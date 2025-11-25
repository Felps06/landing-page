import express from "express";
import ServicoCliente from "../services/ServicoCliente.js";
import autenticarToken from "../middlewares/autenticarToken.js";

const router = express.Router();

// Cadastro de cliente
router.post("/cadastrar", async (req, res) => {
  const { nome, cpf, email, senha, contato, endereco } = req.body;

  try {
    const clienteCadastrado = await ServicoCliente.cadastrarCliente({
      nome,
      cpf,
      email,
      senha,
      contato,
      endereco,
    });
    res.status(201).json(clienteCadastrado);
  } catch (erro) {
    res.status(400).json({ mensagem: erro.message });
  }
});

// Login de cliente
router.post("/login", async (req, res) => {
  const { email, senha } = req.body;

  try {
    const resultadoLogin = await ServicoCliente.loginCliente({ email, senha });
    res.status(200).json(resultadoLogin);
  } catch (erro) {
    res.status(400).json({ mensagem: erro.message });
  }
});

router.get("/pedidos/:telefone", autenticarToken, async (req, res) => {
  const { telefone } = req.params;

  try {
    const pedidos = await ServicoCliente.listarPedidosPorTelefone(telefone);
    res.status(200).json(pedidos);
  } catch (erro) {
    res.status(500).json({ mensagem: erro.message });
  }
});

export default router;