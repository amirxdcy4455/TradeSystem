<?php

namespace amirxd\trade\commands;

use pocketmine\command\CommandSender;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat as TF;
use amirxd\trade\form\MainForm;
class TradeCommand extends \CortexPE\Commando\BaseCommand
{

    /**
     * @inheritDoc
     */
    protected function prepare(): void
    {
        $this->setPermission("trade.use.cmd");
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        if (!$sender instanceof Player){
            $sender->sendMessage(TF::RED . "Run Command In Game !!!!");
            return;
        }

        (new MainForm())->MainForm($sender);

    }
}