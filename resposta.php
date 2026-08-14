<?php

    $nome = $_POST['nome'];
    echo "Olá ".$nome."<br>";

    $idade = $_POST['idade'];
    echo "Sua Idade: ".$idade."<br>";

    $profi = $_POST['profi'];
    echo "Sua profissão: ".$profi."<br>";

    $sal = $_POST['sal'];
    echo "Pretenção salarial:R$ ".$sal."<br>";

    $exp = $_POST['exp'];
    echo "Experiência profissional: ".$exp."<br><br><br>";

    echo "Obrigado pela sua participação, foi um prazer contar com você."."<br><br><br>"

?>
<!DOCTYPE html> 
<html lang="pt-BR"> 
<head> 
<meta charset="UTF-8"> 
<meta name="viewport"content="width=device-width, initial-scale=1.0"> 
<meta http-equiv="X-UA-Compatible"content="ie=edge"> 
<title>Formulario Recebido</title> 
</head> 
<body>
    <form id="form2" name="form2" method="post" action="formulario.php"> 
    <input name="Voltar" type="submit" id="voltar" value="Voltar"> 

</form> 
</body> 
</html> 