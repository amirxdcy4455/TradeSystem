<?php

namespace amirxd\trade\commands;

use amirxd\trade\form\MainForm;
use pocketmine\command\CommandSender;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat as TF;


class WalletCommand extends \CortexPE\Commando\BaseCommand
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

        (new MainForm())->WalletMainForm($sender);
    }
}