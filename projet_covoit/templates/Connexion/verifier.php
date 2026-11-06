<?php
/**
 * @var \App\View\AppView $this
 */
?>

<div class="connexion-container">
    <h1>Vérification de votre compte</h1>
    <p>Un code de vérification a été envoyé à votre adresse e-mail ISEN. Entrez-le ci-dessous pour vous connecter :</p>

    <?= $this->Form->create(null, ['url' => ['controller' => 'Connexion', 'action' => 'validateCode']]) ?>
        
        <?php 
            echo $this->Form->control('otp', [
                'label' => 'Code OTP (6 chiffres)',
                'required' => true,
                'placeholder' => '123456',
                'maxlength' => 6
            ]);
        ?>

        <?= $this->Form->button('Valider le code', ['class' => 'btn-login']) ?>

    <?= $this->Form->end() ?>
</div>