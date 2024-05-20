<?php

declare(strict_types=1);

namespace saru\lobby;

use saru\core\utils\interfaces\Constants;
use saru\lobby\items\custom\Cosmetics;
use saru\lobby\items\custom\Hide;
use saru\lobby\items\custom\Settings;
use saru\lobby\items\custom\Show;
use saru\lobby\items\Elytra;
use saru\lobby\items\Firework;
use saru\lobby\items\custom\GameSelector;
use saru\lobby\listeners\LobbyListener;
use pocketmine\data\bedrock\EntityLegacyIds;
use pocketmine\entity\EntityDataHelper;
use pocketmine\entity\EntityFactory;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\plugin\PluginBase;
use hoku\lobby\entities\FireworkEntity;
use pocketmine\world\World;

final class Lobby extends PluginBase implements Constants {
    public static self $lobby_instance;

    protected function onEnable() : void {
        self::$lobby_instance = $this;

        $this->getServer()->getPluginManager()->registerEvents(new LobbyListener(), $this);
        $this->getServer()->getWorldManager()->getDefaultWorld()->stopTime();

        ItemFactory::getInstance()->register(new Elytra(), true);
        ItemFactory::getInstance()->register(new Firework(), true);

        ItemFactory::getInstance()->register(new GameSelector(), true);
        ItemFactory::getInstance()->register(new Cosmetics(), true);
        ItemFactory::getInstance()->register(new Settings(), true);
        ItemFactory::getInstance()->register(new Hide(), true);
        ItemFactory::getInstance()->register(new Show(), true);

        EntityFactory::getInstance()->register(FireworkEntity::class, function(World $world, CompoundTag $nbt) : FireworkEntity {
            return new FireworkEntity(EntityDataHelper::parseLocation($nbt, $world), null, $nbt);
        }, ["Firework", "minecraft:firework"], EntityLegacyIds::FIREWORKS_ROCKET);
    }

    public function onDisable() : void {
        foreach($this->getServer()->getOnlinePlayers() as $players) {
            $players->kick(self::PREFIX . "Server restarting...", "§f- §bRestarting the server §f-");
        }
    }

    public static function getInstance() : self {
        return self::$lobby_instance;
    }
}