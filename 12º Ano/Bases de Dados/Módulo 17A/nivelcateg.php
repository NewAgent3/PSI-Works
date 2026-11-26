<?php
    $categ = $_GET["categ"];
    echo "<fieldset>Iremos pesquisar a categoria ".$categ."<br><br>Indique o Nível<br><br>";
    echo "<select><option name='".$categ."nivel1'>".$categ." Nível 1</option>";
    echo "<option name='".$categ."nivel2'>".$categ." Nível 2</option>";
    echo "<option name='".$categ."nivel3'>".$categ." Nível 3</option></select></fieldset>";
?>