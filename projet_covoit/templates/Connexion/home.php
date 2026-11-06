<?php
/**
 * @var \App\View\AppView $this
 */

echo $this->Html->css('style');
echo $this->Html->script('app');
?>

<h1>Covoit'ISEN</h1>
<p>Appli réservée aux membres de l'ISEN</p>
<p>Connecte-toi avec ton compte outlook Isen pour accéder à l'app.</p>

<button id="openModalBtn" class="btn-login">Se connecter avec l'adresse de L'Isen</button>

<p>Seules les adresses @isen-ouest.yncrea.fr sont autorisées</p>

<div id="loginModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Connexion</h2>
        
        <?= $this->Form->create(null, ['url' => ['controller' => 'Users', 'action' => 'login']]) ?>
            <?= $this->Form->control('email', [
                'label' => 'Adresse email',
                'type' => 'email',
                'placeholder' => 'votre.nom@isen-ouest.yncrea.fr',
                'required' => true,
                'class' => 'modal-input'
            ]) ?>
            <?= $this->Form->control('password', [
                'label' => 'Mot de passe',
                'type' => 'password',
                'required' => true,
                'class' => 'modal-input'
            ]) ?>
            <?= $this->Form->button('Se connecter', ['class' => 'btn-login']) ?>
        <?= $this->Form->end() ?>
    </div>
</div>