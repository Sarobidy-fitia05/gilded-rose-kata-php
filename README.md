# Gilded Rose – version PHP refactorée

Transposition en PHP de la version Java refactorée du kata Gilded Rose
(dépôt `hei-ryan/gilded-rose-kata-java`), en appliquant les six principes de code propre.

## Lancer les tests

```bash
composer install
vendor/bin/phpunit
```

Pour regénérer le golden master (uniquement si le changement de comportement est voulu) :

```bash
GOLDEN_UPDATE=1 vendor/bin/phpunit --filter GoldenMasterTest
```

PHP 8.2 ou plus récent est requis (classes `readonly`).

## Structure

```
src/
├── Item.php                       # classe du kata, non modifiée
├── ItemState.php                  # état immuable (sellIn, quality) + bornes 0..50
├── InvalidInventory.php           # erreur métier pour un inventaire invalide
├── GildedRose.php                 # seul endroit qui modifie les Item
└── Updater/
    ├── ItemUpdater.php            # interface : nextState(aujourd'hui) -> demain
    ├── AgingItemUpdater.php       # modèle d'une journée (qualité, jour qui passe, péremption)
    ├── DegradingItemUpdater.php   # articles normaux (perte 1) et Conjured (perte 2)
    ├── AgedBrieUpdater.php
    ├── BackstagePassUpdater.php
    ├── SulfurasUpdater.php
    └── ItemUpdaterFactory.php     # choisit la règle à partir du nom
tests/
├── GildedRoseTest.php             # tests de caractérisation (mêmes cas que la version Java)
├── ItemStateTest.php              # immuabilité et cas limites
├── GoldenMasterTest.php           # 3 690 scénarios sur 3 jours
└── fixtures/golden-master.txt     # identique au fichier de la version Java
```

## Les six principes, appliqués

| Principe | Où le voir |
|---|---|
| **1. Nommer** | `ItemState::withQualityIncreasedBy()`, `oneDayLater()`, `isExpired()`, `BackstagePassUpdater::pointsGainedWith($daysBeforeConcert)`, constantes `DOUBLE_GAIN_BELOW_DAYS`, `NORMAL_DAILY_LOSS`… Aucun nombre magique, aucun nom d'article en dur hors de la factory. Les noms des tests décrivent la règle (`a_backstage_pass_drops_to_zero_after_the_concert`). |
| **2. Découper en fonctions** | Chaque méthode fait une chose et tient en quelques lignes. `AgingItemUpdater::nextState()` raconte la journée en trois étapes ; chaque type d'article n'écrit que ce qui le distingue. |
| **3. Maîtriser les effets de bord** | Les règles sont des fonctions pures : `ItemUpdater::nextState(ItemState): ItemState`. Le seul effet de bord (écrire dans `Item`, imposé par le kata) est isolé dans `GildedRose::updateItem()`. |
| **4. Préférer l'immuable** | `ItemState`, les updaters et la factory sont des classes `final readonly`. Chaque transformation renvoie un nouvel état ; `ItemStateTest` le vérifie. |
| **5. Traiter les erreurs** | Un inventaire qui contient autre chose qu'un `Item` est refusé dès la construction, avec un message précis (`InvalidInventory`). Un taux de perte < 1 est refusé. `declare(strict_types=1)` partout : un nom `null` ou une qualité non entière est refusé par le typage de `Item`. |
| **6. Éviter la duplication** | Les bornes 0 et 50 n'existent qu'une fois (`ItemState`). Articles normaux et Conjured partagent `DegradingItemUpdater`, seul le taux change. Le déroulé d'une journée n'est écrit qu'une fois (`AgingItemUpdater`). |

## Différences avec la version Java

- **Pur plutôt que mutant** : en Java, les updaters modifient l'`Item` directement. En PHP, ils calculent un nouvel
  `ItemState` immuable, et seule `GildedRose` écrit dans l'`Item`.
- **Erreurs** : Java lève une `NullPointerException` au moment de la mise à jour. PHP refuse l'inventaire dès le
  constructeur avec une exception métier qui dit quoi et où.
- **Backstage passes** : les trois `if` successifs deviennent un `match` qui donne le nombre de points (1, 2 ou 3).
  Le résultat est le même, car chaque point était plafonné à 50.
- **Comportement identique** : le golden master est le même fichier que dans la version Java. Le code PHP d'origine
  du kata produit exactement cette sortie, et la version refactorée aussi.

## Vérifier qu'un test protège vraiment une règle

Changez une règle dans `src/` (par exemple `MAX_QUALITY = 51` ou `DOUBLE_GAIN_BELOW_DAYS = 10`) et relancez les
tests : au moins un test doit échouer. Les 20 mutations essayées sur ce code sont toutes détectées.
