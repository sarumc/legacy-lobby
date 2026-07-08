<?php

declare(strict_types=1);

namespace saru\lobby\utils;

use pocketmine\form\Form;
use pocketmine\player\Player;
use saru\core\player\CustomPlayer;

abstract class LobbyForm implements Form
{
    /** @var callable(CustomPlayer, mixed):void */
    private $callback;

    public function __construct(callable $callback)
    {
        $this->callback = $callback;
    }

    public function handleResponse(Player $player, $data): void
    {
        if (!$player instanceof CustomPlayer) {
            return;
        }
        ($this->callback)($player, $data);
    }

    public function send(CustomPlayer $player): void
    {
        $player->sendForm($this);
    }
}
