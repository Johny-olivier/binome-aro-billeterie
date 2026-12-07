<!DOCTYPE html>
<html>
<head><title>Inscription - Gargotte</title></head>
<body style="font-family: sans-serif; display:flex; justify-content:center; margin-top:50px; background:#f4f4f4;">
    <form method="POST" action="/register" style="border:1px solid #ccc; padding:30px; border-radius:8px; background:white; width:300px;">
        <h2 style="text-align:center;">Créer un compte</h2>
        <?php if (!empty($error)): ?><p style="color:red; text-align:center;"><?= $error ?></p><?php endif; ?>
        
        <div style="margin-bottom: 15px;">
            <input type="email" name="email" placeholder="Email" required style="padding:10px; width:100%; box-sizing:border-box;">
        </div>
        <div style="margin-bottom: 15px;">
            <input type="password" name="password" placeholder="Mot de passe" required style="padding:10px; width:100%; box-sizing:border-box;">
        </div>
        <button type="submit" class="btn" style="width:100%; padding:10px;">S'inscrire</button>
        
        <p style="text-align:center; margin-top:15px; font-size:14px;">
            Déjà un compte ? <a href="/login">Se connecter</a>
        </p>
    </form>
</body>
</html>