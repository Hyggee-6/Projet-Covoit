<div class="trajet-page">
    <h2>Créer un trajet</h2>

    <?= $this->Form->create($trip) ?>
        <div class="trajet-card">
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
            <!-- récupère l'heure actuelle pour la date de départ -->
            <?= $this->Form->control('departure_time', [
                'label' => 'Date et heure de départ', 
                'type' => 'datetime-local',
                'min' => date('Y-m-d\TH:i')
            ]) ?>
            
            <?= $this->Form->control('arrival_time', [
                'label' => 'Date et heure d\'arrivée', 
                'type' => 'datetime-local'
            ]) ?>
            
            <?= $this->Form->control('seats', [
                'label' => 'Places disponibles', 
                'type' => 'number', 
                'min' => 1, 
                'max' => 8, 
                'placeholder' => '1 à 6'
            ]) ?>
        </div>
        <div class="trajet-actions">
            <?= $this->Form->button('Publier le trajet') ?>
        </div>
    <?= $this->Form->end() ?>
</div>