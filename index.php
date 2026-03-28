<?php
$host = 'localhost';
$db   = 'coursero';
$user = 'coursero_app'; 
$pass = 'coursero2026'; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
} catch (PDOException $e) {
    die("Erreur de connexion BDD : " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['code_file'])) {
    $email = $_POST['email'];
    $course = $_POST['course'];
    $exercise = $_POST['exercise'];
    $language = $_POST['language'];
    
    $upload_dir = '/var/www/uploads/';
    $filename = uniqid() . '_' . basename($_FILES['code_file']['name']);
    $target_file = $upload_dir . $filename;

    if (move_uploaded_file($_FILES['code_file']['tmp_name'], $target_file)) {
        $stmt = $pdo->prepare("INSERT INTO submissions (user_email, course, exercise_id, language, filepath, status) VALUES (?, ?, ?, ?, ?, 'awaiting correction')");
        $stmt->execute([$email, $course, $exercise, $language, $target_file]);
        $message = "✅ Fichier envoyé ! (Reçu par le noeud de secours)";
    } else {
        $message = "❌ Erreur lors de l'upload du fichier.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Coursero - Validation de Code</title>
    <style>
        body { font-family: system-ui, sans-serif; background-color: #f4f4f9; padding: 40px; }
        .container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); max-width: 500px; margin: auto; }
        input, select, button { width: 100%; padding: 12px; margin-top: 8px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { background-color: #007bff; color: white; border: none; font-weight: bold; cursor: pointer; transition: 0.3s; }
        button:hover { background-color: #0056b3; }
        .msg { padding: 15px; border-radius: 5px; background: #e8f5e9; color: #2e7d32; font-weight: bold; text-align: center; }
        .badge { background: #ff9800; color: white; padding: 3px 8px; border-radius: 12px; font-size: 12px; vertical-align: middle; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Coursero - Dépôt <span class="badge">Serveur 2</span></h2>
        <?php if(isset($message)) echo "<div class='msg'>$message</div>"; ?>
        
        <form method="POST" enctype="multipart/form-data">
            <label>Email étudiant :</label>
            <input type="email" name="email" required placeholder="prenom.nom@ecole.com">
            
            <label>Matière :</label>
            <select name="course">
                <option value="Architecture Systeme">Architecture Système</option>
                <option value="Algorithmique">Algorithmique</option>
            </select>
            
            <label>Numéro de l'exercice :</label>
            <input type="number" name="exercise" required min="1" value="1">
            
            <label>Langage :</label>
            <select name="language">
                <option value="Python">Python</option>
                <option value="C">C</option>
            </select>
            
            <label>Fichier de code (.py ou .c) :</label>
            <input type="file" name="code_file" required>
            
            <button type="submit">Envoyer pour correction automatique</button>
        </form>
    </div>
</body>
</html>