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
        <a href="index.php" id="connexion">
            <h1>Sportdle</h1>
        </a>
        <button type="button">⚙</button>
    </header>
    <main>
        <div class="form-label">
            <form action="register.php" method="post" id="loginForm">
                <ul>
                    <li>
                        <label for="lastname" class="important-text">Nom</label>
                        <input type="text" id="lastname" name="lastname" value="<?= htmlspecialchars($_POST['lastname'] ?? '') ?>" required>
                    </li>
                    <li>
                        <label for="firstname" class="important-text">Prénom</label>
                        <input type="text" id="firstname" name="firstname" value="<?= htmlspecialchars($_POST['firstname'] ?? '') ?>" required>
                    </li>
                    <li>
                        <label for="mail" class="important-text">Email</label>
                        <input type="email" id="mail" name="mail" value="<?= htmlspecialchars($_POST['mail'] ?? '') ?>" required>
                    </li>
                    <li>
                        <label for="pssword" class="important-text">Mot de passe</label>
                        <input type="password" id="pssword" name="pssword" minlength="8" required>
                    </li>
                    <li>
                        <label for="phone" class="important-text">Téléphone</label>
                        <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required>
                    </li>
                </ul>
                <div class="connection">
                    <button class="button-connection" type="submit">Créer</button>
                </div>
            </form>
        </div>
    </main>
</body>