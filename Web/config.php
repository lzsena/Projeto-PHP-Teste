<?php
  $servidor = "localhost:3307";
  $usuario = "root";
  $senha = "123456";
  $name = "cadastro1db";

  $conn = mysqli_connect($servidor, $usuario, $senha, $name);

  if (!$conn) {
    die("Falha na conexão: " . mysqli_connect_error());
  } else {
    echo "Conexão bem-sucedida!";
  }
  /* TAREFA DE AGORA !!
FAZER UM FORMULARIO COM OS SEGUINTES DADOS
NOME FANTASIA 
NOME DO RESPONSAVEL
CNPJ
INSCRIÇÃO ESTADUAL
RUA
NUMERO
COMPLEMENTO
BAIRRO
ESTADO
OBSERVAÇÕES
PREFERENCIA POR ADICIONAR UM CSS 
NA PAGINA DE FORMULARIO*/
?>