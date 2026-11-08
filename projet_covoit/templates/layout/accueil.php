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
            <?= $this->Html->link("Covoit'ISEN",
                ['controller' => 'Accueil', 'action' => 'gotomain'],
                ['class' => 'logo']) ?>

            <?= $this->Html->link('+ Créer un trajet',
                ['controller' => 'Trajets', 'action' => 'creer'],
                ['class' => 'btn-trajet']) ?>
        </div>

        <div class="profil">
            <span class="profil-icone">LOGO PROFIL</span>
            <div class="profil-menu">
                <span class="profil-email"><?= h($this->request->getSession()->read('Auth.email')) ?></span>
                <?= $this->Html->link('Mon profil', ['controller' => 'Accueil', 'action' => 'gotomain']) ?>
                <?= $this->Form->postLink('Déconnexion', ['controller' => 'Accueil', 'action' => 'logout']) ?>
            </div>
        </div>
    </header>

    <main>
        <?= $this->Flash->render() ?>
        <?= $this->fetch('content') ?>
    </main>
</body>
</html>