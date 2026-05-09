<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; background:#f5f5f5; padding:30px;">
  <div style="max-width:520px; margin:auto; background:#fff; border-radius:12px; padding:36px; box-shadow:0 2px 12px rgba(0,0,0,.08);">
    <h2 style="color:#198754;">Bienvenue, {{ $user->name }} ! 🎉</h2>
    <p style="color:#444;">Votre compte BookiLand a été créé avec succès.</p>
    <p style="color:#444;">Vous pouvez maintenant rechercher des logements et contacter des propriétaires.</p>
    <a href="{{ url('/') }}" style="display:inline-block; margin-top:20px; background:#198754; color:#fff; padding:12px 28px; border-radius:8px; text-decoration:none; font-weight:bold;">
      Accéder à BookiLand
    </a>
    <p style="color:#aaa; font-size:12px; margin-top:30px;">Si vous n'avez pas créé ce compte, ignorez cet email.</p>
  </div>
</body>
</html>