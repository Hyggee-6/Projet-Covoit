<?= $this->Html->css('style') ?>

<h1>Covoit'ISEN</h1>
<p>Entre ton adresse ISEN pour recevoir un code de connexion.</p>

<?= $this->Flash->render() ?>

<?= $this->Form->create(null, ['url' => ['action' => 'sendCode']]) ?>
    <?= $this->Form->control('email', [
        'label' => 'Adresse e-mail ISEN',
        'placeholder' => 'prenom.nom@isen-ouest.yncrea.fr',
    ]) ?>
    <?= $this->Form->button('Recevoir mon code') ?>
<?= $this->Form->end() ?>