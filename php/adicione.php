
<?php
$estabelecimento = $_POST['estabelecimento'];
$endereco = $_POST['endereco'];
$numero = $_POST['numero'];
$bairro = $_POST['bairro'];
$descricao = $_POST['descricao'];
$quebra_de_linha = "\n";

echo '<div style="font-size: 35px;margin-left: 18px;">' .$estabelecimento. '</div>' ;
echo '<div style="font-size: 35px;margin-left: 18px;">' .$endereco. '</div>' ;
echo '<div style="font-size: 35px;margin-left: 18px;">' .$numero. '</div>' ;
echo '<div style="font-size: 35px;margin-left: 18px;">' .$bairro. '</div>' ;
echo '<div style="font-size: 35px;margin-left: 18px;">' .$descricao. '</div>' ;

$mensagemhtml = 'Você recebeu uma nova mensagem: ' .$quebra_de_linha = "\n";
$mensagemhtml .= 'Nome do estabelecimento: ' .$estabelecimento . $quebra_de_linha .  
' Endereço: ' . $endereco . $quebra_de_linha .
' Numero: ' . $numero . $quebra_de_linha . 
' Bairro: '.  $bairro . $quebra_de_linha .
' Descrição '. $descricao;

 

if(mail('gustavoruizprestes@yahoo.com.br', 'Adicionar estabelecimento', $mensagemhtml)) echo '<br><strong><p style="font-size: 50px;">Mensagem enviada com sucesso</strong></p><br><br>';
else echo '<br><strong><p style="font-size: 50px; margin-left: 18px;">Mensagem não enviada</strong></p><br><br>';

echo '<a href="../adiciona.html"><button class="bnt" style="font-size: 45px; margin-left: 18px;">Voltar</button></a>';

?>
