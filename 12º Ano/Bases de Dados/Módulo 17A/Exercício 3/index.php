<?php
    if(isset($_POST['nome']) and $_POST['nome'] != "" and isset($_POST['nome']) and $_POST['email'] != "") {
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        header('Location: form.php?nome='.$nome.'&email='.$email);
    }
?>

<!DOCTYPE html>
    <body>
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
            <label>Nome: </label>
            <input type="text" name="nome"></input><?php if(isset($_POST['nome']) and $_POST['nome'] == ""){echo "&nbsp;&nbsp;&nbsp;&nbsp;Nome é necessário<br><br>";} else {echo "<br><br>";}?>
            <label>E-Mail: </label>
            <input type="email" name="email"></input><?php if(isset($_POST['nome']) and $_POST['email'] == ""){echo "&nbsp;&nbsp;&nbsp;&nbsp;E-Mail é necessário<br><br>";} else {echo "<br><br>";}?>
            <button type="submit">Submit Query</button>
        </form>
    </body>
</html>