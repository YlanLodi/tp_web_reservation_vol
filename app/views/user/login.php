<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="https://cdn.tailwindcss.com"></script>
        <title>Login</title>
    </head>
    <body class="bg-[url('bg2.jpg')] bg-cover bg-fixed bg-center bg-no-repeat min-h-screen flex flex-col">
        <?php require_once __DIR__ . '/../partial/navbar.php'; ?>

        <div class="flex items-center justify-center p-4">
        
        <div class="bg-white bg-opacity-80 rounded-xl shadow-2xl w-full max-w-md p-8">
            
            <h2 class="text-3xl font-bold text-center mb-6">Connexion</h2>
            
            <?php if (isset($error)): ?>
                <div class="bg-red-100 border-red-500 text-red p-4 mb-6" role="alert">
                    <p><?= $error ?></p>
                </div>
            <?php endif; ?>

            <form action="/login-submit" method="POST" class="space-y-4">
                
                <div>
                    <label for="email" class="block text-sm font-medium mb-1">Adresse Email</label>
                    <input type="email" name="email" id="email" required 
                        class="w-full px-4 py-2 bg-gray-100 border border-gray-300 rounded-lg"
                        placeholder="exemple@email.com">
                </div>
                
                <div>
                    <label for="password" class="block text-sm font-medium mb-1">Mot de passe</label>
                    <input type="password" name="password" id="password" required 
                        class="w-full px-4 py-2 bg-gray-100 border border-gray-300 rounded-lg"
                        placeholder="***********">
                </div>
                
                <div>
                    <button type="submit" 
                        class="w-full flex justify-center bg-[#221cd4] text-white font-semibold py-3 px-4 rounded-lg">
                        Se connecter
                    </button>
                </div>

            </form>

            <!-- Petit lien optionnel en bas -->
            <p class="mt-6 text-center text-sm text-gray-500">
                Pas de compte ? 
                <a href="/register_bd" class="font-semibold text-[#221cd4]">S'inscrire</a>
            </p>
        </div>
        </div>  
    </body>
</html>