<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Valeu Falou</title>
  <style>
    /* Reset e estilo base */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background: linear-gradient(135deg, #1a1a2e, #16213e);
      color: #fff;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .container {
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 15px;
      padding: 40px;
      width: 320px;
      backdrop-filter: blur(10px);
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.4);
      text-align: center;
      animation: fadeIn 0.8s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: scale(0.9); }
      to { opacity: 1; transform: scale(1); }
    }

    h1 {
      margin-bottom: 20px;
      font-size: 28px;
      color: #00bcd4;
    }

    p {
      margin-top: 15px;
      margin-bottom: 5px;
      text-align: left;
      color: #ccc;
      font-size: 14px;
    }

    input {
      width: 100%;
      padding: 10px;
      border: none;
      border-radius: 8px;
      outline: none;
      background-color: rgba(255, 255, 255, 0.15);
      color: #fff;
      font-size: 14px;
      transition: 0.3s;
    }

    input:focus {
      background-color: rgba(255, 255, 255, 0.25);
      box-shadow: 0 0 5px #00bcd4;
    }

    button {
      width: 100%;
      margin-top: 20px;
      padding: 10px;
      border: none;
      border-radius: 8px;
      background-color: #00bcd4;
      color: #fff;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s;
    }

    button:hover {
      background-color: #0097a7;
      transform: scale(1.03);
    }

    .resultado {
      margin-top: 20px;
      padding: 10px;
      background-color: rgba(0, 188, 212, 0.15);
      border-radius: 10px;
      color: #00e5ff;
    }

  </style>
</head>
<body>
  <div class="container">
    <h1>Login</h1>
    <form method="POST">
      <p>Usuário</p>
      <input type="text" name="user" placeholder="Digite seu login">
      <p>Senha</p>
      <input type="password" name="password" placeholder="Digite sua senha">
      <button type="submit">Entrar</button>
    </form>

    <?php
    $usuariott = "admin@totoso.com.br";
    $senhatt = "adm1@totoso";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $usuario = $_POST['user'];
        $senha = $_POST['password'];

        if ($usuariott === $usuario && $senhatt === $senha) {
            echo "<div class='resultado'><h2>✅ LOGADO MALUCO!</h2></div>";
        } else {
           ""; 
        }
    }
    ?>
  </div>
</body>
</html>
