<?= $this->Html->css('recherche') ?> 
<div class="recherche">
<h2>Rechercher un trajet</h2>

<?php?>
<?= $this->Form->create(null, ['type' => 'get']) ?>
    <?= $this->Form->control('depart', [
        'label' => 'Lieu de départ',
        'required' => false,
        'placeholder' => 'ex : Nantes',
        'pattern' => '[a-z \-]*',
        'title' => 'Minuscules et sans accent (ex : Saint-Malo)',
    ]) ?>
    <?= $this->Form->control('arrivee', [
        'label' => 'Lieu d\'arrivée',
        'required' => false,
        'placeholder' => 'ex : Rennes',
        'pattern' => '[a-z \-]*',
        'title' => 'Minuscules et sans accent (ex : Saint-Malo)',
    ]) ?>
    <small>Écris les villes en minuscules et sans accent.</small>
    <?= $this->Form->control('heure', ['label' => 'Départ à partir de', 'type' => 'datetime-local', 'required' => false]) ?>
    <?= $this->Form->button('Rechercher') ?>
<?= $this->Form->end() ?>

<?php foreach ($trips as $trip): ?>
    <p>
        <?= $this->Html->link(
            $trip->departure_city . ' → ' . $trip->arrival_city,
            ['controller' => 'Trajets', 'action' => 'voir', $trip->id]
        ) ?>
        le <?= $trip->departure_time->format('d/m/Y H:i') ?>
        (<?= $trip->seats ?> places)
    </p>
<?php endforeach; ?>
</div>