<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="https://cdn.tailwindcss.com"></script>
        <title>Register</title>
    </head>
    <body class="bg-[url('bg2.jpg')] bg-cover bg-fixed bg-center bg-no-repeat min-h-screen flex flex-col">

    <div class="flex items-center justify-center p-4">
        <div class="bg-white bg-opacity-80 rounded-xl shadow-2xl w-full max-w-lg p-8">

            <h2 class="text-3xl font-bold text-center mb-6">Inscription</h2>

            <?php if (isset($error)): ?>
                <div class="bg-red-200 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <form action="/register-bd" method="POST" class="space-y-4">

                <div>
                    <label class="text-sm font-medium">Nom</label>
                    <input type="text" name="nom" required class="w-full px-4 py-2 bg-gray-200 border rounded-lg">
                </div>

                <div>
                    <label class="text-sm font-medium">Prénom</label>
                    <input type="text" name="pnom" required class="w-full px-4 py-2 bg-gray-200 border rounded-lg">
                </div>

                <div>
                    <label class="text-sm font-medium">Adresse</label>
                    <input type="text" name="ad" required class="w-full px-4 py-2 bg-gray-200 border rounded-lg">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium">Code postal</label>
                        <input type="text" name="cp" required class="w-full px-4 py-2 bg-gray-200 border rounded-lg" size="4">
                    </div>

                    <div>
                        <label class="text-sm font-medium">Ville</label>
                        <input type="text" name="ville" required class="w-full px-4 py-2 bg-gray-200 border rounded-lg">
                    </div>
                </div>

                <div>
                    <label class="text-sm font-medium">Téléphone</label>
                    <input type="text" name="tel" required class="w-full px-4 py-2 bg-gray-200 border rounded-lg" size="10">
                </div>

                <div>
                    <label class="text-sm font-medium">Email</label>
                    <input type="email" name="email" required class="w-full px-4 py-2 bg-gray-200 border rounded-lg">
                </div>

                <div>
                    <label class="text-sm font-medium">Mot de passe</label>
                    <input type="password" name="password" required class="w-full px-4 py-2 bg-gray-200 border rounded-lg">
                </div>

                <button type="submit" class="w-full bg-[#221cd4] text-white font-semibold py-3 rounded-lg">
                    S'inscrire
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-gray-500">
                Déjà un compte ?
                <a href="/login" class="font-semibold text-[#221cd4]">Se connecter</a>
            </p>
        </div>
    </div>

    </body>
</html>
