<div class="bg-[#0400ff] bg-opacity-10 flex content-center items-center justify-around ">
    <img class="h-16 w-auto" src="logo.png" alt="logo compagnie">
    <div class=" pt-[3vh] pb-[3vh] flex direction-column gap-5">
        <div><a class="hover:text-white" href="/">Accueil</a></div>
        <div><a class="hover:text-white" href="/vols">vols</a></div>
        </div>
    <?php if (!isset($_SESSION['user_id'])): ?>
            <a href="/login">
        <?php else: ?>
            
            <a href="/profil">
        <?php endif; ?>
        <img class="hover:scale-110 hover:cursor-pointer h-6 w-auto" src="icons/person.svg">
    </a>
</div>