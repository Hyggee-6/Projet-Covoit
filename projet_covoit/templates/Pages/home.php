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

<?= $this->Html->link(
    'Se connecter avec l\'adresse de l\'Isen',
    ['controller' => 'Users', 'action' => 'login'],
    ['class' => 'btn-login']
) ?>

<p>Seules les adresses @isen-ouest.yncrea.fr sont autorisées</p>