<h2>Mes trajets</h2>

<?php if ($trips->isEmpty()): ?>
    <p>Tu n'as pas encore créé de trajet.</p>
<?php else: ?>
    <table>
        <tr>
            <th>Départ</th>
            <th>Arrivée</th>
            <th>Date de départ</th>
            <th>Places prises</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($trips as $trip): ?>
            <tr>
                <td><?= h($trip->departure_city) ?></td>
                <td><?= h($trip->arrival_city) ?></td>
                <td><?= $trip->departure_time->format('d/m/Y H:i') ?></td>
                <td><?= collection($trip->bookings)->sumOf('seats') ?> / <?= $trip->seats ?></td>
                <td>
                    <?= $this->Html->link('Modifier', ['action' => 'modifier', $trip->id]) ?>
                    <?= $this->Form->postLink('Supprimer', ['action' => 'supprimer', $trip->id], [
                        'confirm' => 'Supprimer ce trajet ?',
                    ]) ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>