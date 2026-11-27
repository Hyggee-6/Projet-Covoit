<h2>Créer un trajet</h2>

<?= $this->Form->create($trip) ?>
    <?= $this->Form->control('departure_city', [
        'label' => 'Ville de départ',
        'placeholder' => 'ex : nantes',
        'pattern' => '[a-z \-]+',
        'title' => 'Minuscules et sans accent (ex : saint-malo)',
    ]) ?>
    <?= $this->Form->control('arrival_city', [
        'label' => 'Ville d\'arrivée',
        'placeholder' => 'ex : rennes',
        'pattern' => '[a-z \-]+',
        'title' => 'Minuscules et sans accent (ex : saint-malo)',
    ]) ?>
    <small>Écris les villes en minuscules et sans accent.</small>
    <?= $this->Form->control('departure_time', ['label' => 'Date et heure de départ', 'type' => 'datetime-local']) ?>
    <?= $this->Form->control('arrival_time', ['label' => 'Date et heure d\'arrivée', 'type' => 'datetime-local']) ?>
    <?= $this->Form->control('seats', ['label' => 'Places disponibles', 'type' => 'number', 'min' => 1, 'max' => 8]) ?>
    <?= $this->Form->button('Publier le trajet') ?>
<?= $this->Form->end() ?>