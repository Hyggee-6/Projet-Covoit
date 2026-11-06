<?php
/**
 * @var \App\View\AppView $this
 */

echo $this->Html->css('style');
echo $this->Html->script('app');
?>

<div class="connexion-container">
    <h1>Covoit'ISEN</h1>
    <p>Appli réservée aux membres de l'ISEN</p>
    <p>Connecte-toi avec ton compte Outlook ISEN pour accéder à l'application. Un code de vérification sera envoyé à ton adresse e-mail pour valider ta connexion.</p>

    <?= $this->Flash->render() ?>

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

    <p class="info-text">Seules les adresses @isen-ouest.yncrea.fr sont autorisées.</p>
</div>