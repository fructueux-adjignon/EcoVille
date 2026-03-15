<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - EcoParakou</title>
    <style>
        *{
            padding: 0;
            margin: 0;
            font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        }
        body{
            background-color: rgb(231, 231, 231);
        }
        header{
            background-color: rgb(48, 197, 48);
            padding: 20px 0;
        }
        nav{
            width: 90%;
            margin: 0 auto;
        }
        nav>ul{
            display: flex;
            list-style-type: none;
        }
        nav>ul>li{
            margin-left: 30px;
        }
        nav>ul>li>a:hover{
            border-bottom: solid 3px white;
        }
        nav>ul>li>a{
            color: white;
            text-decoration: none;
            font-weight: bold;
        }
        .pt{
            text-align: center;
            margin: 40px 0 30px;
            color: #333;
        }
        .page-title span{
            color: rgb(48, 197, 48);
        }
        .fc{
            background-color: white;
            width: 60%;
            margin: 0 auto;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0px 5px 15px rgba(0,0,0,0.1);
        }
        .fg{
            margin-bottom: 25px;
        }
        label{
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: bold;
        }
        input{
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 10px;
            font-size: 16px;
            box-sizing: border-box;
        }
        .ng{
            display: flex;
            gap: 20px;
        }
        .ng>.fg{
            flex: 1;
        }
        .btn-register{
            background-color: rgb(48, 197, 48);
            color: white;
            border: none;
            padding: 15px 40px;
            border-radius: 25px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            display: block;
            margin: 30px auto 20px;
            width: 200px;
        }
        .btn-register:hover{
            background-color: rgb(40, 170, 40);
        }
        .ll{
            text-align: center;
            margin-top: 25px;
            color: #666;
        }
        .ll>a{
            color: rgb(48, 197, 48);
            text-decoration: none;
            font-weight: bold;
        }
        .ll>a:hover{
            text-decoration: underline;
        }
        .input-hint{
            color: #777;
            font-size: 14px;
            margin-top: 5px;
        }
        footer{
            background-color: #333;
            color: white;
            padding: 40px;
            margin-top: 80px;
            text-align: center;
        }
        footer>p {
            margin-top: 15px;
            color: #ccc;
        }
        .footer-menu>a {
            color: rgb(48, 197, 48);
            text-decoration: none;
            margin: 0 15px;
        }
        .footer-menu>a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="acceuil.html">Accueil</a></li>
                <li><a href="signalement.html">Signalement</a></li>
                <li><a href="carte.php">Carte</a></li>
                <li><a href="recompenses.php">Récompenses</a></li>
                <li><a href="profil.html">Profil</a></li>
                <li><a href="inscription.html">Inscription|Connexion</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h1 class="pt">Créer un <span>compte</span></h1>
        
        <div class="fc">
                    
        <div class="fc">
            <form method="POST" action="traitement_inscription.php">
                <div class="ng">
                    <div class="fg">
                        <label for="nom">Nom</label>
                        <input type="text" id="nom" name="nom" placeholder="Votre nom" required>
                    </div>
                    
                    <div class="fg">
                        <label for="prenom">Prénom</label>
                        <input type="text" id="prenom" name="prenom" placeholder="Votre prénom" required>
                    </div>
                </div>
                
                <div class="fg">
                    <label for="contact">Numéro de téléphone ou Email</label>
                    <input type="text" id="contact" name="contact" placeholder="Ex: 12345678 ou email@exemple.com" required>
                </div>

                <div class="fg">
                    <label for="ville">Ville</label>
                    <input type="text" id="ville" name="ville" placeholder="Votre ville" required>
                </div>
                
                <div class="fg">
                    <label for="adresse">Adresse</label>
                    <input type="text" id="adresse" name="adresse" placeholder="Votre adresse" required>
                </div>
                
                <div class="fg">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" placeholder="Créez un mot de passe" required>
                </div>
                
                <div class="fg">
                    <label for="confirm-password">Confirmer le mot de passe</label>
                    <input type="password" id="confirm-password" name="confirm_password" placeholder="Répétez votre mot de passe" required>
                </div>
                
                <button type="submit" class="btn-register">S'inscrire</button>
                
                <div class="ll">
                    Vous avez déjà un compte ? <a href="connexion.php">Connectez-vous</a>
                </div>
            </form>
        </div>
    </main>

    <footer>
        <h2><span style="color: rgb(48, 197, 48);">ECO</span>PARAKOU</h2>
        <p>Une plateforme citoyenne pour une ville plus propre et durable.</p>
        <div class="footer-menu">
            <a href="">Carte</a>
            <a href="">Récompenses</a>
            <a href="">Contact</a>
            <a href="">Profil</a>
            <a href="inscription.html">Inscription|Connexion</a>
        </div>
        <p>@2025 EcoParakou. Tous droits réservés.</p>
    </footer>
</body>
</html>