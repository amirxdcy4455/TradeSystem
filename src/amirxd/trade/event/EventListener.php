<?php

namespace amirxd\trade\event;

use amirxd\trade\form\MainForm;
use pocketmine\event\player\PlayerInteractEvent;

class EventListener implements \pocketmine\event\Listener
{



    public function onClick(PlayerInteractEvent $event):void{
        $player = $event->getPlayer();
        $item = $event->getItem();
        if ($item->getNamedTag()->getTag("wallet") !== null) {
            (new MainForm())->WalletForm($player);
        }
    }


















}