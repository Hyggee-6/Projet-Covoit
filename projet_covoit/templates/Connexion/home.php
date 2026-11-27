<?= $this->Html->css('home') ?>

<h1>Covoit'ISEN</h1>
<small>Appli réservée aux membres de l'ISEN</small>

<p>Entre ton adresse e-mail Outlook ISEN pour recevoir ton code de connexion.</p>

<?= $this->Flash->render() ?>
<?php // ouvre le formulaire et envoie les données à la fonction sendCode ?>
<?= $this->Form->create(null, [
    'url' => '/connexion/envoyer-code',
    'type' => 'post'
]) ?>
    <?= $this->Form->control('email', [
        'label' => 'Adresse e-mail ISEN',
        'placeholder' => 'prenom.nom@isen-ouest.yncrea.fr',
    ]) ?>
    <?= $this->Form->button('Recevoir mon code') ?>
<?= $this->Form->end() ?>

<small>Seules les adresses @isen-ouest.yncrea.fr sont autorisées.</small>