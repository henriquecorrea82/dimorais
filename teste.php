<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head><title>DiMorais - Vila Velha - ES</title>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<link type="text/css" href="style_dimorais.css" rel="stylesheet" />
<script src="Scripts/AC_RunActiveContent.js" type="text/javascript"></script>
</head>

<body>

<?php
    if(isset($_POST['nome'])){
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $msg = $_POST['msg'];
        
		$headers = 'From:'.$email.'';
        $string = $nome.' enviou a mensagem... 
        
        '.$msg.'
        
        ';
        
        if(@mail('contato@dimorais.com.br','Mensagem do site DiMorais.com.br',$string,$headers)){?>
            <center>Enviado com sucesso!</center><?php
        }else{
            ?><center>Erro ao enviar e-mail! Confira as informações e tente novamente!</center><?php
        }
    }
    ?>    


    <div id="content">
        <div class="top_left"></div><div class="top_center"></div><div class="top_rigth"></div>
        <div style="clear:both;"/>
        <div class="middle" style="height:400px;"></div>
      	<div style="clear:both;"/>
        <div class="bottom_left"></div><div class="bottom_center">&reg; Todos os direitos reservados - Desenvolvido por <a href="http://henriquecorrea.com">Henrique Corrêa</a></div><div class="bottom_rigth"></div>
    </div>
    
</body>
</html>




