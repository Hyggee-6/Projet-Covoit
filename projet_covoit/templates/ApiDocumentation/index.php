<?php
/** @var \App\View\AppView $this */
$this->assign('title', 'Documentation de l’API');
$this->Html->css('api-doc', ['block' => true]);
$this->Html->script('api-doc', ['block' => true, 'defer' => true]);

$trip = [
    'id' => 1, 'departure_city' => 'Nantes', 'arrival_city' => 'Carquefou',
    'departure_time' => '2026-12-01T08:00:00+00:00', 'arrival_time' => '2026-12-01T08:30:00+00:00',
    'seats' => 3,
];
$booking = ['id' => 2, 'trip_id' => 1, 'seats' => 1, 'status' => 'confirmed', 'trip' => $trip];
$routes = [
    ['Profil connecté', '/api/me.json', false, ['id' => 1, 'username' => 'etudiant', 'email' => 'etudiant@isen-ouest.yncrea.fr', 'email_verified' => true]],
    ['Mes trajets', '/api/trips/mine.json', false, [$trip]],
    ['Détail de mon trajet', '/api/trips/mine/{id}.json', true, $trip],
    ['Mes réservations', '/api/bookings/mine.json', false, [$booking]],
    ['Détail de ma réservation', '/api/bookings/mine/{id}.json', true, $booking],
];
?>
<main class="api-doc">
    <h1>Documentation de l’API Covoit’ISEN</h1>
    <p>API JSON en lecture seule. Les cinq routes utilisent la session de connexion CakePHP.
        <?= $this->Html->link('Se connecter', ['controller' => 'Connexion', 'action' => 'home']) ?>.</p>
    <p>Une liste vide renvoie <code>{"data":[],"error":null}</code>. Les dates sont au format ISO 8601.
        Le champ <code>seats</code> d’un trajet représente sa capacité totale, pas les places restantes.</p>
    <p>Les exemples sont fictifs. Le statut des réservations est transmis tel qu’il est enregistré dans la base.</p>
    <?php foreach ($routes as [$title, $path, $hasId, $example]) : ?>
        <section class="api-endpoint" data-endpoint="<?= h($this->Url->build(str_replace('{id}', '__ID__', $path))) ?>">
            <h2><?= h($title) ?></h2>
            <p><strong>GET</strong> <code><?= h($path) ?></code></p>
            <p>Paramètres : <?= $hasId ? 'id (entier strictement positif, dans le chemin)' : 'aucun' ?>.</p>
            <p>Statuts : 200 (succès), 401 (session absente ou invalide)<?= $hasId ? ', 404 (ressource absente ou appartenant à un autre utilisateur)' : '' ?>.
                Une erreur serveur imprévue peut produire un 500.</p>
            <details><summary>Exemple de réponse 200</summary>
                <pre><?= h(json_encode(['data' => $example, 'error' => null], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?></pre>
            </details>
            <?php if ($hasId) : ?>
                <label>Identifiant <input class="api-id" type="number" min="1" step="1" value="1"></label>
            <?php endif; ?>
            <button type="button" class="api-test">Tester la route</button>
            <p class="api-status" role="status" aria-live="polite"></p>
            <pre class="api-output" hidden></pre>
        </section>
    <?php endforeach; ?>
    <h2>Format des erreurs applicatives</h2>
    <pre><?= h(json_encode(['data' => null, 'error' => ['code' => 'UNAUTHENTICATED', 'message' => 'Connectez-vous pour accéder à cette ressource.']], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) ?></pre>
    <p>Les erreurs de routage, de méthode HTTP ou de middleware peuvent utiliser le format d’erreur standard de CakePHP.</p>
</main>
