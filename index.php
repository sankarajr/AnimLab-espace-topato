<?php
/**
 * ANIMLAB - Elite STEM Summer Camp Website
 * Main template with PHP form handler and DB insertion
 */

require_once 'db.php';

$message = '';
$message_class = '';

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $parent_name = isset($_POST['parent_name']) ? trim($_POST['parent_name']) : '';
    $whatsapp_number = isset($_POST['whatsapp_number']) ? trim($_POST['whatsapp_number']) : '';
    $child_firstname = isset($_POST['child_firstname']) ? trim($_POST['child_firstname']) : '';
    $child_age = isset($_POST['child_age']) ? intval($_POST['child_age']) : 0;
    
    // Basic verification
    if (empty($parent_name) || empty($whatsapp_number) || empty($child_firstname) || $child_age < 4 || $child_age > 18) {
        $message = "Veuillez remplir tous les champs correctement. L'âge doit être compris entre 4 et 18 ans.";
        $message_class = "alert-danger";
    } elseif ($db_error) {
        $message = "Erreur de connexion à la base de données : " . htmlspecialchars($db_error) . ". Veuillez vérifier que votre serveur MySQL est démarré.";
        $message_class = "alert-danger";
    } else {
        try {
            // Insert data using prepared statement
            $stmt = $pdo->prepare("INSERT INTO registrations (parent_name, whatsapp_number, child_firstname, child_age) VALUES (?, ?, ?, ?)");
            $stmt->execute([$parent_name, $whatsapp_number, $child_firstname, $child_age]);
            
            $message = "Félicitations ! Votre inscription sur la liste d'attente d'ANIMLAB a été enregistrée avec succès. 🚀 Nous vous contacterons très prochainement.";
            $message_class = "alert-success";
        } catch (\PDOException $e) {
            $message = "Une erreur est survenue lors de l'enregistrement : " . htmlspecialchars($e->getMessage());
            $message_class = "alert-danger";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ANIMLAB - Colonie de vacances STEM d'élite au Sénégal</title>
    <meta name="description" content="Découvrez ANIMLAB, la première colonie de vacances d'élite 100% STEM et Technoludique au Sénégal. Rejoignez la liste d'attente prioritaire dès aujourd'hui.">
    <link rel="stylesheet" href="style.css">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="assets/logo_1.png">

</head>
<body>

    <!-- 1. Navbar fixe en haut -->
    <header class="navbar">
        <div class="container">
            <a href="#" class="logo" id="nav-logo">
                <img src="assets/logo_1.png" alt="ANIMLAB Logo 1" style="height: 40px; width: auto; object-fit: contain;">
                <img src="assets/logo_2.png" alt="ANIMLAB Logo 2" style="height: 40px; width: auto; object-fit: contain;">
            </a>
            <nav class="nav-menu" id="nav-menu">
                <ul>
                    <li><a href="#concept" class="nav-link">À propos</a></li>
                    <li><a href="#agenda" class="nav-link">Agenda</a></li>
                    <li><a href="#security" class="nav-link">Informations</a></li>
                    <li><a href="#register" class="nav-link">Contact</a></li>
                </ul>
                <div class="nav-cta">
                    <button class="btn btn-primary" data-scroll-to="register">S'inscrire</button>
                </div>
            </nav>

            <button class="hamburger" aria-label="Menu" id="hamburger-menu">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </button>
        </div>
    </header>



    <section>
        <div class="image-container">
            <img src="assets/drone_5s.gif" width="1200" style="display:block; margin:auto;">
            <div class="overlay"></div>
        </div>
    </section>





    <!-- 2. Hero Section -->
    <section class="hero" id="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-badge">
                    <span>✨</span> Sénégal • Été 2026 • 100% STEM
                </div>
                <h1 class="hero-h1">Le futur s'apprend <br>par <span>l'action.</span></h1>
                <p class="hero-subtitle">
                    Découvrez ANIMLAB, la première colonie de vacances d’élite 100% STEM (Science, Technologie, Ingénierie, Maths) et Technoludique au Sénégal. Un environnement stimulant pour éveiller les esprits de demain.
                </p>
                <div class="hero-actions">
                    <button class="btn btn-primary" data-scroll-to="register">
                        🚀 Rejoindre la liste d'attente prioritaire
                    </button>

                </div>
            </div>
            <div class="hero-image-wrapper">
                <div class="hero-image-bg"></div>
                <img src="assets/img_1.jpeg" alt="ANIMLAB Colonie de vacances sur la plage" class="hero-img" id="hero-main-img">
            </div>
        </div>
    </section>

    <!-- 3. Concept Section -->
    <section class="concept" id="concept">
        <div class="container">
            <div class="section-header">
                <h2>Bien plus qu'une colonie de vacances : un incubateur de talents.</h2>
                <p>À ANIMLAB, nous fusionnons le plaisir des vacances tropicales avec l'apprentissage scientifique. Les enfants explorent, expérimentent et créent à travers des ateliers pratiques menés par des experts.</p>
            </div>
            
            <div class="concept-grid">
                <!-- Card 1: Robotique -->
                <div class="concept-card">
                    <img src="assets/robotique.jpg" alt="Robotique" class="concept-card-img">
                    <div class="concept-card-body">
                        <h3>Robotique</h3>
                        <p>Apprentissage de la conception et de la programmation de robots intelligents. Les enfants découvrent l'électronique de manière concrète et ludique.</p>
                    </div>
                </div>

                <!-- Card 2: Programmation -->
                <div class="concept-card">
                    <img src="assets/programmation_2.avif" alt="Programmation" class="concept-card-img">
                    <div class="concept-card-body">
                        <h3>Programmation</h3>
                        <p>Création de jeux vidéo, initiation au développement de sites web et découverte des algorithmes à travers des outils visuels adaptés.</p>
                    </div>
                </div>

                <!-- Card 3: Astronomie -->
                <div class="concept-card">
                    <img src="assets/activity_astronomy.png" alt="Astronomie" class="concept-card-img">
                    <div class="concept-card-body">
                        <h3>Astronomie</h3>
                        <p>Observation spatiale, repérage des constellations au télescope et exploration interactive du cosmos dans notre planétarium dôme.</p>
                    </div>
                </div>

                <!-- Card 4: Physique & Chimie -->
                <div class="concept-card">
                    <img src="assets/activity_chemistry.png" alt="Physique & Chimie" class="concept-card-img">
                    <div class="concept-card-body">
                        <h3>Physique & Chimie</h3>
                        <p>Expériences amusantes, réactions colorées et création de fusées à eau pour comprendre les lois de la nature en toute sécurité.</p>
                    </div>
                </div>

                <!-- Card 5: Mathématiques -->
                <div class="concept-card">
                    <img src="assets/activity_math.png" alt="Mathématiques" class="concept-card-img">
                    <div class="concept-card-body">
                        <h3>Mathématiques</h3>
                        <p>Défis logiques, géométrie en 3D et énigmes pour explorer le raisonnement scientifique sous un angle ludique et passionnant.</p>
                    </div>
                </div>

                <!-- Card 4: Modelisation 3D -->
                <div class="concept-card">
                    <img src="assets/modélisation_ 3D.jpeg" alt="Physique & Chimie" class="concept-card-img">
                    <div class="concept-card-body">
                        <h3>Modelisation 3D</h3>
                        <p>Expériences amusantes, réactions colorées et création de fusées à eau pour comprendre les lois de la nature en toute sécurité.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Placeholder for Agenda section for seamless navigation -->
    <section class="concept" id="agenda" style="background-color: var(--bg-main); border-top: 1px solid var(--border);">
        <div class="container">
            <div class="section-header">
                <h2>Agenda de l'édition d'été 2026</h2>
                <p>Découvrez les dates clés de notre colonie d'excellence.</p>
            </div>
            <div style="background: var(--white); border-radius: var(--radius-lg); padding: 40px; box-shadow: var(--shadow-sm); max-width: 800px; margin: 0 auto;">
                <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border); padding-bottom: 20px; margin-bottom: 20px; flex-wrap: wrap; gap: 15px;">
                    <div>
                        <strong style="color: var(--accent); font-size: 1.1rem; display: block;">Session 1 : Les Jeunes Inventeurs</strong>
                        <span style="font-weight: 600; color: var(--primary);">Du 06 Juillet au 20 Juillet 2026</span>
                    </div>
                    <span style="background: rgba(37, 99, 235, 0.1); color: var(--primary-light); padding: 6px 12px; border-radius: 50px; font-size: 0.85rem; font-weight: 600;">8 - 12 ans</span>
                </div>
                
                <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border); padding-bottom: 20px; margin-bottom: 20px; flex-wrap: wrap; gap: 15px;">
                    <div>
                        <strong style="color: var(--accent); font-size: 1.1rem; display: block;">Session 2 : Future Tech & AI</strong>
                        <span style="font-weight: 600; color: var(--primary);">Du 24 Juillet au 07 Août 2026</span>
                    </div>
                    <span style="background: rgba(37, 99, 235, 0.1); color: var(--primary-light); padding: 6px 12px; border-radius: 50px; font-size: 0.85rem; font-weight: 600;">13 - 18 ans</span>
                </div>
                
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
                    <div>
                        <strong style="color: var(--accent); font-size: 1.1rem; display: block;">Session 3 : Eco-Science & Exploration</strong>
                        <span style="font-weight: 600; color: var(--primary);">Du 10 Août au 24 Août 2026</span>
                    </div>
                    <span style="background: rgba(37, 99, 235, 0.1); color: var(--primary-light); padding: 6px 12px; border-radius: 50px; font-size: 0.85rem; font-weight: 600;">9 - 15 ans</span>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Promesse de sécurité -->
    <section class="security" id="security">
        <div class="container">
            <div class="security-content">
                <div class="security-text">
                    <div class="security-badge">
                        🔒 Sécurité Garantie
                    </div>
                    <h3>L'excellence académique, la sécurité royale.</h3>
                    <p>La sécurité et le bien-être de vos enfants sont nos priorités absolues. Nous offrons des infrastructures de classe mondiale et un encadrement permanent pour vous assurer une tranquillité d'esprit totale.</p>
                </div>
                
                <div class="security-grid">
                    <!-- Security Item 1 -->
                    <div class="security-item">
                        <div class="security-icon">
                            <!-- Shield Icon -->
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                            </svg>
                        </div>
                        <div>
                            <h4>Encadrement d'élite</h4>
                            <p>Un ratio exceptionnel de 1 moniteur hautement qualifié pour 6 enfants, présent 24h/24.</p>
                        </div>
                    </div>

                    <!-- Security Item 2 -->
                    <div class="security-item">
                        <div class="security-icon">
                            <!-- Heartbeat/Cross Icon -->
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 12h-4l-3 9L9 3l-3 9H2"/>
                            </svg>
                        </div>
                        <div>
                            <h4>Assistance médicale 24/7</h4>
                            <p>Présence constante d'une équipe médicale sur site et conventions d'urgence avec les meilleures cliniques partenaires.</p>
                        </div>
                    </div>

                    <!-- Security Item 3 -->
                    <div class="security-item">
                        <div class="security-icon">
                            <!-- Key/Lock Icon -->
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                        </div>
                        <div>
                            <h4>Site Privatisé & Sécurisé</h4>
                            <p>Un complexe hôtelier entièrement privatisé sur la Petite-Côte sénégalaise avec contrôle d'accès rigoureux et vidéosurveillance.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Formulaire de capture -->
    <section class="register" id="register">
        <div class="container">
            <div class="register-container">
                <div class="register-info">
                    <h2>Soyez les premiers informés.</h2>
                    <p>Les places pour ANIMLAB sont extrêmement limitées afin de garantir la qualité des projets. Inscrivez-vous gratuitement dès aujourd'hui sur notre liste d'attente prioritaire pour recevoir les tarifs, le planning détaillé et ouvrir l'accès aux pré-inscriptions.</p>
                    
                    <div class="register-benefits">
                        <div class="register-benefit-item">
                            <!-- Checkmark Icon -->
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            Accès anticipé exclusif 48h avant le public
                        </div>
                        <div class="register-benefit-item">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            Tarif préférentiel "Early Bird" (-15%)
                        </div>
                        <div class="register-benefit-item">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            Invitation à un webinaire de présentation parents
                        </div>
                    </div>
                </div>
                
                <div class="form-card" id="form-scroll-target">
                    <!-- Form Feedback Notification -->
                    <?php if (!empty($message)): ?>
                        <div class="alert <?php echo $message_class; ?>" id="form-alert">
                            <?php if ($message_class === 'alert-success'): ?>
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                </svg>
                            <?php else: ?>
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="8" x2="12" y2="12"></line>
                                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                </svg>
                            <?php endif; ?>
                            <span><?php echo $message; ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <form action="index.php#register" method="POST" id="registration-form">
                        <!-- Parent's name -->
                        <div class="form-group">
                            <label for="parent_name">Nom complet du parent</label>
                            <input type="text" name="parent_name" id="parent_name" class="form-input" placeholder="ex: Alioune Badara Diop" required>
                        </div>
                        
                        <!-- WhatsApp number -->
                        <div class="form-group">
                            <label for="whatsapp_number">Numéro WhatsApp (avec code pays)</label>
                            <input type="tel" name="whatsapp_number" id="whatsapp_number" class="form-input" placeholder="ex: +221 77 000 00 00" required>
                        </div>
                        
                        <!-- Child's firstname -->
                        <div class="form-group">
                            <label for="child_firstname">Prénom de l'enfant</label>
                            <input type="text" name="child_firstname" id="child_firstname" class="form-input" placeholder="ex: Souleymane" required>
                        </div>
                        
                        <!-- Child's age -->
                        <div class="form-group">
                            <label for="child_age">Âge de l'enfant</label>
                            <input type="number" name="child_age" id="child_age" class="form-input" placeholder="ex: 12" min="4" max="18" required>
                        </div>
                        
                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">
                            M'inscrire sur la liste d'attente
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-logo">
                    ANIM<span>LAB</span>
                </div>
                <div class="footer-links">
                    <a href="#concept" class="footer-link">Concept</a>
                    <a href="#agenda" class="footer-link">Agenda</a>
                    <a href="#security" class="footer-link">Sécurité</a>
                    <a href="#register" class="footer-link">Liste d'attente</a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> ANIMLAB. Tous droits réservés. Conçu pour le Sénégal et l'Afrique.</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script src="app.js"></script>
</body>
</html>
