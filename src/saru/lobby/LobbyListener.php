<?php

declare(strict_types=1);

namespace saru\lobby;

use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\block\BlockBurnEvent;
use pocketmine\event\block\BlockPlaceEvent;
use pocketmine\event\block\BlockSpreadEvent;
use pocketmine\event\entity\EntityDamageByChildEntityEvent;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\entity\EntityExplodeEvent;
use pocketmine\event\entity\ProjectileHitEvent;
use pocketmine\event\entity\ProjectileLaunchEvent;
use pocketmine\event\inventory\InventoryTransactionEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerBucketEmptyEvent;
use pocketmine\event\player\PlayerBucketFillEvent;
use pocketmine\event\player\PlayerDeathEvent;
use pocketmine\event\player\PlayerDropItemEvent;
use pocketmine\event\player\PlayerExhaustEvent;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerMoveEvent;
use pocketmine\event\player\PlayerQuitEvent;
use pocketmine\event\player\PlayerRespawnEvent;
use pocketmine\item\EnderPearl;
use pocketmine\network\mcpe\protocol\PlaySoundPacket;
use pocketmine\player\GameMode;
use pocketmine\Server;
use pocketmine\utils\TextFormat;
use saru\core\events\ScoreboardUpdateEvent;
use saru\core\player\CustomPlayer;
use saru\lobby\item\Elytra;
use saru\lobby\player\PlayerSession;
use saru\lobby\utils\LobbyScoreboard;

final class LobbyListener implements Listener
{
    public function onJoin(PlayerJoinEvent $event): void
    {
        $player = $event->getPlayer();
        if (!$player instanceof CustomPlayer) {
            return;
        }

        if ($player->getRank()->isVip()) {
            Server::getInstance()->broadcastMessage(
                TextFormat::AQUA . '[' . TextFormat::GREEN . '+' . TextFormat::AQUA . '] ' .
                TextFormat::GREEN . $player->getName()
            );
        }

        $player->setGamemode(GameMode::ADVENTURE);
        $player->teleport(Server::getInstance()->getWorldManager()->getDefaultWorld()->getSafeSpawn());
        $player->getHungerManager()->setEnabled(false);
        $player->setHealth($player->getMaxHealth());

        $session = $this->session($player);
        $session->sendLobbyInventory();
        $session->sendScoreboardLobby();
    }

    public function onQuit(PlayerQuitEvent $event): void
    {
        $event->setQuitMessage('');
    }

    public function onRespawn(PlayerRespawnEvent $event): void
    {
        $player = $event->getPlayer();
        if (!$player instanceof CustomPlayer) {
            return;
        }

        $player->teleport(Server::getInstance()->getWorldManager()->getDefaultWorld()->getSafeSpawn());
        $this->session($player)->sendLobbyInventory();
    }

    public function onExhaust(PlayerExhaustEvent $event): void
    {
        $event->cancel();
    }

    public function onEntityDamage(EntityDamageEvent $event): void
    {
        $player = $event->getEntity();
        if (!$player instanceof CustomPlayer) {
            return;
        }

        if ($event instanceof EntityDamageByEntityEvent) {
            $event->cancel();
            return;
        }

        if ($event instanceof EntityDamageByChildEntityEvent) {
            $event->cancel();
            return;
        }

        if ($event->getCause() === EntityDamageEvent::CAUSE_VOID) {
            $player->teleport(Server::getInstance()->getWorldManager()->getDefaultWorld()->getSafeSpawn());
            $event->cancel();
        }
    }

    public function onDeath(PlayerDeathEvent $event): void
    {
        $player = $event->getPlayer();
        if (!$player instanceof CustomPlayer) {
            return;
        }

        $player->teleport(Server::getInstance()->getWorldManager()->getDefaultWorld()->getSafeSpawn());
        $this->session($player)->sendLobbyInventory();
    }

    public function onMove(PlayerMoveEvent $event): void
    {
        $player = $event->getPlayer();
        if (!$player instanceof CustomPlayer) {
            return;
        }

        $chestPlate = $player->getArmorInventory()->getChestplate();
        if ($chestPlate instanceof Elytra && $player->isGliding()) {
            if (Server::getInstance()->getTick() % 20 === 0) {
                $chestPlate->applyDamage(1);
                $player->getArmorInventory()->setChestplate($chestPlate);
            }
        }
    }

    // Lobby items

    public function onInteract(PlayerInteractEvent $event): void
    {
        $player = $event->getPlayer();
        if (!$player instanceof CustomPlayer) {
            return;
        }

        // Only trigger on right-click air — block clicks handled by PMMP naturally
        if ($event->getAction() === PlayerInteractEvent::RIGHT_CLICK_AIR) {
            $item = $event->getItem();
            $item->onClickAir($player, $event->getTouchVector(), []);
        }
    }

    // Spawn protection

    public function onBreak(BlockBreakEvent $event): void
    {
        $event->cancel();
    }

    public function onPlace(BlockPlaceEvent $event): void
    {
        $event->cancel();
    }

    public function onDrop(PlayerDropItemEvent $event): void
    {
        $event->cancel();
    }

    public function onTransaction(InventoryTransactionEvent $event): void
    {
        $event->cancel();
    }

    public function onBucketEmpty(PlayerBucketEmptyEvent $event): void
    {
        $event->cancel();
    }

    public function onBucketFill(PlayerBucketFillEvent $event): void
    {
        $event->cancel();
    }

    public function onBlockBurn(BlockBurnEvent $event): void
    {
        $event->cancel();
    }

    public function onBlockSpread(BlockSpreadEvent $event): void
    {
        $event->cancel();
    }

    public function onExplode(EntityExplodeEvent $event): void
    {
        $event->cancel();
    }

    public function onScoreboardUpdate(ScoreboardUpdateEvent $event): void
    {
        $scoreboard = new LobbyScoreboard($event->player);
        $event->player->setScoreboard($scoreboard);
        $scoreboard->update();
    }

    // Ender pearl ride

    public function onProjectileLaunch(ProjectileLaunchEvent $event): void
    {
        $projectile = $event->getEntity();
        $entity = $projectile->getOwningEntity();

        if (!$entity instanceof CustomPlayer) {
            return;
        }
        if (!$projectile instanceof EnderPearl) {
            return;
        }

        $event->cancel();
        $player = $entity;

        $motion = $player->getDirectionVector()->multiply(2.0);
        $player->setMotion($motion);

        $pk = new PlaySoundPacket();
        $pk->soundName = 'random.bow';
        $pk->x = (int) $player->getPosition()->x;
        $pk->y = (int) $player->getPosition()->y;
        $pk->z = (int) $player->getPosition()->z;
        $pk->volume = 1.0;
        $pk->pitch = 1.5;
        $player->getNetworkSession()->sendDataPacket($pk);
    }

    public function onProjectileHit(ProjectileHitEvent $event): void
    {
        $projectile = $event->getEntity();
        $entity = $projectile->getOwningEntity();

        if ($projectile instanceof EnderPearl && $entity instanceof CustomPlayer) {
            $this->session($entity)->sendLobbyInventory();
        }
    }

    private function session(CustomPlayer $player): PlayerSession
    {
        Lobby::getInstance()->getSessionManager()->setSession($player);
        return Lobby::getInstance()->getSessionManager()->getSession($player);
    }
}
