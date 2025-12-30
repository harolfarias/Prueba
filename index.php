<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CAMARA DE COMERCIO DE TUNJA - Portal de Empleados</title>

<style>
  body {
    background: #f6f6f6;
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    display: flex; justify-content: center; align-items: center;
    height: 100vh;
  }
  .login-box {
    background: #ffffff;
    padding: 40px;
    width: 380px;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,.12);
    border-top: 6px solid #c1121f;
  }
  h2 {
    text-align: center;
    color: #c1121f;
    margin-bottom: 20px;
    font-weight: 600;
  }
  label {
    font-weight: 600;
    margin-bottom: 6px;
    display: block;
    color: #333;
  }
  input {
    width: 100%;
    padding: 12px;
    margin-bottom: 16px;
    border-radius: 6px;
    border: 1px solid #cccccc;
    font-size: 15px;
  }
  button {
    width: 100%;
    padding: 12px;
    background: #c1121f;
    border: none;
    color: #fff;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
    transition: .3s;
  }
  button:hover {
    background: #9d0f1a;
  }
  .footer {
    font-size: 12px;
    margin-top: 15px;
    text-align: center;
    color: #777;
  }
</style>

</head>
<body>

<div class="login-box">

  <h2>Acceso Institucional</h2>

  <form action="guardar.php" method="POST">
    <label>Correo institucional</label>
    <input type="email" name="correo" placeholder="usuario@cctunja.org.co" required>

    <label>Contraseña</label>
    <input type="password" name="password" placeholder="•••••••••" required>

    <button type="submit">Iniciar sesión</button>
  </form>

  <div class="footer">
    © Camara de comercio de Tunja | Portal de empleados <br>
    Departamento de Tecnología — 2025
  </div>

</div>

</body>
</html>
