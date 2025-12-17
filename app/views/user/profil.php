<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil Rianayr</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[url('bg2.jpg')] bg-cover bg-fixed bg-center bg-no-repeat min-h-screen flex flex-col">
    <?php require_once __DIR__ . '/../partial/navbar.php'; ?>

    <div class="flex items-center justify-center p-4">
        
        <div class="bg-white rounded-xl w-full max-w-lg bg-opacity-85">
            <div class="bg-[#221cd4] p-6 text-center">
                <h2 class="text-2xl font-bold text-white">Mon Espace personnel</h2>
            </div>

            <div class="p-8">
                
                <div>
                    <label class="block text-xs font-bold text-gray-400">Nom complet</label>
                    <p class="text-xl font-medium text-gray-800 mt-1">
                        <?= htmlspecialchars($user['nom']) ?> 
                        <?= htmlspecialchars($user['pnom']) ?>
                    </p>
                </div>

                <div >
                    <label class="block text-xs pt-2 font-bold text-gray-400">Adresse Email</label>
                    <p class="text-xl font-medium text-gray-800 mt-1">
                        <?= htmlspecialchars($user['email']) ?>
                    </p>
                </div>

                <div class="pt-4 flex flex-col gap-3">
                    <a href="/logout" class="w-full text-center bg-red-50 hover:bg-red-100 text-red-600 py-3 px-4 rounded-lg">
                        Se déconnecter
                    </a>
                    
                    <a href="/" class="text-center hover:text-[#221cd4] text-sm">
                        Retour à l'accueil
                    </a>
                </div>
            </div>
            <div class="w-full">
                <div class="flex flex-row border-b border-gray-200 px-2">
                    <div class="grow">
                        <button class="pb-3 w-full" 
                            id="tab-avenir-btn" onclick="switchTab('avenir')" >
                            Vols à venir
                        </button>
                    </div>
                    <div class="grow">
                        <button class="pb-3 w-full"
                            id="tab-histo-btn" onclick="switchTab('histo')">
                            Historique
                        </button>
                    </div>
                </div>

                <div id="view-avenir" class="p-2">
                    <?php if (empty($volsAvenir)): ?>
                        <div class="bg-white p-10 rounded-xl shadow text-center">
                            <h3 class="text-xl font-bold text-gray-700 mb-2">Aucun voyage prévu</h3>
                            <a href="/vols" class="text-[#0400ff] font-semibold hover:underline">Réserver un vol maintenant</a>
                        </div>
                    <?php else: ?>
                        <div>
                            <?php foreach ($volsAvenir as $vol): ?>
                                <?php 
                                    $depart = new DateTime($vol['date_vol']);
                                    $arrivee = new DateTime($vol['date_arrivee']);
                                ?>
                                <div class="w-full px-2 bg-[#ebecf0] border border-[#221cd4] border-solid rounded-md">
                                    <div class="text-lg">
                                        vol <?= $vol['code_vol'] ?> - siège <?=$vol['num_place']?>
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
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div id="view-histo" class="hidden p-2">
                    <?php if (empty($volsHistorique)): ?>
                        <div class="bg-white p-10 rounded-xl shadow text-center">
                            <h3 class="text-xl font-bold text-gray-700 mb-2">Aucun historique de vol</h3>
                        </div>
                    <?php else: ?>
                        <div>
                            <?php foreach ($volsHistorique as $vol): ?>
                                <?php 
                                    $depart = new DateTime($vol['date_vol']);
                                    $arrivee = new DateTime($vol['date_arrivee']);
                                ?>
                                <div class="w-full px-2 bg-[#ebecf0] border border-[#221cd4] border-solid rounded-md">
                                    <div class="text-lg">
                                        vol <?= $vol['code_vol'] ?> - siège <?=$vol['num_place']?>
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
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    

</body>
</html>

<script>
    function switchTab(tabName) {
        const viewAvenir = document.getElementById('view-avenir');
        const viewHisto = document.getElementById('view-histo');
        const btnAvenir = document.getElementById('tab-avenir-btn');
        const btnHisto = document.getElementById('tab-histo-btn');

        if (tabName === 'avenir') {
            viewAvenir.classList.remove('hidden');
            viewHisto.classList.add('hidden');
            btnAvenir.classList.add('text-[#0400ff]');
            btnAvenir.classList.remove('text-gray-400');
            btnHisto.classList.add('text-gray-400');
            btnHisto.classList.remove('text-[#0400ff]');
        } else {
            viewAvenir.classList.add('hidden');
            viewHisto.classList.remove('hidden');
            btnHisto.classList.add('text-[#0400ff]');
            btnHisto.classList.remove('text-gray-400');
            btnAvenir.classList.add('text-gray-400');
            btnAvenir.classList.remove('text-[#0400ff]');
        }
    }
</script>