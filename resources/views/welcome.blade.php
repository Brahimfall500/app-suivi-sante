<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Application CRUD</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body class="centered-body">
    <header>
        <h1>Bienvenue sur Mon Application CRUD</h1>
        <nav>
            <ul>
                <li><a href="{{ route('produits.index') }}">Gérer les Produits</a></li>
                <li><a href="{{ route('login') }}">Se Connecter</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <p>Cette application vous permet de gérer vos produits facilement.</p>
    </main>

    <footer>
        <p>&copy; 2025 Mon Application CRUD. Tous droits réservés.</p>
    </footer>
    
</body>
</html>