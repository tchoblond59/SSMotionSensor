# SSMotionSensor

Le type `tchoblond59/ssmotionsensor:motion` fournit le widget `presence`. [MotionSensor](src/MotionSensor.php) lit V_TRIPPED, commande SET de type 16. La valeur 1 signifie une présence détectée et 0 une absence de mouvement. Une mesure absente ou invalide reste inconnue.

La roue dentée ouvre `/widget/ssmotion/infos/{id}` avec le numéro du widget. Cette page compte par jour les trames de détection de la dernière semaine. Plusieurs trames à 1 peuvent correspondre au même passage. La batterie se lit séparément au niveau du nœud, enfant 255, commande 3 et type 0.

## Installation et compatibilité

Utiliser LaraHome avec le registre natif, Laravel 13 et [larahome/contracts ^0.2](https://github.com/tchoblond59/LaraHome-Contracts/tree/v0.2.0). Une fois le paquet installé par Composer, appliquer les migrations puis lancer `php artisan larahome:plugins:discover`. Activer le plugin dans **Plugins** et ajouter le capteur au tableau. Le registre utilise le type stable stocké dans `sensors.device_type`.

Le widget lit `sensor_states` et ne propose aucune commande. Les statistiques utilisent `messages`. Les événements PHP restent internes. Les tableaux sont rafraîchis via les canaux privés de LaraHome.

## Tests

Depuis le dépôt du plugin, exécuter `bash tools/test` après installation des dépendances de LaraHome et construction de son image Docker PHP 8.5. Le script utilise SQLite en mémoire et recherche LaraHome dans le dossier voisin. La variable `LARAHOME_PATH` permet de préciser un autre emplacement.


## Version 1.1

Installer depuis le verrou Composer de [LaraHome](https://github.com/tchoblond59/LaraHome) avec Laravel 13 et `larahome/contracts ^0.2`. Sauvegarder la base avant la migration. Pour tester ce dépôt, définir `LARAHOME_PATH` vers la racine de l’hôte installé et lancer `php "$LARAHOME_PATH/vendor/bin/phpunit" -c phpunit.xml` avec PHP 8.5. Le bootstrap donne priorité aux classes de ce dépôt.
