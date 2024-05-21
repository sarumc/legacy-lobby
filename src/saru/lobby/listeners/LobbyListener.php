<?php

declare(strict_types=1);

namespace saru\lobby\listeners;

use saru\core\api\module\ScoreBoard;
use saru\core\events\misc\UpdateScoreBoardEvent;
use saru\core\utils\interfaces\Constants;
use saru\lobby\items\Elytra;
use saru\lobby\LPlayer;
use pocketmine\entity\Location;
use pocketmine\entity\projectile\EnderPearl;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\block\BlockPlaceEvent;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\entity\ProjectileHitEvent;
use pocketmine\event\entity\ProjectileLaunchEvent;
use pocketmine\event\inventory\InventoryTransactionEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerDeathEvent;
use pocketmine\event\player\PlayerDropItemEvent;
use pocketmine\event\player\PlayerExhaustEvent;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerMoveEvent;
use pocketmine\event\player\PlayerQuitEvent;
use pocketmine\event\player\PlayerRespawnEvent;
use pocketmine\network\mcpe\protocol\SetActorLinkPacket;
use pocketmine\network\mcpe\protocol\types\entity\EntityLink;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataFlags;
use pocketmine\player\GameMode;
use pocketmine\Server;
use pocketmine\utils\TextFormat;

class LobbyListener implements Listener, Constants {

    public function onJoin(PlayerJoinEvent $event) : void {
        $player = $event->getPlayer();
        $name = $player instanceof LPlayer ? $player->getDisplayName() : $player->getName();

        if($player instanceof LPlayer) {
            $player->sendLobbyInventory();

            if($player->isVipNoStaff()) {
                Server::getInstance()->broadcastMessage(TextFormat::AQUA . "[" . TextFormat::GREEN . "+" . TextFormat::AQUA . "] " . TextFormat::GREEN . $name);
            } else {
                $event->setJoinMessage("");
            }

            $player->setGamemode(GameMode::ADVENTURE());
            $player->sendTitle($player->translateMessage("JOIN_LOBBY_TITLE"), $player->translateMessage("JOIN_LOBBY_SUBTITLE", [$name]));
            $player->sendToastPacket($player->translateMessage("WELCOME_TOAST_TITLE"), $player->translateMessage("WELCOME_TOAST_MESSAGE"));

            (new UpdateScoreBoardEvent($player))->call();
            $player->sendToDefaultWorld();
        }
    }

    public function onQuit(PlayerQuitEvent $event) : void {
        $player = $event->getPlayer();
        if($player instanceof LPlayer) {
            (new UpdateScoreBoardEvent($player))->call();
        }
    }

    public function onRespawn(PlayerRespawnEvent $event) : void {
        $player = $event->getPlayer();

        if($player instanceof LPlayer) {
            $player->sendLobbyInventory();
            $player->sendToDefaultWorld();
        }
    }

    public function onProjectileLaunch(ProjectileLaunchEvent $event) : void {
        $projectile = $event->getEntity();
        $entity = $projectile->getOwningEntity();

        if($entity instanceof LPlayer) {
            if($projectile instanceof EnderPearl) {
                //First args of Location::fromObject() func need to be rework on (the pearl is show in the head of the player instead of his ass)
                $pearl = new EnderPearl(Location::fromObject($entity->getEyePos(), $entity->getWorld(), $entity->getLocation()->getYaw(), $entity->getLocation()->getPitch()), $entity);
                $pearl->setMotion($entity->getDirectionVector()->multiply(1.5));
                $pearl->setScale($pearl->getScale() / 1.5);
                $pearl->spawnToAll();

                $pk = new SetActorLinkPacket();
                $pk->link = new EntityLink($pearl->getId(), $entity->getId(), EntityLink::TYPE_RIDER, true, true);

                $entity->getNetworkProperties()->setGenericFlag(EntityMetadataFlags::RIDING, true);
                //Server::getInstance()->broadcastPackets(Server::getInstance()->getOnlinePlayers(), [$pk]);

                var_dump($entity);
                $projectile->setOwningEntity($entity);
                $entity->getInventory()->clearAll();
                $event->cancel();
            }
        }
    }

    public function onProjectileHit(ProjectileHitEvent $event) : void {
        $projectile = $event->getEntity();
        $entity = $projectile->getOwningEntity();

        var_dump($entity instanceof LPlayer);
        var_dump($entity);
        if($projectile instanceof EnderPearl && $entity instanceof LPlayer) {
            $entity->sendLobbyInventory();
        }
    }

    public function onExhaust(PlayerExhaustEvent $event) : void {
        $event->getEntity()->setHealth(20);
        $event->cancel();
    }

    public function onEntityDamage(EntityDamageEvent $event) : void {
        $player = $event->getEntity();
        if($player instanceof LPlayer) {
            if($event instanceof EntityDamageByEntityEvent) $event->cancel();

            switch($event->getCause()) {
                case EntityDamageEvent::CAUSE_FALL:
                case EntityDamageEvent::CAUSE_DROWNING:
                case EntityDamageEvent::CAUSE_ENTITY_ATTACK:
                    $event->cancel();
                break;

                case EntityDamageEvent::CAUSE_VOID:
                    $player->sendToDefaultWorld();
                    $event->cancel();
                break;
            }
        }
    }

    public function onDeath(PlayerDeathEvent $event) : void {
        $player = $event->getPlayer();
        if($player instanceof LPlayer) {
            $player->sendLobbyInventory();
            $player->sendToDefaultWorld();
        }
    }

    public function onMove(PlayerMoveEvent $event) : void {
        $player = $event->getPlayer();
        $chestPlate = $player->getArmorInventory()->getChestplate();

        if($chestPlate instanceof Elytra && $player->isGliding()) {
            if(Server::getInstance()->getTick() % 20 == 0){
                $chestPlate->applyDamage(1);
                $player->getArmorInventory()->setChestplate($chestPlate);
            }

            if($player->getLocation()->pitch >= -40 && $player->getLocation()->pitch <= 30){
                $player->resetFallDistance();
            }
        }
    }

    public function onDrop(PlayerDropItemEvent $event) : void {
        $event->cancel();
    }

    public function onTransaction(InventoryTransactionEvent $event) : void {
        $event->cancel();
    }

    public function onBreak(BlockBreakEvent $event) : void {
        $event->cancel();
    }

    public function onPlace(BlockPlaceEvent $event) : void {
        $event->cancel();
    }

    public function onScoreboardUpdate(UpdateScoreBoardEvent $event) : void {
        $player = $event->getPlayer();

        if(ScoreBoard::hasScoreboard($player, "sidebar")) {
            ScoreBoard::sendScoreboardForGame($event->getPlayer(), ScoreBoard::LOBBY);
        }
    }
}