<?php
    $categ = $_GET["categ"];
    echo "<fieldset>Iremos pesquisar a categoria ".$categ."<br><br>Indique o Nível<br><br>";
    echo "<select><option value='".$categ."nivel1'>".$categ." Nível 1</option>";
    echo "<option value='".$categ."nivel2'>".$categ." Nível 2</option>";
    echo "<option value='".$categ."nivel3'>".$categ." Nível 3</option></select></fieldset>";
?>