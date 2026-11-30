<?php
    if(isset($_GET['nome']) and $_GET['nome'] != "" and isset($_GET['nome']) and $_GET['email'] != "") {
        $nome = $_GET['nome'];
        $email = $_GET['email'];
        header('Location: form.php?nome='.$nome.'&email='.$email);
    }
?>

<!DOCTYPE html>
    <body>
        <form method="get" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
            <label>Nome: </label>
            <input type="text" name="nome"></input><?php if(isset($_GET['nome']) and $_GET['nome'] == ""){echo "&nbsp;&nbsp;&nbsp;&nbsp;Nome é necessário<br><br>";} else {echo "<br><br>";}?>
            <label>E-Mail: </label>
            <input type="email" name="email"></input><?php if(isset($_GET['nome']) and $_GET['email'] == ""){echo "&nbsp;&nbsp;&nbsp;&nbsp;E-Mail é necessário<br><br>";} else {echo "<br><br>";}?>
            <button type="submit">Submit Query</button>
        </form>
    </body>
</html>