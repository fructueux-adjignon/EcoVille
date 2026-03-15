<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signalement - EcoParakou</title>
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
            margin: 40px 0;
            color: #333;
        }
        .pt span{
            color: rgb(48, 197, 48);
        }
        .fc{
            background-color: white;
            width: 70%;
            margin: 0 auto;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0px 5px 15px rgba(0,0,0,0.1);
        }
        .fg{
            margin-bottom: 30px;
        }
        label{
            display: block;
            margin-bottom: 10px;
            color: #333;
            font-weight: bold;
        }
        input, select, textarea{
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 10px;
            font-size: 16px;
            box-sizing: border-box;
        }
        textarea{
            height: 120px;
            resize: vertical;
        }
        .btns{
            background-color: rgb(48, 197, 48);
            color: white;
            border: none;
            padding: 15px 40px;
            border-radius: 25px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            display: block;
            margin: 40px auto 0;
        }
        .btns:hover{
            background-color: rgb(40, 170, 40);
        }
        .locationad{
            background-color: rgb(240, 240, 240);
            padding: 15px;
            border-radius: 10px;
            margin-top: 10px;
            color: #666;
            font-size: 14px;
        }
        footer{
            background-color: #333;
            color: white;
            padding: 40px;
            margin-top: 80px;
            text-align: center;
        }
        footer>p{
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
                <li><a href="carte.php">Carte</a></li> <!-- Correction: carte.php -->
                <li><a href="recompenses.php">Récompenses</a></li> <!-- Correction: lien vers recompenses.php -->
                <li><a href="profil.php">Profil</a></li>
                <li><a href="logout.php">Déconnexion</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h1 class="pt">Signaler un <span>déchet</span></h1>
        
        <div class="fc">
            <form action="traitement_signalement.php" method="POST" enctype="multipart/form-data"   >
                <div class="fg">
                    <label for="location">Localisation du déchet</label>
                    <input type="text" id="location" name="localisation" placeholder="Ex:Ville, Quartier, près de la pharmacie">
                    <div class="locationad">
                      Indiquez l'adresse de votre gps.
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="waste-type">Type de déchets</label>
                    <select id="waste-type" name="waste-type">
                        <option value="">Sélectionnez le type de déchet</option>
                        <option value="plastique">Plastique</option>
                        <option value="organique">Organique (déchets alimentaires)</option>
                        <option value="papier">Papier/Carton</option>
                        <option value="verre">Verre</option>
                        <option value="metal">Métal</option>
                        <option value="electronique">Électronique</option>
                        <option value="menager">Déchets ménagers divers</option>
                        <option value="encombrant">Encombrants (meubles, matelas)</option>
                        <option value="danger">Déchets dangereux</option>
                    </select>
                </div>
                
                <div class="fg">
                    <label for="description">Description du déchet</label>
                   <textarea id="description" name="description"></textarea>
                </div>
                
                <div class="fg">
                    <label for="photo">Photo (optionnel)</label>
                    <input type="file" id="photo" name="photo" accept="image/*">
                </div>
                
                <button type="submit" class="btns">Signaler ce déchet</button>
            </form>
        </div>
    </main>

    <footer>
        <h2><span style="color: rgb(48, 197, 48);">ECO</span>PARAKOU</h2>
        <p>Une plateforme pour une ville plus propre et durable.</p>
        <div class="footer-menu">
            <a href="">Carte</a>
            <a href="">Récompenses</a>
            <a href="">Contact</a>
            <a href="">Profil</a>
            <a href="inscription.html">Inscription|Connexion</a>
        </div>
        <p>@ 2025 EcoParakou. Tous droits réservés.</p>
    </footer>
</body>
</html>