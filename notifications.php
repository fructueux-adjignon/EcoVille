```html
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceuil</title>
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
            background-image: url(img/1769159338293_1.jpg);
            background-size: cover;
            background-position: center;
            height: 500px;
            border-bottom-left-radius: 15%;
            border-bottom-right-radius: 15%;
        }
        nav{
            background-color: transparent;
            padding: 1%;
            border: solid 3px white;
            width: 55%;
        }
        nav>ul{
            display: flex;
            list-style-type: none;
        }
        nav>ul>li{
            margin-left: 30px;
        }
        nav>ul>li>a:hover{
            border-bottom: solid 3px rgb(48, 197, 48);
        }
        nav>ul>li>a{
            color: white;
            text-decoration: none;
        }
        header>h1{
            text-align: center;
            color: white;
            margin-top: 60px;
            margin-bottom: 5%;
        }
        header>h1>span{
            color: rgb(48, 197, 48);
        }
        .btns>a{
            text-decoration: none;
            color: white;
            padding: 1%;
            background-color: rgb(48, 197, 48);
            border-radius: 20px;
            margin-left: 45%;
        }
        .prst{
            margin-top: 5%;
            margin-left: 3%;
            display: flex;
            padding: 5%;
            padding-left: 7%;
            background-color: white;
        }
        .prst>.txt>h1>span{
            color: rgb(48, 197, 48);
        }
        .prst>.txt>h3>span{
            color:rgb(48, 197, 48) ;
        }
        .prst>img{
            width: 25%;
            border-radius: 20px;
            margin-left: 50px;
        }
        .fonc{
            margin-top: 5%;
            margin-left: 3%;
            padding: 5%;
            padding-left: 7%;
            background-color: white;
        }
        .fonc>h1{
            color: rgb(48, 197, 48);
            text-align: center;
            margin-bottom: 40px;
        }
        .foncp{
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }
        .pt{
            background-color: rgb(240, 240, 240);
            width: 30%;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0px 5px 10px rgba(0, 0, 0, 0.1);
        }
        .pt>h3{
            color: rgb(48, 197, 48);
            margin-bottom: 15px;
        }
        .pt>p{
            color: #555;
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
        .footer-menu>a{
            color: rgb(48, 197, 48);
            text-decoration: none;
            margin: 0 15px;
        }
        .footer-menu>a:hover{
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <header>
        <nav>
        <ul>
            <li><a href="acceuil.html">Accceuil</a></li>
            <li><a href="signalement.html">Signalement</a></li>
            <li><a href="carte.php">Carte</a></li>
            <li><a href="recompenses.php">Récompenses</a></li>
            <li><a href="profil.html">Profil</a></li>
            <li><a href="inscription.html">Inscription|Connexion</a></li>
        </ul>
    </nav>
    <h1><span>ECO</span>PARAKOU</h1>
    <h1>Signalez les déchets, participez au netoyage de notre ville
        et gagnez dzs récompenses.
    </h1>
    <li class="btns"><a href="">Signalement</a></li>
    </header>
    <section class="prst">
        <div class="txt">
            <h1>L'<span>OBJECTIF</span> DE NOTRE <br> <span>PLATEFORME</span></h1>
            <h3>
                <span>EcoParakou</span> vise a améliorer la gestion des déchets a Parakou <br> en impliquant
                les citoyens et la Mairie.Notre <span>objectif</span> est de réduire <br> les depôts sauvages,
                 faciliter le tri sélectif et sensibiliser <br>la population à une gestion responsable 
                des déchets pour <br> une ville plus propore et durable.
            </h3>
        </div>
        <img src="img/1769159432211_1.jpg" alt="">
    </section>
    <section class="fonc">
         <h1>Nos fonctionnalités</h1>
         <div class="foncp">
            <div class="pt">
                <h3>Signalement</h3>
                <p>Signalez facilement les dépôts sauvages avec géolocalisation et photos. Chaque signalement contribue à rendre la ville plus propre.</p>
            </div>
            <div class="pt">
                <h3>Carte Interactive</h3>
                <p>Visualisez les points de collecte, les centres de tri et les itinéraires de ramassage en temps réel sur une carte intuitive.</p>
            </div>
            <div class="pt">
                <h3>Récompenses</h3>
                <p>Gagnez des points pour vos actions et échangez-les contre des bons d’achat chez nos partenaires locaux.</p>
            </div>
         </div>
    </section>
    <footer>
        <h2><span style="color: rgb(48, 197, 48);">ECO</span>PARAKOU</h2>
        <p>Une plateforme pour une ville plus propre et durable.</p>
        <div class="footer-menu">
            <a href="acceuil.html">Accueil</a>
            <a href="signalement.html">Signalement</a>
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
```

