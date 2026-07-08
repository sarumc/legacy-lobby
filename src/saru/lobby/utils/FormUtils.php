<?php

declare(strict_types=1);

namespace saru\lobby\utils;

use saru\core\player\CustomPlayer;

final class FormUtils
{
    public static function sendGameSelector(CustomPlayer $player): void
    {
        $player->sendLocalizedMessage('STILL_IN_DEVELOPMENT');
    }
}
