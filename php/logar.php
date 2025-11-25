<?php 
session_start(); 
include("conexao.php"); 

$email = $_POST['email']; 
$senha = $_POST['senha']; 

$sql = "SELECT * FROM usuarios WHERE email='$email' AND sit='ativo'"; 
$result = $conn->query($sql); if ($result->num_rows > 0) { $usuario = $result->fetch_assoc(); 
    if (password_verify($senha, $usuario['senha'])) { $_SESSION['usuario'] = $usuario; header("Location: ../index.php"); exit; 
    } else { echo "<script>alert('Senha incorreta!'); window.location.href='../logar.php';</script>"; 
    } 
} else { echo "<script>alert('Usuário não encontrado!'); window.location.href='../logar.php';</script>"; } 
?>