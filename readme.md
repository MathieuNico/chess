# Mini Moteur Métier d'Échecs en PHP

Ce projet est une implémentation stricte d'un mini-moteur de jeu d'échecs en PHP orienté objet avancée, conçu dans le cadre d'un TP guidé.

## Structure du Projet
La structure de fichiers imposée est scrupuleusement respectée :
```
chess/
├── readme.md
├── index.php
└── src/
    ├── Board.php
    ├── Game.php
    ├── Position.php
    ├── Move.php
    ├── Factory/
    │   └── PieceFactory.php
    ├── Contract/
    │   └── Renderable.php
    ├── Enum/
    │   ├── PieceColor.php
    │   └── PieceType.php
    ├── Exception/
    │   ├── ChessException.php
    │   ├── InvalidMoveException.php
    │   ├── NoPieceException.php
    │   ├── WrongTurnException.php
    │   └── OccupiedByAllyException.php
    └── Piece/
        ├── Piece.php
        ├── King.php
        ├── Queen.php
        ├── Rook.php
        ├── Bishop.php
        ├── Knight.php
        └── Pawn.php
```

## Design Patterns & Concepts Clés Implémentés
1. **Value Object (`Position`)** : Encapsule les coordonnées `row` et `col` (0 à 7) avec validation stricte à l'instanciation, assurant l'absence de coordonnées erronées.
2. **Factory (`PieceFactory`)** : Centralise l'instanciation des pièces pour isoler le moteur `Game` de la connaissance directe des classes concrètes.
3. **Strategy (Polymorphisme)** : Chaque pièce implémente sa propre logique de validation géométrique (`isValidMovementShape`) et de capture spécifique.
4. **Template Method (`Piece::canMove`)** : La classe mère porte la structure générale de validation des coups (absence de surplace, forme valide, absence d'allié, chemin dégagé pour les pièces à long rayon d'action) et délègue les calculs géométriques spécifiques aux classes filles.
5. **Exceptions Métier** : Gestion fine des cas limites via des exceptions dédiées héritant de `ChessException` plutôt que de simples booléens.

## Lancement
Pour lancer la démonstration en ligne de commande :
```bash
php index.php
```
Ou placez le dossier du projet sur un serveur web local (comme Apache/Wamp/Mamp) et accédez à `index.php` depuis votre navigateur.
