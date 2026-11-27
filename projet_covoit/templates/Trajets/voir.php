<!-- On charge le CSS de la page et le bouton retour vers l'accueil -->
    <?= $this->Html->css('voir') ?>
    <?= $this->Html->link('← Retour', ['controller' => 'Accueil', 'action' => 'gotomain'], ['class' => 'retour']) ?>

    <div class="fiche-trajet">
        <!-- Affichage des infos de base du trajet -->
        <h2><?= h($trip->departure_city) ?> → <?= h($trip->arrival_city) ?></h2>
        <p><strong>Départ :</strong> <?= $trip->departure_time->format('d/m/Y à H:i') ?></p>
        <p><strong>Arrivée :</strong> <?= $trip->arrival_time->format('d/m/Y à H:i') ?></p>
        <p><strong>Conducteur :</strong> <?= h($trip->driver->username) ?></p>
        <!-- Evite les places négatives -->
        <p><strong>Places :</strong> <?= max(0, $restantes) ?> restante(s) sur <?= $trip->seats ?></p>

        <?php if ($trip->driver_id == $uid): ?>
            <p>C'est ton trajet.</p> <!-- ON peut pas réserver son propre trajet -->
        <?php elseif ($dejaReserve): ?>
            <p>Tu as déjà réservé ce trajet.</p> <!-- Il a déjà pris sa place -->
        <?php elseif ($restantes <= 0): ?>
            <p>Ce trajet est complet.</p> <!-- Plus de place dispo -->
        <?php else: ?>
            <!-- Sinon c'est bon, on lui affiche le formulaire pour réserver -->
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