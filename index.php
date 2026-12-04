<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head><title>DiMorais - Vila Velha - ES</title>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<link type="text/css" href="style_dimorais.css" rel="stylesheet" />
<script src="Scripts/AC_RunActiveContent.js" type="text/javascript"></script>
</head>

<body>

<?php

	// PHP QUE ENVIA O FORMULÁRIO DE CONTATO PARA O SEU E-MAIL

    if(isset($_POST['nome'])){
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $msg = $_POST['msg'];
        
		$headers = 'From:'.$email.'';
        $string = $nome.' enviou a mensagem... 
        
        '.$msg.'
        
        ';
        
		
		// ENVIA E VERIFICA SE O E-MAIL FOI ENVIADO CORRETAMENTE.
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
        <div class="middle">
        	<div class="header">
            	<!--img src="images/topo_dimorais.png" align="left" /-->
                <img src="images/logo3.png" />
                <div class="social">
                    <a href="http://www.orkut.com.br/Main#Profile?uid=16031005109228153093" target="_blank"><img src="orkut_64x64.png" border="0" title="Orkut" /></a>
                    <a href="http://www.flickr.com/people/dimorais/" target="_blank"><img src="flickr_64x64.png" border="0" title="Flickr" /></a>
                    <a href="http://www.myspace.com/spacedimorais" target="_blank"><img src="myspace_64x64.png" border="0" title="My Space" /></a>
                    <a href="http://www.youtube.com/profile?user=dimoraises" target="_blank"><img src="youtube_64x64.png" border="0" title="You Tube" /></a>
				</div>
                <div class="player">
               	  <script type="text/javascript">
AC_FL_RunContent( 'codebase','http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=9,0,28,0','width','300','height','32','title','Player','src','player','quality','high','wmode','transparent','pluginspage','http://www.adobe.com/shockwave/download/download.cgi?P1_Prod_Version=ShockwaveFlash','movie','player' ); //end AC code
</script><noscript><object classid="clsid:D27CDB6E-AE6D-11cf-96B8-444553540000" codebase="http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=9,0,28,0" width="300" height="32" title="Player">
                      <param name="movie" value="player.swf" />
                      <param name="quality" value="high" />
                      <param name="wmode" value="transparent" />
                      <embed src="player.swf" quality="high" pluginspage="http://www.adobe.com/shockwave/download/download.cgi?P1_Prod_Version=ShockwaveFlash" type="application/x-shockwave-flash" width="300" height="32"></embed>
              	  </object></noscript>
                </div>
          	</div>
			<div style="clear:both"/>
			<div class="interno">
              	<div id="destaque">
                	<div class="t_left"></div>
                    <div class="t_center"></div>
                    <div class="t_right"></div>
                    <div class="m_left"></div>
                    <div class="m_center">
                      <object width="320" height="215"><param name="movie" value="http://www.youtube.com/v/07n7_vwDFqk&hl=pt_BR&fs=1&"></param><param name="allowFullScreen" value="true"></param><param name="allowscriptaccess" value="always"></param><embed src="http://www.youtube.com/v/07n7_vwDFqk&hl=pt_BR&fs=1&" type="application/x-shockwave-flash" allowscriptaccess="always" allowfullscreen="true" width="320" height="215"></embed></object>
                    </div>  
                    <div class="m_right"></div>
                    <div class="b_left"></div>
                    <div class="b_center"></div>
                    <div class="b_right"></div>
                </div>
                <div id="agenda">
                	<? 
					$file = file('agenda.txt'); //fopen('agenda.txt','r');
					//$ff = fread($file,255);
					for($i = 0; $i < count($file); $i++){ 
						$f = explode("|",$file[$i]);
						?><b><?=$f[0]?> - <?=$f[1]?></b><br>Local: <b><?=$f[2]?></b><br> <?=$f[3]?><hr />
						<?
					}
					?>
                </div>
          	</div>    
            <div id="direita">
				<h3>Seja o que Deus quiser</h3>
                <p>Voc&ecirc; chegou assim pedindo pra ficar<br />
                Ganhou meu cora&ccedil;&atilde;o, me fez sonhar<br />
                E agora estou aqui doido pra te encontrar<br />
                Menina linda &eacute; verde o seu olhar<br />
                S&oacute; eu e voc&ecirc; em qualquer lugar<br />
                Quero te ter, te amar<br />
                Nos seus bra&ccedil;os me sinto como um menino<br />
                Aprendendo a amar<br />
                No verde dos seus olhos reencontrei<br />
                A esperan&ccedil;a de ser feliz<br />
                <br />
				Nada vai mudar<br />
                Se a gente n&atilde;o deixar rolar o que aconteceu<br />
                Eu n&atilde;o vou voltar atr&aacute;s<br />
                Nem quero que diga que se arrependeu<br />
                Ent&atilde;o vamos no compasso dessa dan&ccedil;a s&oacute; eu e voc&ecirc;<br />
                Vamos fazer nossa parte e seja o que Deus quiser<br />
                </p>
            	<h3>Entre em contato:</h3>
                <script type="text/javascript">
					function valida_email(ee){
						if(!(/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/.test(ee))) {
							return false;
						}
					}

					function send(){
						if(document.formulario.nome.value == ''){
							alert('Favor preencher o nome');
							document.formulario.nome.focus();
							return false;
						}else if(document.formulario.email.value == ''){
							alert('Favor preencher o e-mail');
							document.formulario.email.focus();
							return false;
						}else if(valida_email(document.formulario.email.value)==false){
							alert('E-mail inválido');
							document.formulario.email.focus();
							return false;
						}else if(document.formulario.msg.value == ''){
							alert('Favor preencher a mensagem');
							document.formulario.msg.focus();
							return false;
						}else{
							document.formulario.method = "post";
							document.formulario.action = 'index.php';
							document.formulario.submit();
						}
					}
				</script>
                <form name="formulario">
                    <p><label for="nome">Nome: </label><br /><input type="text" name="nome" size="50" /></p>
                    <p><label for="email">E-mail: </label><br /><input type="text" name="email" size="50" /></p>
                    <p><label for="msg">Mensagem: </label><br /><textarea name="msg" cols="40" rows="5"></textarea></p>
                    <p><button name="botao" value="Enviar" onclick="send()">Enviar</button></p>
                </form>
            </div>
            
		</div>
      	<div style="clear:both;"/>
        <div class="bottom_left"></div><div class="bottom_center">&reg; Todos os direitos reservados - Desenvolvido por <a href="http://henriquecorrea.com">Henrique Corrêa</a></div><div class="bottom_rigth"></div>
        <div id="foto_fundo">        </div>
    </div>
    
</body>
</html>




