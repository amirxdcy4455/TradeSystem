<?php

namespace amirxd\trade\form;

use amirxd\trade\TradeSystem;
use jojoe77777\FormAPI\CustomForm;
use jojoe77777\FormAPI\SimpleForm;
use onebone\economyapi\EconomyAPI;
use pocketmine\item\VanillaItems;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat as TF;

class MainForm
{

    public function MainForm(Player $player):void{
        $config = (new ConfigManager())->getAllCurrencyData();

        $form = new SimpleForm(function (Player $player, ?int $data)use($config){
            if ($data === null)return;
            $names = array_keys($config);
            if(isset($names[$data])) {
                $name = $names[$data];

                $this->handleCurrencySelection($player, $name, $config);
            }
        });

        $form->setTitle(TF::YELLOW . "Trade System");

        foreach($config as $name => $data ) {

            $plugin = TradeSystem::getTradeSystem();

            $currency = $plugin->getCurrency();

            $info = $currency->getCurrency($name);
            
            if ($info["price"] > $info["old"]){
                $status = TF::GREEN . number_format($info["price"], 2);
            }elseif ($info["price"] < $info["old"]){
                $status = TF::RED . number_format($info["price"], 2);
            }else{
                $status = TF::YELLOW . number_format($info["price"], 2);
            }
            $image = $data["image"] ?? "none";
            if ($image === "none"){
                $form->addButton(
                    TF::GOLD . $name . TF::YELLOW . "\n status : " . $status
                );
            }else{
                $form->addButton(
                    TF::GOLD . $name . TF::YELLOW . "\n status : " . $status,
                    SimpleForm::IMAGE_TYPE_PATH,
                    $image
                );
            }


        }
        $player->sendForm($form);

    }



    public function handleCurrencySelection(player $player, string $name, mixed $ConfigData):void{
        $form = new SimpleForm(function (Player $player, ?int $data) use ($name, $ConfigData){
            if ($data === null)return;
    
            switch ($data){
                case 0:
                    $this->BuyCurrency($player, $name);
                    break;
    
                case 1:
                    $this->SellCurrency($player, $name);
                    break;
            }
    
        });
        $plugin = TradeSystem::getTradeSystem();
    
        $currency = $plugin->getCurrency();
    
        $data = $currency->getCurrency($name);
        if($data === null) {
            $player->sendMessage(TF::RED . "Currency not found!");
            return;
        }
    
        if ($data["price"] > $data["old"]){
            $status = TF::GREEN . number_format($data["price"], 2);
        }elseif ($data["price"] < $data["old"]){
            $status = TF::RED . number_format($data["price"], 2);
        }else{
            $status = TF::YELLOW . number_format($data["price"], 2);
        }
    
        $amount = $plugin->getWalletManager()->getCurrency($player->getName(), $name);
    
        $content =
            TF::GREEN . "name : " . TF::YELLOW . $name . "\n" .
            TF::GREEN . "status : " . $status . "\n" .
            TF::GREEN . "Your " . $name ."'s : " . $amount . "\n";
    
        $form->setTitle(TF::YELLOW . "Trade System" . TF::GOLD . " (" . $name . ")");
    
        $form->setContent($content);
    
        $form->addButton(TF::GREEN . "Buy");
        $form->addButton(TF::RED . "Sell");
    
        $player->sendForm($form);
    }

    public function BuyCurrency(Player $player, string $currencyName): void
    {
        $form = new CustomForm(function (Player $player, ?array $data) use ($currencyName) {
            if ($data === null) return;

            $amount = (float)$data[1];
            if ($amount <= 0) {
                $player->sendMessage(TF::RED . "Amount must be greater than zero!");
                return;
            }
            if ($amount > 1000000) { 
                $player->sendMessage(TF::RED . "The amount exceeds the allowed limit!");
                return;
            }
            
            if (!is_numeric($amount)) {
                $player->sendMessage(TF::RED . "The value is invalid!");
                return;
            }
            $this->processTransaction($player, $currencyName, $amount, "buy");
        });

        $form->setTitle(TF::GREEN . "Buy " . $currencyName);
        $form->addLabel(TF::YELLOW . "Current price: " . TradeSystem::getTradeSystem()->getCurrency()->getCurrency($currencyName)["price"]);
        $form->addInput(TF::WHITE . "Desired amount:", "Example: 10");

        $player->sendForm($form);
    }

    public function SellCurrency(Player $player, string $currencyName): void
    {
        $form = new CustomForm(function (Player $player, ?array $data) use ($currencyName) {
            if ($data === null) return;

            $amount = (float)$data[1];
            if ($amount <= 0) {
                $player->sendMessage(TF::RED . "Amount must be greater than zero!");
                return;
            }

            if ($amount > 1000000) { 
                $player->sendMessage(TF::RED . "The amount exceeds the allowed limit!");
                return;
            }
            
            if (!is_numeric($amount)) {
                $player->sendMessage(TF::RED . "The value is invalid!");
                return;
            }

            $this->processTransaction($player, $currencyName, $amount, "sell");
        });

        $form->setTitle(TF::RED . "Sell " . $currencyName);
        $form->addLabel(TF::YELLOW . "Current price: " . TradeSystem::getTradeSystem()->getCurrency()->getCurrency($currencyName)["price"]);
        $form->addInput(TF::WHITE . "Desired amount:", "Example: 10");

        $player->sendForm($form);
    }


    public function WalletMainForm(Player $player): void
    {
        $form = new SimpleForm(function (Player $player, ?int $data) {
            if ($data === null) return;

            if ($data === 0) {
                $this->giveWalletToPlayer($player);
            }
        });

        $form->setTitle(TF::GOLD . TF::BOLD . " WALLET");

        $content =
            TF::GREEN . "Welcome to Digital Wallet\n\n" .
            TF::YELLOW . "Click " . TF::GREEN . "'Get Wallet'" . TF::YELLOW . " to start trading\n\n" .
            TF::GREEN . "Features:\n" .
            TF::GRAY . "• Buy/Sell Crypto\n" .
            TF::GRAY . "• Live Prices\n" .
            TF::GRAY . "• Secure Storage";

        $form->setContent($content);
        $form->addButton(
            TF::GREEN . TF::BOLD . "GET WALLET",
            SimpleForm::IMAGE_TYPE_PATH,
            "textures/items/paper"
        );

        $player->sendForm($form);
    }

    private function giveWalletToPlayer(Player $player): void
    {
        $plugin = TradeSystem::getTradeSystem();
        $walletManager = $plugin->getWalletManager();

        if (!$walletManager->walletExists($player->getName())) {
            $walletManager->createWallet($player->getName());
            $wallet = VanillaItems::PAPER();
            $wallet->setCustomName(TF::AQUA . "Wallet");
            $wallet->setLore([
                TF::GRAY . "Personal Digital Wallet",
                TF::GRAY . "Store and manage your currencies",
                TF::YELLOW . "Right-click" . TF::GRAY ." to open wallet menu"
            ]);
            $wallet->getNamedTag()->setString("wallet", "true");
            $player->getInventory()->addItem($wallet);
            $player->sendMessage("Your wallet has been created successfully");
        } else {
            $player->sendMessage("You already have a wallet");
        }

        $this->WalletMainForm($player);
    }



    public function WalletForm(Player $player): void
    {
        $form = new SimpleForm(function (Player $player, ?int $data) {
            if ($data === null) return;

            switch ($data) {
                case 0:
                    $this->TradeForm($player);
                    break;
                case 1:
                    $this->ShowCurrencies($player);
                    break;
            }
        });

        $plugin = TradeSystem::getTradeSystem();
        $walletManager = $plugin->getWalletManager();

        $totalBalance = 0;
        $playerWallets = $walletManager->getWalletData($player->getName());

        foreach ($playerWallets as $currency => $amount) {
            if ($currency === "money") {
                $totalBalance += $amount;
            } else {
                $currencyData = $plugin->getCurrency()->getCurrency($currency);
                $price = $currencyData["price"] ?? 0;
                $totalBalance += ($amount * $price);
            }
        }

        $form->setTitle(TF::GOLD . TF::BOLD . "DIGITAL WALLET");

        $content =
            TF::GREEN . "Player: " . TF::YELLOW . $player->getName() . "\n" .
            TF::GREEN . "Total Balance: " . TF::GOLD . "$" . number_format($totalBalance, 2) . "\n\n" .
            TF::GRAY . "▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬\n" .
            TF::WHITE . "Choose an option to manage your assets:\n\n";

        $form->setContent($content);

        $form->addButton(
            TF::BOLD . TF::GREEN . "TRADE CRYPTO\n" .
            TF::GRAY . "Buy & Sell Digital Currencies"
        );

        $form->addButton(
            TF::BOLD . TF::AQUA . "MY CURRENCIES\n" .
            TF::GRAY . "View All Assets & Balances"
        );

        $player->sendForm($form);
    }

    private function TradeForm(Player $player): void
    {
        $this->MainForm($player);
    }

    private function ShowCurrencies(Player $player): void
    {
        $form = new SimpleForm(function (Player $player, ?int $data) {
            $this->WalletForm($player);
        });

        $plugin = TradeSystem::getTradeSystem();
        $walletManager = $plugin->getWalletManager();
        $currencyManager = $plugin->getCurrency();

        $form->setTitle(TF::GOLD . TF::BOLD . "MY CURRENCIES");

        $content = TF::GREEN . "Your Asset Portfolio:\n\n";

        $playerWallets = $walletManager->getWalletData($player->getName());

        if (empty($playerWallets)) {
            $content .= TF::RED . "No currencies found in your wallet!\n";
            $content .= TF::GRAY . "Visit the Trade section to get started.";
        } else {
            foreach ($playerWallets as $currency => $amount) {
                if ($currency === "money") {
                    $content .= TF::GREEN . "Cash: " . TF::GOLD . "$" . number_format($amount, 2) . "\n";
                } else {
                    $currencyData = $currencyManager->getCurrency($currency);
                    $currentPrice = $currencyData["price"] ?? 0;
                    $totalValue = $amount * $currentPrice;

                    $content .= TF::AQUA . ucfirst($currency) . ": " .
                        TF::WHITE . number_format($amount, 4) . " " .
                        TF::GRAY . "(" . TF::GREEN ."$" . TF::GOLD . number_format($totalValue, 2) . TF::GRAY . ")\n";
                }
            }
        }

        $content .= "\n" . TF::GRAY . "▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬\n";
        $content .= TF::YELLOW . "Total portfolio value shown in USD";

        $form->setContent($content);
        $form->addButton(TF::GREEN . "Back to Wallet");

        $player->sendForm($form);
    }






    private function processTransaction(Player $player, string $currencyName, float $amount, string $type): bool {
        $plugin = TradeSystem::getTradeSystem();
        $currencyManager = $plugin->getCurrency();
        $walletManager = $plugin->getWalletManager();
        
        $currencyData = $currencyManager->getCurrency($currencyName);
        if($currencyData === null) return false;
        
        $price = $currencyData["price"];
        
        if($type === "buy") {
            $totalCost = $amount * $price;
            $economy = EconomyAPI::getInstance();
            $money = $economy->myMoney($player);
            
            if($money >= $totalCost) {
                $economy->reduceMoney($player, $totalCost);
                $walletManager->addCurrency($player->getName(), $currencyName, $amount);
                $player->sendMessage(TF::GREEN . "Purchase successful! " . $amount . " " . $currencyName . " purchased.");
                return true;
            } else {
                $player->sendMessage(TF::RED . "Insufficient funds!");
            }
        } elseif($type === "sell") {
            $currentAmount = $walletManager->getCurrency($player->getName(), $currencyName);
            
            if($currentAmount >= $amount) {
                $totalEarn = $amount * $price;
                $walletManager->TakeCurrency($player->getName(), $currencyName, $amount);
                $economy = EconomyAPI::getInstance();
                $economy->addMoney($player, $totalEarn);
                $player->sendMessage(TF::GREEN . "Sale successful! " . $amount . " " . $currencyName . " sold.");
                return true;
            } else {
                $player->sendMessage(TF::RED . "Insufficient currency balance!");
            }
        }
        
        return false;
    }





}