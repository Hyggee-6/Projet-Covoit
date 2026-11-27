<?= $this->Html->css('trajet') ?>

<div class="mes-trajets">
    <h2>Mes trajets</h2>

    <div class="deux-colonnes">

        <section class="colonne">
            <h3>Trajets que j'ai créés</h3>

            <?php if ($mesTrajets->isEmpty()): ?>
                <p>Tu n'as pas encore créé de trajet.</p>
            <?php endif; ?>

            <?php foreach ($mesTrajets as $trip): ?>
                <div class="carte">
                    <p class="carte-titre">
                        <?= $this->Html->link(
                            $trip->departure_city . ' → ' . $trip->arrival_city,
                            ['action' => 'voir', $trip->id]
                        ) ?>
                    </p>
                    <p><?= $trip->departure_time->format('d/m/Y H:i') ?></p>
                    <p>Places prises : <?= collection($trip->bookings)->sumOf('seats') ?> / <?= $trip->seats ?></p>
                    <div class="carte-actions">
                        <?= $this->Html->link('Modifier', ['action' => 'modifier', $trip->id]) ?>
                        <?= $this->Form->postLink('Supprimer', ['action' => 'supprimer', $trip->id], [
                            'confirm' => 'Supprimer ce trajet ?',
                        ]) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </section>

        <section class="colonne">
            <h3>Trajets que j'ai réservés</h3>

            <?php if ($mesReservations->isEmpty()): ?>
                <p>Tu n'as réservé aucun trajet.</p>
            <?php endif; ?>

            <?php foreach ($mesReservations as $reservation): ?>
                <div class="carte">
                    <p class="carte-titre">
                        <?= $this->Html->link(
                            $reservation->trip->departure_city . ' → ' . $reservation->trip->arrival_city,
                            ['action' => 'voir', $reservation->trip->id]
                        ) ?>
                    </p>
                    <p><?= $reservation->trip->departure_time->format('d/m/Y H:i') ?></p>
                    <p>Conducteur : <?= h($reservation->trip->driver->username) ?></p>
                    <p>Mes places : <?= $reservation->seats ?></p>
                    <div class="carte-actions">
                        <?= $this->Form->postLink('Annuler ma réservation', ['action' => 'annuler', $reservation->id], [
                            'confirm' => 'Annuler cette réservation ?',
                        ]) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </section>

    </div>
</div>