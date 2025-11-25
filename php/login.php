<?php 
session_start(); 
include("conexao.php"); 

if ($_SERVER["REQUEST_METHOD"] == "POST") { 
    $email = $conn->real_escape_string($_POST['email']); 
    $senha = md5(md5($_POST['senha']));

    $sql = "SELECT * FROM usuarios WHERE email='$email' AND senha='$senha' LIMIT 1"; 
    $query = $conn->query($sql); 

    if ($query->num_rows > 0) { 
        $user = $query->fetch_assoc(); 
        
        $_SESSION['usuario'] = $user['codigo']; 
        $_SESSION['nome'] = $user['nome']; 
        
        header("Location: ../../index2.php"); 
        exit;
 } else { 
    echo "<script>alert('Email ou senha incorretos'); window.location='../../login.php';</script>"; 
    }
} 
?>