<div id="TELEFONE_principal">
    <h1 class="titulos"> LOGIN  </h1>
    <div class="postagens">
        <h1 class="titulos"> </h1>
        <div id="contatos" >
            <form action="login_acao.php" method="post">
                <label class="legenda">EMAIL:</label><br>
                <input type="email" name="email" class="campos" placeholder="Digite o seu email aqui" required> <br>
 
                <label class="legenda">SENHA:</label><br>
                <!-- ADICIONADO id="senha" ABAIXO -->
                <input type="password" id="senha" name="senha" class="campos" placeholder="Digite uma senha segura" required><br>
 
                <input type="submit" value="ENVIAR" class="bt_enviar">
            </form>
        </div>
    </div>
</div>
 
