<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Home</title>
</head>
<body class="bg-gray-200 min-h-screen flex flex-col">
    <?php require("partial/navbar.php"); ?> <!-- './partial/navbar.php' ne fonctionne pas-->
    <div class="bg-[url('newplane.jpg')] bg-cover bg-fixed bg-center bg-no-repeat w-full h-96 content-center">
        <div class="text-3xl font-semibold lg:ml-[10%]">Bienvenue à bord de l'expérience <span class="font-bold">RianAyr</span></div>
    </div>
    <div class="p-2 pl-5 font-semibold ">
        Accedez à la liste des vols disponibles ici : <a href="/vols" class="text-[#221cd4] hover:text-black">liste des vols</a>
    </div>
</body>
</html>