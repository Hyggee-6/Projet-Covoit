<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Covoit'ISEN</title>
    <?= $this->Html->css('accueil') ?>
</head>
<body>
    <header class="bandeau">
        <div class="bandeau-gauche">
            <?php//lien vers la page d'accueil?>
            <?= $this->Html->link("Covoit'ISEN",
                ['controller' => 'Accueil', 'action' => 'gotomain'],
                ['class' => 'logo']) ?>
            <?php//lien vers la page de création de trajet?>
            <?= $this->Html->link('Créer un trajet',
                ['controller' => 'Trajets', 'action' => 'creer'],
                ['class' => 'btn-trajet']) ?>
        </div>
        <?php//icône du compte et menu déroulant?>
        <div class="profil">
            <span class="profil-icone" tabindex="0" role="button" aria-haspopup="true" aria-label="Menu du compte">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="8" r="4"/>
                    <path d="M4 21c0-4.4 3.6-8 8-8s8 3.6 8 8"/>
                </svg>
            </span>
            <div class="profil-menu">
                <?php//affiche l'email de l'utilisateur connecté?>
                <span class="profil-email"><?= h($this->request->getSession()->read('Auth.email')) ?></span>
                <?php//liens vers mes trajets et la déconnexion?>
                <?= $this->Html->link('Mes trajets', ['controller' => 'Trajets', 'action' => 'mesTrajets']) ?>
                <?= $this->Form->postLink('Déconnexion', ['controller' => 'Accueil', 'action' => 'logout']) ?>
            </div>
        </div>
    </header>

    <main>
        <?= $this->Flash->render() ?>
        <?php//affiche le contenu de la page?>
        <?= $this->fetch('content') ?>
    </main>
</body>
</html>