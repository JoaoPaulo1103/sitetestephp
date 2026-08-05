<?php
echo "Efetuando logoff"

session_start();
session_destroy(); // apaga toda a sessao

// ou remover uma variavel especifica
unset($_SESSION['id']);
unset($_SESSION['nome']);
unset($_SESSION['cep']);

echo "<meta http-equiv='refresh' content='5;URL=\"index.php\"'/>;

?>