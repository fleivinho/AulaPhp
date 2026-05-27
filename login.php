<html>

<head>
  <title>Login</title>

  <style>
    p {
      color: green;
    }

    div {
      border-radius: 30px;
    }

    #principal {
      width: 200px;
      padding: 20px;
      margin: auto;
      color: white;
      background:
        linear-gradient(to right, gray, black);

    }

    h1 {
      text-align: center;
    }

    .caixa {
      padding-top: 15px;
      padding-bottom: 5px;
      width: 100%;
    }

    input {
      border-radius: 20px;
    }

    #botao {
      width: 100%;
      color: white;
      background: dodgerblue;
    }
  </style>
</head>

<body>
  <p><?php echo date('d/m/Y'); ?>
  <p>

  <div id="principal">
    <form action="login.php" method="POST">
      <div>
        <h1>Login<h1>
      </div>
      <br>
      <div class="caixa">
        <label for="usuario">Usuário:</label>
        <input type="text" name="usuario">
      </div>
      <br>
      <div class="caixa">
        <label for="senha">Senha:</label>
        <input type="password" name="senha">
      </div>
      <br>
      <div>
        <input id='botao' type="submit" value="Enviar">
      </div>
    </form>
  </div>

  <div>
    <?php
    $usuario = $_POST['usuario'];
    $senha = $_POST['senha'];

    if ($usuario == 'Flávio' && $senha == '123') {
      echo ("Acesso aprovado!");
    } else {
      echo "Acesso recusado!";
    }
    ?>
  </div>

</body>

</html>