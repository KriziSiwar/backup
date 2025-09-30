<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialisation de mot de passe</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: #ff9100;
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .content {
            padding: 40px 30px;
        }
        .message {
            margin-bottom: 30px;
            font-size: 16px;
            color: #555;
        }
        .button {
            display: inline-block;
            background: #ff9100;
            color: white;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            margin: 20px 0;
        }
        .button:hover {
            background: #e67e00;
        }
        .footer {
            background: #f8f9fa;
            padding: 20px 30px;
            text-align: center;
            color: #666;
            font-size: 14px;
        }
        .warning {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-lock"></i> Réinitialisation de mot de passe</h1>
        </div>
        
        <div class="content">
            <div class="message">
                <p>Bonjour,</p>
                <p>Vous recevez cet e-mail car nous avons reçu une demande de réinitialisation de mot de passe pour votre compte.</p>
            </div>
            
            <div style="text-align: center;">
                <a href="{{ $url }}" class="button">
                    <i class="fas fa-key"></i> Réinitialiser le mot de passe
                </a>
            </div>
            
            <div class="warning">
                <strong>Attention :</strong> Ce lien de réinitialisation expirera dans 60 minutes.
            </div>
            
            <div class="message">
                <p>Si vous n'avez pas demandé de réinitialisation de mot de passe, aucune action n'est requise.</p>
                <p>Si le bouton ne fonctionne pas, copiez et collez ce lien dans votre navigateur :</p>
                <p style="word-break: break-all; color: #ff9100;">{{ $url }}</p>
            </div>
        </div>
        
        <div class="footer">
            <p>Cet e-mail a été envoyé automatiquement par le système de gestion de pneus.</p>
            <p>Si vous avez des questions, contactez-nous.</p>
        </div>
    </div>
</body>
</html> 