<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Home</title>
</head>
<body class="bg-[url('bg2.jpg')] bg-cover bg-fixed bg-center bg-no-repeat min-h-screen flex flex-col">
    <?php require  (__DIR__."/../partial/navbar.php"); ?> <!-- './partial/navbar.php' ne fonctionne pas-->
    <div class="flex flex-col items-center content-center">
        <div class="flex flex-col items-center w-[60%] bg-white bg-opacity-80 rounded-xl shadow-2xl pb-[1em]">
            <?php if (isset($vols) && count($vols) > 0): ?>
                <?php foreach ($vols as $vol): ?>
                    <?php 
                        $depart = new DateTime($vol['date_vol']);
                        $arrivee = new DateTime($vol['date_arrivee']);
                    ?>
                    <div class="w-[90%] bg-[#ebecf0] border border-[#221cd4] border-solid rounded-md mt-[1em] pt-2 pb-2 pr-4 pl-4">
                        <div class="text-lg">
                            vol <?= $vol['code_vol'] ?> 
                        </div>
                        <div class="font-bold">
                            <?= strtoupper($vol['ville_dpt'])?> -> 
                            <?= strtoupper($vol['ville_arv'])?>
                        </div>
                        <div class="font-bold text-stone-400">
                            <?= strtoupper($vol['pays_dpt'])?> -> 
                            <?= strtoupper($vol['pays_arv'])?>
                        </div>
                        <div class="flex justify-evenly rounded-lg p-2 m-1 bg-gray-200">
                            <div>
                                <b>Départ</b>
                                <div><?= $depart->format('H:i') ?></div>
                                <div><?= $depart->format('d/m/Y') ?></div>
                                <div><?= $vol['lib_dpt'] ?> (<?= $vol['aeroport_dpt'] ?>)</div>
                            </div>
                            <div>
                                <b>Arrivée</b>
                                <div><?= $arrivee->format('H:i') ?></div>
                                <div><?= $arrivee->format('d/m/Y') ?></div>
                                <div><?= $vol['lib_arv'] ?> (<?= $vol['aeroport_arv'] ?>)</div>
                            </div>
                        </div>
                        <div class="flex justify-between items-center">
                            <div>
                                A partir de : <br>
                                <?= $vol['prix']?> €
                            </div>
                            <?php if($volsReserve && in_array($vol["code_vol"], $volsReserve)): ?>
                                <button disabled class="bg-gray-500 text-white border-solid rounded-md p-2 cursor-not-allowed">
                                    Réservé
                                </button>
                            <?php else: ?>
                                <form action="/reserver" method="POST">
                                    <input name="code_vol" value="<?= $vol['code_vol'] ?>" hidden>   
                                    <button type="submit" class="bg-[#221cd4] hover:scale-105 text-white border-solid rounded-md p-2">
                                        Acheter
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                    <br>


                <?php endforeach; ?>
            <?php endif; ?>
            <?php if ((!isset($vols) || count($vols) <= 0)): ?>
                <div>Aucun vol disponible</div>
            <?php endif; ?> 
        </div>
    </div>
</body>
</html> 