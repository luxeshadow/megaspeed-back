<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Réinitialisation du mot de passe Megaspeed</title>
</head>
<body>
    <p>Bonjour {{ $user->fullname }},</p>
    <p>Voici votre code pour réinitialiser votre mot de passe Megaspeed :</p>
    <p style="font-size: 28px; font-weight: bold; letter-spacing: 5px;">{{ $otp }}</p>
    <p>Ce code est valable pendant 10 minutes. Chaque nouveau code remplace le précédent.</p>
    <p>Ne partagez ce code avec personne. Si vous n’avez pas demandé cette réinitialisation, ignorez cet e-mail.</p>
    <p>L’équipe Megaspeed</p>
</body>
</html>
