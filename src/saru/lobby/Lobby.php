<?php

declare(strict_types=1);

namespace saru\lobby;

use pocketmine\entity\EntityDataHelper;
use pocketmine\entity\EntityFactory;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\plugin\PluginBase;
use pocketmine\utils\SingletonTrait;
use pocketmine\world\World;
use saru\lobby\entity\FireworkEntity;
use saru\lobby\player\PlayerSessionManager;

final class Lobby extends PluginBase
{
    use SingletonTrait;

    private PlayerSessionManager $sessionManager;

    protected function onEnable(): void
    {
        $this->sessionManager = new PlayerSessionManager($this);

        $this->getServer()->getPluginManager()->registerEvents(new LobbyListener(), $this);
        $this->getServer()->getWorldManager()->getDefaultWorld()->setTime(6000);
        $this->getServer()->getWorldManager()->getDefaultWorld()->stopTime();

        EntityFactory::getInstance()->register(FireworkEntity::class, function (World $world, CompoundTag $nbt): FireworkEntity {
            return new FireworkEntity(EntityDataHelper::parseLocation($nbt, $world), null, $nbt);
        }, ['Firework', 'minecraft:firework']);
    }

    public function onDisable(): void
    {
        foreach ($this->getServer()->getOnlinePlayers() as $player) {
            $player->kick('Server restarting...');
        }
    }

    public function getSessionManager(): PlayerSessionManager
    {
        return $this->sessionManager;
    }
}
