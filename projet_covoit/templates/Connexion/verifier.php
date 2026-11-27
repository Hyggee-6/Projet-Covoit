
<?= $this->Html->css('home') ?>

<h1>Vérification</h1>
<small>Covoit'ISEN</small>

<p>Un code a été envoyé à ton adresse e-mail Outlook ISEN.</p>

<?= $this->Flash->render() ?>

<?php // Ouvre le formulaire et envoie les données à la fonction validateCode ?>
<?= $this->Form->create(null, [
    'url' => '/connexion/valider-code',
    'type' => 'post'
]) ?>
    <?= $this->Form->control('otp', [
        'label' => 'Code à 6 chiffres',
        'maxlength' => 6
    ]) ?>
    <?= $this->Form->button('Valider') ?>
<?= $this->Form->end() ?>
