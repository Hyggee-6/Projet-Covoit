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
        <?php//lien vers le profil et le menu déroulant?>
        <div class="profil">
            <span class="profil-icone">LOGO PROFIL</span>
            <div class="profil-menu">
                <?php//affiche l'email de l'utilisateur connecté?>
                <span class="profil-email"><?= h($this->request->getSession()->read('Auth.email')) ?></span>
                <?php//lien vers le profil et la déconnexion?>
                <?= $this->Html->link('Mon profil', ['controller' => 'Accueil', 'action' => 'profil']) ?>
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