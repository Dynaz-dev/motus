<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Sportdle</title>
</head>

<body>
    <header>
        <button type="button">☰</button>
        <h1>Sportdle</h1>
        <button type="button">⚙</button>
    </header>
    <div class="form-label">
        <form action="login.php" method="post">
            <ul>
                <li>
                    <label for="mail" class="important-text">Adresse mail</label>
                    <input type="email" id="mail" name="mail" required>
                </li>
                <li>
                    <label for="pssword" class="important-text">Mot de passe :</label>
                    <input type="password" id="pssword" name="pssword" required>
                </li>
            </ul>
            <div class="widget-login">
                <label>
                    <input type="checkbox" name="remember-me" value="remember-me">
                    Se souvenir de moi
                </label>
                <label class="important-text">
                    <a href="#">Mot de passe oublié ?</a>
                </label>
            </div>
            <div class="connection">
                <button class="button-connection" type="submit">Se connecter</button>
            </div>
        </form>
    </div>
</body>

</html>