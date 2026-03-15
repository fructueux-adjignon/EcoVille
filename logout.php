<?php
session_start();
require_once 'config.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.html");
    exit();
}

// Récupérer les informations de l'utilisateur
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("
    SELECT nom, prenom, email, telephone, ville, adresse, photo_profil, points, 
           DATE_FORMAT(date_inscription, '%d %M %Y') as date_inscription
    FROM utilisateurs 
    WHERE id = ?
");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Récupérer l'historique des signalements
$stmt_signals = $conn->prepare("
    SELECT s.*, 
           DATE_FORMAT(s.date_signalement, '%d %M %Y') as date_format,
           CASE s.statut 
               WHEN 'en_attente' THEN 'EN ATTENTE'
               WHEN 'valide' THEN 'VALIDÉ'
               WHEN 'traite' THEN 'TRAITÉ'
           END as statut_text,
           CASE s.statut 
               WHEN 'en_attente' THEN 'status-waiting'
               WHEN 'valide' THEN 'status-validated'
               WHEN 'traite' THEN 'status-treated'
           END as statut_class
    FROM signalements s
    WHERE s.utilisateur_id = ?
    ORDER BY s.date_signalement DESC
    LIMIT 10
");
$stmt_signals->execute([$user_id]);
$signalements = $stmt_signals->fetchAll(PDO::FETCH_ASSOC);

// Gérer la modification de la photo de profil
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['photo_profil'])) {
    $target_dir = "uploads/profils/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0755, true); // Correction sécurité : 0755 au lieu de 0777
    }
    
    $target_file = $target_dir . $user_id . "_" . time() . "_" . basename($_FILES["photo_profil"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    // Vérifier si c'est une image
    $check = getimagesize($_FILES["photo_profil"]["tmp_name"]);
    if ($check === false) {
        $uploadOk = 0;
        $_SESSION['error'] = "Le fichier n'est pas une image.";
    }
    
    // Limiter la taille (5MB max)
    if ($_FILES["photo_profil"]["size"] > 5000000) {
        $uploadOk = 0;
        $_SESSION['error'] = "La photo est trop volumineuse (max 5MB).";
    }
    
    // Autoriser certains formats
    $allowed_types = ['jpg', 'png', 'jpeg', 'gif'];
    if(!in_array($imageFileType, $allowed_types)) {
        $uploadOk = 0;
        $_SESSION['error'] = "Seuls les formats JPG, JPEG, PNG & GIF sont autorisés.";
    }
    
    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES["photo_profil"]["tmp_name"], $target_file)) {
            // Mettre à jour dans la base de données
            $stmt_update = $conn->prepare("UPDATE utilisateurs SET photo_profil = ? WHERE id = ?");
            $stmt_update->execute([$target_file, $user_id]);
            $_SESSION['success'] = "Photo de profil mise à jour avec succès!";
            header("Location: profil.php");
            exit();
        } else {
            $_SESSION['error'] = "Une erreur est survenue lors du téléchargement.";
        }
    }
    header("Location: profil.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil - EcoParakou</title>
    <style>
        * {
            padding: 0;
            margin: 0;
            font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
            box-sizing: border-box;
        }
        
        body {
            background-color: rgb(231, 231, 231);
            color: #333;
        }
        
        /* Header */
        header {
            background-color: rgb(48, 197, 48);
            padding: 20px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        nav {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        nav>ul {
            display: flex;
            list-style-type: none;
            justify-content: flex-start;
            flex-wrap: wrap;
        }
        
        nav>ul>li {
            margin-left: 30px;
        }
        
        nav>ul>li:first-child {
            margin-left: 0;
        }
        
        nav>ul>li>a:hover {
            border-bottom: solid 3px white;
        }
        
        nav>ul>li>a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            padding: 5px 0;
            transition: all 0.3s;
        }
        
        /* Titre principal */
        .pt {
            text-align: center;
            margin: 40px 0 30px;
            color: #333;
            font-size: 2.5rem;
        }
        
        .pt>span {
            color: rgb(48, 197, 48);
        }
        
        /* Messages d'alerte */
        .alert-message {
            width: 80%;
            max-width: 800px;
            margin: 20px auto;
            padding: 15px 25px;
            border-radius: 10px;
            text-align: center;
            font-weight: bold;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }
        
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }
        
        /* Section profil principale */
        .profile-section {
            background-color: white;
            width: 80%;
            max-width: 1000px;
            margin: 0 auto;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0px 5px 15px rgba(0,0,0,0.1);
        }
        
        /* Photo de profil */
        .profile-photo {
            text-align: center;
            margin-bottom: 40px;
            position: relative;
        }
        
        .profile-photo>img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            border: 5px solid rgb(48, 197, 48);
            object-fit: cover;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        
        .profile-photo>input[type="file"] {
            display: block;
            margin: 15px auto 0;
            padding: 10px;
            background-color: #f8f9fa;
            border: 2px dashed #ddd;
            border-radius: 10px;
            width: 250px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .profile-photo>input[type="file"]:hover {
            background-color: #e9ecef;
            border-color: rgb(48, 197, 48);
        }
        
        .upload-label {
            display: inline-block;
            background-color: rgb(48, 197, 48);
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            cursor: pointer;
            margin-top: 15px;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        
        .upload-label:hover {
            background-color: rgb(40, 170, 40);
        }
        
        /* Informations profil */
        .profile-info {
            display: flex;
            gap: 30px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }
        
        .info-box {
            background-color: #f8f9fa;
            padding: 25px;
            border-radius: 15px;
            flex: 1;
            min-width: 300px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }
        
        .info-box>h3 {
            color: rgb(48, 197, 48);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e9ecef;
            font-size: 1.3rem;
        }
        
        .info-item {
            margin-bottom: 20px;
            padding: 12px 15px;
            background-color: white;
            border-radius: 10px;
            border-left: 4px solid rgb(48, 197, 48);
            transition: transform 0.3s;
        }
        
        .info-item:hover {
            transform: translateX(5px);
        }
        
        .info-label {
            color: #666;
            font-size: 14px;
            margin-bottom: 5px;
        }
        
        .info-value {
            color: #333;
            font-weight: bold;
            font-size: 16px;
        }
        
        /* Section points */
        .points-section {
            background: linear-gradient(135deg, rgb(48, 197, 48), #2ecc71);
            padding: 30px;
            border-radius: 15px;
            margin: 40px 0;
            text-align: center;
            color: white;
            box-shadow: 0 5px 15px rgba(46, 204, 113, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .points-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200px;
            height: 200px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }
        
        .points-section>h3 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            position: relative;
            z-index: 1;
        }
        
        .points-count {
            font-size: 3.5rem;
            font-weight: bold;
            margin: 20px 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
            position: relative;
            z-index: 1;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        .points-section>p {
            opacity: 0.9;
            position: relative;
            z-index: 1;
            font-size: 1rem;
        }
        
        /* Historique des signalements */
        .history-section {
            margin-top: 40px;
        }
        
        .history-section>h3 {
            color: rgb(48, 197, 48);
            margin-bottom: 25px;
            font-size: 1.5rem;
            padding-bottom: 10px;
            border-bottom: 2px solid #e9ecef;
        }
        
        .history-section>p {
            color: #666;
            text-align: center;
            padding: 30px;
            font-style: italic;
        }
        
        .history-item {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 15px;
            border-left: 4px solid #ddd;
            transition: all 0.3s;
        }
        
        .history-item:hover {
            background-color: #e9ecef;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        
        .history-date {
            color: #666;
            font-size: 14px;
            margin-bottom: 8px;
        }
        
        .history-type {
            color: #333;
            font-weight: bold;
            margin: 5px 0;
            font-size: 1.1rem;
        }
        
        .history-status {
            display: inline-block;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            margin-top: 10px;
        }
        
        .status-waiting {
            background-color: #ffcc00;
            color: #333;
        }
        
        .status-validated {
            background-color: rgb(48, 197, 48);
            color: white;
        }
        
        .status-treated {
            background-color: #3498db;
            color: white;
        }
        
        /* Boutons */
        .btn-modify {
            background-color: rgb(48, 197, 48);
            color: white;
            border: none;
            padding: 15px 40px;
            border-radius: 25px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin: 40px auto 20px;
            display: block;
            transition: all 0.3s;
            width: 250px;
            text-align: center;
        }
        
        .btn-modify:hover {
            background-color: rgb(40, 170, 40);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(48, 197, 48, 0.3);
        }
        
        .action-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin-top: 30px;
            flex-wrap: wrap;
        }
        
        .btn-secondary {
            background-color: #6c757d;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-secondary:hover {
            background-color: #5a6268;
            transform: translateY(-2px);
        }
        
        /* Footer */
        footer {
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
        
        .footer-menu {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
            margin: 20px 0;
        }
        
        .footer-menu>a {
            color: rgb(48, 197, 48);
            text-decoration: none;
        }
        
        .footer-menu>a:hover {
            text-decoration: underline;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .profile-section {
                width: 95%;
                padding: 20px;
            }
            
            .profile-info {
                flex-direction: column;
            }
            
            .info-box {
                min-width: 100%;
            }
            
            nav>ul>li {
                margin-left: 15px;
                margin-bottom: 10px;
            }
            
            .points-count {
                font-size: 2.5rem;
            }
            
            .btn-modify {
                width: 100%;
            }
            
            .action-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .btn-modify, .btn-secondary {
                width: 100%;
                max-width: 300px;
            }
        }
        
        @media (max-width: 480px) {
            .pt {
                font-size: 2rem;
            }
            
            .profile-photo>img {
                width: 120px;
                height: 120px;
            }
            
            .points-count {
                font-size: 2rem;
            }
        }
        
        /* Animation de chargement */
        .loading {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }
        
        .loading-spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid rgb(48, 197, 48);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Amélioration pour les liens */
        a {
            color: rgb(48, 197, 48);
            text-decoration: none;
            transition: color 0.3s;
        }
        
        a:hover {
            color: rgb(40, 170, 40);
        }
        
        /* Scrollbar personnalisée */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        ::-webkit-scrollbar-thumb {
            background: rgb(48, 197, 48);
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: rgb(40, 170, 40);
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
        <h1 class="pt">Mon <span>Profil</span></h1>
        
        <!-- Messages d'alerte -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert-message alert-success">
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert-message alert-error">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>
        
        <div class="profile-section">
            <!-- Formulaire de téléchargement de photo -->
            <form method="POST" enctype="multipart/form-data" class="profile-photo">
                <img src="<?php echo !empty($user['photo_profil']) ? htmlspecialchars($user['photo_profil']) : 'https://via.placeholder.com/150/30c530/ffffff?text=' . urlencode(substr($user['prenom'], 0, 1) . substr($user['nom'], 0, 1)); ?>" 
                     alt="Photo de profil de <?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom']); ?>"
                     id="profileImage">
                <label for="photoInput" class="upload-label">📷 Changer de photo</label>
                <input type="file" id="photoInput" name="photo_profil" accept="image/*" style="display: none;" 
                       onchange="previewImage(event); this.form.submit();">
            </form>
            
            <div class="profile-info">
                <div class="info-box">
                    <h3>Informations personnelles</h3>
                    <div class="info-item">
                        <div class="info-label">Nom</div>
                        <div class="info-value"><?php echo htmlspecialchars($user['nom']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Prénom</div>
                        <div class="info-value"><?php echo htmlspecialchars($user['prenom']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Ville</div>
                        <div class="info-value"><?php echo htmlspecialchars($user['ville']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Email</div>
                        <div class="info-value"><?php echo htmlspecialchars($user['email']); ?></div>
                    </div>
                </div>
                
                <div class="info-box">
                    <h3>Adresse et informations</h3>
                    <div class="info-item">
                        <div class="info-label">Adresse complète</div>
                        <div class="info-value"><?php echo htmlspecialchars($user['adresse']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Numéro de téléphone</div>
                        <div class="info-value"><?php echo !empty($user['telephone']) ? htmlspecialchars($user['telephone']) : 'Non renseigné'; ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Date d'inscription</div>
                        <div class="info-value"><?php echo $user['date_inscription']; ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">ID Membre</div>
                        <div class="info-value">ECO-<?php echo str_pad($user_id, 6, '0', STR_PAD_LEFT); ?></div>
                    </div>
                </div>
            </div>
            
            <div class="points-section">
                <h3>Mes points de récompense</h3>
                <div class="points-count"><?php echo number_format($user['points'], 0, ',', ' '); ?> pts</div>
                <p>Points accumulés pour vos signalements et participation aux nettoyages.</p>
                <?php if ($user['points'] > 0): ?>
                    <p style="margin-top: 10px; font-size: 0.9rem;">
                        <a href="recompenses.php" style="color: white; text-decoration: underline;">
                            Échanger mes points contre des récompenses
                        </a>
                    </p>
                <?php endif; ?>
            </div>
            
            <div class="history-section">
                <h3>Historique des signalements récents</h3>
                <?php if (empty($signalements)): ?>
                    <p>Vous n'avez pas encore effectué de signalement.</p>
                    <p style="text-align: center; margin-top: 20px;">
                        <a href="signalement.html" style="color: rgb(48, 197, 48); font-weight: bold;">
                            Faire votre premier signalement →
                        </a>
                    </p>
                <?php else: ?>
                    <?php foreach ($signalements as $signal): ?>
                    <div class="history-item">
                        <div class="history-date"><?php echo $signal['date_format']; ?></div>
                        <div class="history-type">
                            <?php 
                            $type_labels = [
                                'plastique' => '🔄 Plastique',
                                'organique' => '🍎 Organique',
                                'papier' => '📄 Papier/Carton',
                                'verre' => '🥃 Verre',
                                'metal' => '⚙️ Métal',
                                'electronique' => '💻 Électronique',
                                'menager' => '🏠 Ménagers',
                                'encombrant' => '🛋️ Encombrants',
                                'danger' => '⚠️ Dangereux'
                            ];
                            echo $type_labels[$signal['type_dechet']] ?? $signal['type_dechet'];
                            ?> - <?php echo htmlspecialchars($signal['localisation']); ?>
                        </div>
                        <?php if (!empty($signal['description'])): ?>
                            <div style="color: #666; margin: 8px 0; font-size: 14px;">
                                "<?php echo htmlspecialchars(substr($signal['description'], 0, 100)); ?><?php echo strlen($signal['description']) > 100 ? '...' : ''; ?>"
                            </div>
                        <?php endif; ?>
                        <span class="history-status <?php echo $signal['statut_class']; ?>"><?php echo $signal['statut_text']; ?></span>
                    </div>
                    <?php endforeach; ?>
                    <div style="text-align: center; margin-top: 20px;">
                        <a href="historique.php" style="color: rgb(48, 197, 48); font-weight: bold;">
                            Voir tout l'historique →
                        </a>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="action-buttons">
                <button class="btn-modify" onclick="window.location.href='modifier_profil.php'">
                    ✏️ Modifier mon profil
                </button>
                <button class="btn-secondary" onclick="window.location.href='signalement.html'">
                    🗑️ Nouveau signalement
                </button>
                <button class="btn-secondary" onclick="window.location.href='recompenses.php'">
                    🎁 Mes récompenses
                </button>
            </div>
        </div>
    </main>

    <footer>
        <h2><span style="color: rgb(48, 197, 48);">ECO</span>PARAKOU</h2>
        <p>Une plateforme pour une ville plus propre et durable.</p>
        <div class="footer-menu">
            <a href="acceuil.html">Accueil</a>
            <a href="signalement.html">Signalement</a>
            <a href="carte.php">Carte</a>
            <a href="recompenses.php">Récompenses</a>
            <a href="contact.php">Contact</a>
            <a href="profil.php">Profil</a>
            <a href="logout.php">Déconnexion</a>
        </div>
        <p>@2025 EcoParakou. Tous droits réservés.</p>
    </footer>

    <script>
        // Prévisualisation de l'image avant upload
        function previewImage(event) {
            const input = event.target;
            const reader = new FileReader();
            
            reader.onload = function(){
                const img = document.getElementById('profileImage');
                img.src = reader.result;
                // Ajouter une classe pour animation
                img.classList.add('uploading');
                setTimeout(() => {
                    img.classList.remove('uploading');
                }, 1000);
            };
            
            if (input.files && input.files[0]) {
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        // Animation de l'image de profil
        document.getElementById('profileImage').addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.05)';
            this.style.transition = 'transform 0.3s ease';
        });
        
        document.getElementById('profileImage').addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
        
        // Confirmation avant suppression de compte (à ajouter si nécessaire)
        function confirmDelete() {
            if (confirm('Êtes-vous sûr de vouloir supprimer votre compte ? Cette action est irréversible.')) {
                window.location.href = 'delete_account.php';
            }
        }
        
        // Animation des points
        const pointsElement = document.querySelector('.points-count');
        if (pointsElement) {
            const points = parseInt(pointsElement.textContent.replace(/\s+|pts/g, ''));
            
            // Ajouter un effet visuel si les points ont changé récemment
            if (sessionStorage.getItem('points_updated')) {
                pointsElement.style.animation = 'pulse 0.5s 3';
                sessionStorage.removeItem('points_updated');
            }
        }
        
        // Détection du support du service worker (pour PWA)
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('/sw.js').then(function(registration) {
                    console.log('ServiceWorker registration successful');
                }, function(err) {
                    console.log('ServiceWorker registration failed: ', err);
                });
            });
        }
    </script>
</body>
</html>