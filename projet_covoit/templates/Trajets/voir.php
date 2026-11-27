<?= $this->Html->css('voir') ?>
<?= $this->Html->link('← Retour', ['controller' => 'Accueil', 'action' => 'gotomain'], ['class' => 'retour']) ?>

<div class="fiche-trajet">
    <h2><?= h($trip->departure_city) ?> → <?= h($trip->arrival_city) ?></h2>

    <p><strong>Départ :</strong> <?= $trip->departure_time->format('d/m/Y à H:i') ?></p>
    <p><strong>Arrivée :</strong> <?= $trip->arrival_time->format('d/m/Y à H:i') ?></p>
    <p><strong>Conducteur :</strong> <?= h($trip->driver->username) ?></p>
    <p><strong>Places :</strong> <?= max(0, $restantes) ?> restante(s) sur <?= $trip->seats ?></p>

    <?php if ($trip->driver_id == $uid): ?>
        <p>C'est ton trajet.</p>
    <?php elseif ($dejaReserve): ?>
        <p>Tu as déjà réservé ce trajet.</p>
    <?php elseif ($restantes <= 0): ?>
        <p>Ce trajet est complet.</p>
    <?php else: ?>
        <?= $this->Form->create(null, ['url' => ['action' => 'reserver', $trip->id]]) ?>
            <?= $this->Form->control('seats', [
                'label' => 'Nombre de places',
                'type' => 'number',
                'min' => 1,
                'max' => $restantes,
                'value' => 1,
            ]) ?>
            <?= $this->Form->button('Rejoindre ce trajet') ?>
        <?= $this->Form->end() ?>
    <?php endif; ?>
</div>