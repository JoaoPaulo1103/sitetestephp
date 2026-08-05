<div id="conteudo_principal">
	<h1 class="titulos"> LOGIN </h1>
	<div class="postagens">
		<h1 class="titulos"> </h1>
		<div id="login">
			<form action="verifica_login.php" method="post">
				<label class="legenda">EMAIL:</label><br>
				<input type="email" name="email" class="campos" placeholder="Digite o seu email" required><br>

				<label class="legenda">SENHA:</label><br>
				<input type="password" name="senha" class="campos" placeholder="Digite a sua senha" required><br>

				<input type="submit" value="ENTRAR" class="bt_enviar">
			</form>

			<p class="p_form">
				Ainda não tem uma conta?
				<a href="cliente.php" class="form_link">Cadastre-se aqui</a>
			</p>
			<p class="p_form">
				<a href="recuperar_senha.php" class="form_link">Esqueci minha senha</a>
			</p>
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
