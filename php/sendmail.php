
<?php
$nome = $_POST['nome'];
$telefone = $_POST['telefone'];
$email = $_POST['email'];
$mensagem = $_POST['mensagem'];
$quebra_de_linha = "\n";

echo '<div style="font-size: 35px;margin-left: 18px;">' .$nome. '</div>' ;
echo '<div style="font-size: 35px;margin-left: 18px;">' .$telefone. '</div>' ;
echo '<div style="font-size: 35px;margin-left: 18px;">' .$email. '</div>' ;
echo '<div style="font-size: 35px;margin-left: 18px;">' .$mensagem. '</div>' ;

$mensagemhtml = 'Você recebeu uma nova mensagem: ' .$quebra_de_linha = "\n";
$mensagemhtml .= 'Nome: ' .$nome . $quebra_de_linha .  
' Telefone: ' . $telefone . $quebra_de_linha .
' Email: ' . $email . $quebra_de_linha . 
' Mensagem: '.  $mensagem;
 

if(mail('gustavoruizprestes@yahoo.com.br', 'Site da Rota da Alcachofra', $mensagemhtml)) echo '<br><strong><p style="font-size: 50px;">Mensagem enviada com sucesso</strong></p><br><br>';
else echo '<br><strong><p style="font-size: 50px; margin-left: 18px;">Mensagem não enviada</strong></p><br><br>';

echo '<a href="../adiciona.html"><button class="bnt" style="font-size: 45px; margin-left: 18px;">Voltar</button></a>';

?>

