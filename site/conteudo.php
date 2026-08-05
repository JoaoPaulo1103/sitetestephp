
<div id="conteudo_principal">
	<h1 class="titulos"> CONTATO  </h1>
	<div class="postagens">
		<h1 class="titulos"> </h1>
		<div id="contatos">
			<form action="cad_contato.php" method="post" >
				<label class="legenda">NOME:</label><br>
				<input type="text" name="nome" class="campos" placeholder="Preencha este campo com o seu nome" required><br>

				<label class="legenda">EMAIL:</label><br>
				<input type="email" name="email" class="campos" placeholder="Digite o seu email aqui" required> <br>

				<label class="legenda">ASSUNTO:</label><br>
				<input type="text" name="assunto" class="campos" placeholder="Sobre o que você deseja falar?" required><br>

				<label class="legenda">CONTEÚDO:</label><br>
				<textarea name="conteudo" class="campo2" placeholder="Digite em no máximo 140 caracteres o conteúdo" maxlenght="140" required></textarea><br>

				<input type="submit" value="ENVIAR" class="bt_enviar">
			</form>
		</div>
	</div>
</div>



<div id="recentes">
	<h1 class="titulos">Recentes</h1>
	<div class="postagens_recentes">
		<h1 class="titulos"><a href="#">   Titulo dos arquivos recentes</a></h1> 
		<span class="data"> 11/03/2018</span>
	</div>
</div>