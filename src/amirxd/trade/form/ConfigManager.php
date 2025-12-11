<?php

namespace amirxd\trade\form;

use amirxd\trade\TradeSystem;

class ConfigManager
{
    private array $settings = [];
    private array $currencyData = [];

    public function __construct() {
        $this->loadAllConfigs();
    }

    public function loadAllConfigs(): void {
        $plugin = TradeSystem::getTradeSystem();
        
        $this->currencyData = $plugin->currency->get("currency", []);
        
        $this->settings = [
            'update_interval' => $plugin->settings->get("update_interval", 3600),
            'default_volatility' => $plugin->settings->get("default_volatility", 3.0),
            'save_interval_runs' => $plugin->settings->get("save_interval_runs", 4),
            'max_price_change_percent' => $plugin->settings->get("max_price_change_percent", 5.0)
        ];
    }

    public function getCurrencyData(string $name): ?array {
        return $this->currencyData[$name] ?? null;
    }

    public function getAllCurrencyData(): array {
        return $this->currencyData;
    }

    public function getSettings(): array {
        return $this->settings;
    }

    public function getSetting(string $key, $default = null) {
        return $this->settings[$key] ?? $default;
    }

    public function getUpdateInterval(): int {
        return $this->settings['update_interval'] ?? 3600;
    }

    public function getDefaultVolatility(): float {
        return $this->settings['default_volatility'] ?? 3.0;
    }

    public function getSaveIntervalRuns(): int {
        return $this->settings['save_interval_runs'] ?? 4;
    }

    public function getMaxPriceChangePercent(): float {
        return $this->settings['max_price_change_percent'] ?? 5.0;
    }

    public function setSetting(string $key, $value): void {
        $plugin = TradeSystem::getTradeSystem();
        
        $this->settings[$key] = $value;
        $plugin->settings->set($key, $value);
        $plugin->settings->save();
    }
}