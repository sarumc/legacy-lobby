<?php

declare(strict_types=1);

namespace hoku\lobby;

use hoku\core\utils\interfaces\Constants;
use hoku\lobby\items\custom\Cosmetics;
use hoku\lobby\items\custom\Hide;
use hoku\lobby\items\custom\Settings;
use hoku\lobby\items\custom\Show;
use hoku\lobby\items\Elytra;
use hoku\lobby\items\Firework;
use hoku\lobby\items\custom\GameSelector;
use hoku\lobby\listeners\LobbyListener;
use pocketmine\data\bedrock\EntityLegacyIds;
use pocketmine\entity\EntityDataHelper;
use pocketmine\entity\EntityFactory;
use pocketmine\item\Item;
use pocketmine\item\ItemFactory;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemIds;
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