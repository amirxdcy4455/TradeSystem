<?php

namespace amirxd\trade\task;

use amirxd\trade\TradeSystem;
use pocketmine\scheduler\Task;
use amirxd\trade\utils\Currency;
use pocketmine\utils\TextFormat;

class PriceUpdateTask extends Task {
    private Currency $currency;
    private int $saveIntervalRuns;
    private int $counter = 0;
    private float $maxPercent;

    public function __construct(Currency $currency) {
        $this->currency = $currency;
        $configManager = TradeSystem::getTradeSystem()->getConfigManager();
        $this->saveIntervalRuns = $configManager->getSaveIntervalRuns();
        $this->maxPercent = $configManager->getMaxPriceChangePercent();
    }

    public function onRun(): void {
        $this->counter++;
        $persist = false;
        if($this->counter >= $this->saveIntervalRuns){
            $persist = true;
            $this->counter = 0;
        }

        $this->currency->updateAllPrices($this->maxPercent, $persist);
        TradeSystem::getTradeSystem()->getLogger()->info(TextFormat::GOLD . "Updated prices..." );
    }
}
