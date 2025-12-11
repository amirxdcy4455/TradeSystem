<?php
declare(strict_types=1);

namespace amirxd\trade;

use amirxd\trade\commands\TradeCommand;
use amirxd\trade\commands\WalletCommand;
use amirxd\trade\event\EventListener;
use amirxd\trade\form\ConfigManager;
use amirxd\trade\task\PriceUpdateTask;
use amirxd\trade\utils\Currency;
use amirxd\trade\utils\Wallet;
use pocketmine\event\server\CommandEvent;
use pocketmine\plugin\PluginBase;
use pocketmine\utils\Config;
use pocketmine\utils\TextFormat as TF;


class TradeSystem extends PluginBase{

    public static self $tradeSystem;
    public Config $settings;
    public Config $wallets;
    public Config $currency;

    public ConfigManager $configManager;
    public Wallet $WalletManager;
    public Currency $CurrencyManager;

    public function onEnable(): void
    {
        self::$tradeSystem = $this;
        $this->getLogger()->info(TF::YELLOW . $this->getName() . TF::GREEN . " Enabled");
        $this->saveConfigs();
        $this->RegisterCommands();
        
        $configManager = new ConfigManager();
        $this->configManager = $configManager;
        $this->WalletManager = new Wallet($this);
        $this->CurrencyManager = new Currency();
        $this->WalletManager->LoadAllDataFromConfig();
        $this->CurrencyManager->LoadAllDataFromConfig();
        $this->getScheduler()->scheduleRepeatingTask(
            new PriceUpdateTask($this->CurrencyManager), 
            $configManager->getUpdateInterval() * 20 * 60
        );
        
        $this->getServer()->getPluginManager()->registerEvents((new EventListener()), $this);
    }

    public function onDisable(): void
    {
        $this->getWalletManager()->saveAllWallets();
        $this->getCurrency()->saveAllToConfig();
        $this->getLogger()->info(TF::YELLOW . $this->getName() . TF::RED . " Disabled");
    }


    public function getCurrency():Currency
    {
        return $this->CurrencyManager;
    }

    public function getWallets():Config{
        return $this->wallets;
    }

    public function getWalletManager():Wallet{
        return $this->WalletManager;
    }

    public static function getTradeSystem(): self{
        return self::$tradeSystem;
    }

    public function saveConfigs():void{
        $this->saveDefaultConfig();
        $this->saveResource("settings.yml");
        $this->saveResource("currency.yml");
        $this->settings = new Config($this->getDataFolder() . "settings.yml", Config::YAML);
        $this->wallets = new Config($this->getDataFolder() . "wallets.yml", Config::YAML);
        $this->currency = new Config($this->getDataFolder() . "currency.yml", Config::YAML);

    }


    public function RegisterCommands():void{
        $cmd = new TradeCommand($this, "trade", "Trade System Command");
        $this->getServer()->getCommandMap()->register("trade", $cmd);

        $cmd2 = new WalletCommand($this, "wallet", "Open Wallet manager");
        $this->getServer()->getCommandMap()->register("wallet", $cmd2);
    }


    public function getConfigManager():ConfigManager{
        return $this->configManager;
    }


}






