<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Covoit'ISEN</title>
    <?= $this->Html->css('style') ?>
</head>
<body>
    <header class="bandeau">
        <h1>Covoit'ISEN</h1>
        <span>Connecté : <?= h($this->request->getSession()->read('Auth.email')) ?></span>
    </header>

    <main>
        <?= $this->Flash->render() ?>
        <?= $this->fetch('content') ?>
    </main>
</body>
</html>