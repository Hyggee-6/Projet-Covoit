<?php
/**
 * @var \App\View\AppView $this
 */

echo $this->Html->css('style');
echo $this->Html->script('app');
?>

<h1>Covoit'ISEN</h1>
<p>Appli réservée aux membres de l'ISEN</p>
<p>Connecte-toi avec ton compte outlook Isen pour accéder à l'app. Cela envoie un code de vérification à ton adresse e-mail qu'il faudra entrer pour valider ton compte.</p>

<?= $this->Form->create(null, ['url' => ['controller' => 'Connexion', 'action' => 'sendCode']]) ?>
    
    <?php 
        echo $this->Form->control('email', [
            'label' => 'Adresse e-mail ISEN',
            'required' => true,
            'placeholder' => 'prenom.nom@isen-ouest.yncrea.fr'
        ]);
    ?>

    <?= $this->Form->button('Recevoir mon code de connexion', ['class' => 'btn-login']) ?>

<?= $this->Form->end() ?>

<p>Seules les adresses @isen-ouest.yncrea.fr sont autorisées</p>