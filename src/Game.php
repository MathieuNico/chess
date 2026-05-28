<?php

declare(strict_types=1);

class Game {
    private Board $board;
    private PieceColor $currentPlayer;
    private PieceFactory $pieceFactory;

    public function __construct() {
        $this->board = new Board();
        $this->pieceFactory = new PieceFactory();
        $this->currentPlayer = PieceColor::WHITE;
    }

    public function start(): void {
        $this->setupPieces();
    }

    public function getBoard(): Board {
        return $this->board;
    }

    public function getCurrentPlayer(): PieceColor {
        return $this->currentPlayer;
    }

    public function play(Move $move): void {
        $from = $move->getFrom();
        $to = $move->getTo();

        // 1. Récupérer la pièce source
        $piece = $this->board->getPieceAt($from);

        // 2. Lever NoPieceException si nécessaire
        if ($piece === null) {
            throw new NoPieceException("Aucune pièce sur la case de départ : " . $from->toKey());
        }

        // 3. Vérifier le tour du joueur et lever WrongTurnException si nécessaire
        if ($piece->getColor() !== $this->currentPlayer) {
            throw new WrongTurnException("Ce n'est pas le tour de la couleur " . $piece->getColor()->name);
        }

        // 4. Vérifier le déplacement via la pièce
        $canMove = $piece->canMove($this->board, $to);

        // 5-6. Lever InvalidMoveException si le déplacement est invalide
        if (!$canMove) {
            // Cas particulier : si la case cible contient un allié → OccupiedByAllyException (étape 7)
            $targetPiece = $this->board->getPieceAt($to);
            if ($targetPiece !== null && $targetPiece->getColor() === $this->currentPlayer) {
                throw new OccupiedByAllyException("La case cible " . $to->toKey() . " est occupée par un allié.");
            }
            // Cas général : forme ou chemin invalide → InvalidMoveException (étape 6)
            throw new InvalidMoveException("Déplacement invalide de " . $from->toKey() . " vers " . $to->toKey());
        }

        // --- BONUS 1 : Interdiction de mettre ou laisser son propre roi en échec ---
        $originalPosition = $piece->getPosition();
        $capturedPiece = $this->board->getPieceAt($to);

        // Simulation temporaire du coup
        $this->board->removePieceAt($from);
        if ($capturedPiece !== null) {
            $this->board->removePieceAt($to);
        }
        $piece->setPosition($to);
        $this->board->placePiece($piece);

        // Évaluation de l'état d'échec pour le joueur courant
        $isStillInCheck = $this->isCheck($this->currentPlayer);

        // Rétablissement de l'état initial
        $this->board->removePieceAt($to);
        $piece->setPosition($originalPosition);
        $this->board->placePiece($piece);
        if ($capturedPiece !== null) {
            $this->board->placePiece($capturedPiece);
        }

        // Si le coup place ou laisse le roi en échec, on le refuse
        if ($isStillInCheck) {
            throw new InvalidMoveException("Coup interdit : ce déplacement met ou laisse votre roi en échec.");
        }

        // 6. Déplacer la pièce via Board (physiquement et définitivement)
        $this->board->movePiece($from, $to);

        // --- BONUS 2 : Promotion automatique du pion en Reine lorsqu'il atteint la dernière ligne ---
        $movedPiece = $this->board->getPieceAt($to);
        if ($movedPiece !== null && $movedPiece->getType() === PieceType::PAWN) {
            $promotionRow = ($movedPiece->getColor() === PieceColor::WHITE) ? 0 : 7;
            if ($to->getRow() === $promotionRow) {
                $this->board->removePieceAt($to);
                $queen = $this->pieceFactory->create(PieceType::QUEEN, $movedPiece->getColor(), $to);
                $this->board->placePiece($queen);
            }
        }

        // 7. Changer le joueur courant
        $this->switchPlayer();
    }

    public function isCheck(PieceColor $color): bool {
        // 1. Retrouver la position du roi de la couleur demandée
        $kingPos = $this->board->getKingPosition($color);
        if ($kingPos === null) {
            return false;
        }

        // 2. Récupérer toutes les pièces adverses
        $opponentColor = $color->opposite();

        // 3. Tester si l'une d'elles peut atteindre la case du roi
        foreach ($this->board->getPieces() as $piece) {
            if ($piece->getColor() === $opponentColor) {
                if ($piece->canMove($this->board, $kingPos)) {
                    // 4. Retourner true dès qu'une menace existe
                    return true;
                }
            }
        }

        // 5. Sinon retourner false
        return false;
    }

    private function setupPieces(): void {
        $row0Types = [
            PieceType::ROOK,
            PieceType::KNIGHT,
            PieceType::BISHOP,
            PieceType::QUEEN,
            PieceType::KING,
            PieceType::BISHOP,
            PieceType::KNIGHT,
            PieceType::ROOK
        ];

        // Pièces noires (ligne 0 et 1)
        for ($col = 0; $col < 8; $col++) {
            $pos = new Position(0, $col);
            $piece = $this->pieceFactory->create($row0Types[$col], PieceColor::BLACK, $pos);
            $this->board->placePiece($piece);

            $posPawn = new Position(1, $col);
            $pawn = $this->pieceFactory->create(PieceType::PAWN, PieceColor::BLACK, $posPawn);
            $this->board->placePiece($pawn);
        }

        // Pièces blanches (ligne 6 et 7)
        for ($col = 0; $col < 8; $col++) {
            $posPawn = new Position(6, $col);
            $pawn = $this->pieceFactory->create(PieceType::PAWN, PieceColor::WHITE, $posPawn);
            $this->board->placePiece($pawn);

            $pos = new Position(7, $col);
            $piece = $this->pieceFactory->create($row0Types[$col], PieceColor::WHITE, $pos);
            $this->board->placePiece($piece);
        }
    }

    private function switchPlayer(): void {
        $this->currentPlayer = $this->currentPlayer->opposite();
    }
}
