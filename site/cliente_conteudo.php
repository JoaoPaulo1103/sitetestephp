
<div id="TELEFONE_principal">
	<h1 class="titulos"> CADASTRO  </h1>
	<div class="postagens">
		<h1 class="titulos"> </h1>
		<div id="contatos">
			<form action="cad_cliente.php" method="post">
				<label class="legenda">NOME:</label><br>
				<input type="text" name="nome" class="campos" placeholder="Preencha este campo com o seu nome" required><br>

				<label class="legenda">EMAIL:</label><br>
				<input type="email" name="email" class="campos" placeholder="Digite o seu email aqui" required> <br>

				<label class="legenda">SENHA:</label><br>
				<input type="password" name="senha" class="campos" placeholder="Digite uma senha segura" required><br>

                <label  class="legenda">CONFIRME SENHA:</label><br>
                <input type="password" name="confirmarSenha" class="campos" placeholder="Confirme a sua senha" required>

				<label class="legenda">TELEFONE:</label><br>
				<input type="tel" name="telefone" class="campos" placeholder="Digite o seu telefone" maxlenght="20" required><br>

                <label class="legenda">CPF:</label><br>
                <input type="text" name="cpf" class="campos" placeholder="Digite o sue CPF" maxlenght="14" required><br>

                <label class="legenda">Data de Nascimento:</label><br>
                <input type="date" name="dataNascimento" class="campos" placeholder="Digite a sua data de nascimento" required><br>

                <label class="legenda">Gênero:</label><br>
                <select name="genero" class="campos" placeholder="Selecione o seu gênero" required>
                <option value="cisgenero">Cisgenero</option>
                <option value="transgenero">Transgenero</option>
                <option value="naobinario">Não Binário</option>
                </select>


				<input type="submit" value="ENVIAR" class="bt_enviar">
			</form>
		</div>
	</div>
</div>


<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Coleta os dados do formulário
    $senha = $_POST['senha'];
    $confirmaSenha = $_POST['confirmaSenha'];

    // Verifica se os campos estão vazios
    if (empty($senha) || empty($confirmaSenha)) {
        die("Por favor, preencha ambos os campos de senha.");
    }

    // Compara as duas senhas
    if ($senha !== $confirmaSenha) {
        die("Erro: As senhas não conferem! Volte e tente novamente.");
    }

    
    // Aqui você pode criar o hash da senha antes de salvar no banco de dados:
    // $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
}
?>
