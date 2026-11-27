<h1>Vérification</h1>
<p>Un code a été envoyé à ton adresse ISEN.</p>

<?= $this->Flash->render() ?>
<?php//ouvre le formulaire et envoie les données à la fonction validateCode?>
<?= $this->Form->create(null, [
    'url' => '/connexion/valider-code',
    'type' => 'post'
]) ?>
    <?= $this->Form->control('otp', ['label' => 'Code à 6 chiffres', 'maxlength' => 6]) ?>
    <?= $this->Form->button('Valider') ?>
<?= $this->Form->end() ?>