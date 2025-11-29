<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f2f4f7;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-box {
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.1);
            width: 350px;
        }

        .login-box h3 {
            text-align: center;
            margin-bottom: 25px;
            font-weight: 600;
        }

        .btn-custom {
            width: 100%;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="login-box">
        <h3>Connexion</h3>

        <form method="post" action="userController">
            <!-- Email -->
            <div class="mb-3">
                <label class="form-label">Adresse email</label>
                <input type="email"  name="email" class="form-control" placeholder="Entrez votre email" required>
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label class="form-label">Mot de passe</label>
                <input type="password" name="password" class="form-control" placeholder="Entrez votre mot de passe" required>
            </div>

          <button type="submit" name="btnlogin" class="btn btn-primary">Se connecter</button>

        </form>
    </div>

</body>
</html>
