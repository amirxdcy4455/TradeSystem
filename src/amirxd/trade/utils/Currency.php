<?php

namespace amirxd\trade\utils;

use amirxd\trade\TradeSystem;
use amirxd\trade\form\ConfigManager;
use pocketmine\utils\Config;

class Currency
{

    public array $Currency = [];
    public array $Data = []; 



    public function LoadAllDataFromConfig(): void{
        $configManager = new ConfigManager();
        $config = $configManager->getAllCurrencyData();
        $defaultVolatility = $configManager->getDefaultVolatility();
        foreach ($config as $name => $data){
            $price = (float)($data["start_price"] ?? 0.0);
            $min = isset($data["min"]) ? (float)$data["min"] : 0.0;
            $max = isset($data["max"]) ? (float)$data["max"] : PHP_FLOAT_MAX;
            $vol = isset($data["volatility"]) ? (float)$data["volatility"] : $defaultVolatility; 

            $this->Currency[$name] = [
                "price" => $price,
                "old"   => $price,
                "min"   => $min,
                "max"   => $max
            ];

            $this->Data[$name] = [
                "momentum"   => 0.0,
                "volatility" => $vol
            ];
        }
    }

    public function getCurrency(string $name): mixed{
        return $this->Currency[$name] ?? null;
    }

    public function setNewPrice(string $name, float $amount): void{
        if(!isset($this->Currency[$name])) return;
        $old = $this->Currency[$name]["price"];
        $this->Currency[$name]["old"] = $old;
        $this->Currency[$name]["price"] = $amount;
    }

    
    public function updatePrice(string $name, float $maxPercent = 5.0): float {
        if(!isset($this->Currency[$name])) return 0.0;

        $current = (float)$this->Currency[$name]["price"];
        $min = (float)$this->Currency[$name]["min"];
        $max = (float)$this->Currency[$name]["max"];
        $vol = $this->Data[$name]["volatility"] ?? $maxPercent;
        
        $percent = mt_rand((int)(-$vol * 100), (int)($vol * 100)) / 100.0;

        $momentum = $this->Data[$name]["momentum"] ?? 0.0;
        $percent = ($percent * 0.85) + ($momentum * 0.15);
        
        $this->Data[$name]["momentum"] = ($momentum * 0.9) + ($percent * 0.1);

        $newPrice = $current * (1 + ($percent / 100.0));

        if($newPrice < $min) $newPrice = $min;
        if($newPrice > $max) $newPrice = $max;

        $this->setNewPrice($name, $newPrice);

        return $newPrice;
    }

    public function updateAllPrices(float $maxPercent = 5.0, bool $persist = false): array {
        $updated = [];
        foreach($this->Currency as $name => $_){
            $updated[$name] = $this->updatePrice($name, $maxPercent);
        }

        if($persist){

            $this->saveAllToConfig();
        }

        return $updated;
    }

    
    public function saveAllToConfig(): void {
        $plugin = TradeSystem::getTradeSystem();
        $cfg = $plugin->currency; 
        
        foreach($this->Currency as $name => $data){
            if($cfg->exists($name)){
                $current = $cfg->get($name);
                $current["start_price"] = $data["price"];
                $cfg->set($name, $current);
            } else {
                $cfg->set($name, [
                    "start_price" => $data["price"],
                    "min" => $data["min"],
                    "max" => $data["max"],
                    "volatility" => $this->Data[$name]["volatility"] ?? 5.0
                ]);
            }
        }
        $cfg->save();
    }
}
