<?php

declare(strict_types=1);

// Autoloader pour charger automatiquement toutes les classes du projet Chess
spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/src/',
        __DIR__ . '/src/Piece/',
        __DIR__ . '/src/Enum/',
        __DIR__ . '/src/Contract/',
        __DIR__ . '/src/Exception/',
        __DIR__ . '/src/Factory/',
    ];
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

$isCli = (php_sapi_name() === 'cli');
if (!$isCli) {
    echo "<pre style='font-family: monospace; line-height: 1.4; background: #1e1e1e; color: #d4d4d4; padding: 20px; border-radius: 8px;'>";
}

echo "=== MOTEUR DE JEU D'ÉCHECS PHP ===\n";
echo "Initialisation de la partie...\n\n";

$game = new Game();
$game->start();

echo "--- Plateau Initial ---\n";
echo $game->getBoard()->render();
echo "Joueur courant : " . $game->getCurrentPlayer()->name . "\n\n";

// --- Démonstration de coups valides ---
echo "--- Déroulement de quelques coups valides ---\n";

try {
    // 1. Pion Blanc de (6,4) à (4,4) - e4
    $move1 = new Move(new Position(6, 4), new Position(4, 4));
    echo "Blanc joue : Pion de (6,4) vers (4,4)\n";
    $game->play($move1);
    
    // 2. Pion Noir de (1,4) à (3,4) - e5
    $move2 = new Move(new Position(1, 4), new Position(3, 4));
    echo "Noir joue : Pion de (1,4) vers (3,4)\n";
    $game->play($move2);

    // 3. Cavalier Blanc de (7,1) à (5,2) - Nc3
    $move3 = new Move(new Position(7, 1), new Position(5, 2));
    echo "Blanc joue : Cavalier de (7,1) vers (5,2)\n";
    $game->play($move3);

    // 4. Fou Noir de (0,5) à (4,1) - Bb4
    $move4 = new Move(new Position(0, 5), new Position(4, 1));
    echo "Noir joue : Fou de (0,5) vers (4,1)\n";
    $game->play($move4);

    echo "\n--- Plateau Après Coups de Démo ---\n";
    echo $game->getBoard()->render();
    echo "Joueur courant : " . $game->getCurrentPlayer()->name . "\n";
    echo "Le roi Blanc est-il en échec ? " . ($game->isCheck(PieceColor::WHITE) ? "OUI !" : "NON") . "\n";
    echo "Le roi Noir est-il en échec ? " . ($game->isCheck(PieceColor::BLACK) ? "OUI !" : "NON") . "\n\n";

} catch (ChessException $e) {
    echo "Erreur imprévue : " . $e->getMessage() . "\n";
}

// --- Démonstration des Exceptions Métier ---
echo "--- Démonstration des Exceptions Métier ---\n";

// A. WrongTurnException (C'est au tour des blancs de jouer)
try {
    echo "[TEST 1] Noir tente de jouer hors de son tour : Pion Noir (3,4) vers (4,4)\n";
    $wrongTurnMove = new Move(new Position(3, 4), new Position(4, 4));
    $game->play($wrongTurnMove);
} catch (WrongTurnException $e) {
    echo "=> SUCCÈS : WrongTurnException interceptée ! Message : \"" . $e->getMessage() . "\"\n\n";
} catch (Exception $e) {
    echo "=> ÉCHEC : Autre exception levée : " . get_class($e) . "\n\n";
}

// B. NoPieceException
try {
    echo "[TEST 2] Tentative de déplacement depuis une case vide (3,0)\n";
    $noPieceMove = new Move(new Position(3, 0), new Position(4, 0));
    $game->play($noPieceMove);
} catch (NoPieceException $e) {
    echo "=> SUCCÈS : NoPieceException interceptée ! Message : \"" . $e->getMessage() . "\"\n\n";
} catch (Exception $e) {
    echo "=> ÉCHEC : Autre exception levée : " . get_class($e) . "\n\n";
}

// C. OccupiedByAllyException
try {
    echo "[TEST 3] Tour Blanche tente de prendre son propre Pion Blanc : (7,0) vers (6,0)\n";
    $occupiedMove = new Move(new Position(7, 0), new Position(6, 0));
    $game->play($occupiedMove);
} catch (OccupiedByAllyException $e) {
    echo "=> SUCCÈS : OccupiedByAllyException interceptée ! Message : \"" . $e->getMessage() . "\"\n\n";
} catch (Exception $e) {
    echo "=> ÉCHEC : Autre exception levée : " . get_class($e) . "\n\n";
}

// D. InvalidMoveException (Pièce bloquée ou déplacement invalide)
try {
    echo "[TEST 4] Tour Blanche tente de sauter par dessus son pion : (7,0) vers (5,0)\n";
    $blockedMove = new Move(new Position(7, 0), new Position(5, 0));
    $game->play($blockedMove);
} catch (InvalidMoveException $e) {
    echo "=> SUCCÈS : InvalidMoveException interceptée (chemin bloqué) ! Message : \"" . $e->getMessage() . "\"\n\n";
} catch (Exception $e) {
    echo "=> ÉCHEC : Autre exception levée : " . get_class($e) . "\n\n";
}

// E. InvalidMoveException (Forme de coup incorrecte)
try {
    echo "[TEST 5] Cavalier Blanc (5,2) tente un coup rectiligne illégal vers (3,2)\n";
    $illegalShapeMove = new Move(new Position(5, 2), new Position(3, 2));
    $game->play($illegalShapeMove);
} catch (InvalidMoveException $e) {
    echo "=> SUCCÈS : InvalidMoveException interceptée (forme invalide) ! Message : \"" . $e->getMessage() . "\"\n\n";
} catch (Exception $e) {
    echo "=> ÉCHEC : Autre exception levée : " . get_class($e) . "\n\n";
}

echo "=== FIN DE LA DÉMONSTRATION ===\n";

if (!$isCli) {
    echo "</pre>";
}
