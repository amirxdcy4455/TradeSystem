<?php

namespace amirxd\trade\utils;

use amirxd\trade\TradeSystem;
use JsonException;

class Wallet
{
    public mixed $wallets;
    public TradeSystem $tradeSystem;

    public function __construct(TradeSystem $tradeSystem) {
        $this->tradeSystem = $tradeSystem;
    }

    public function LoadAllDataFromConfig(): void
    {
        $data = $this->tradeSystem->getWallets()->getAll();
        $this->wallets = $data;
    }

    public function getWalletData(string $name): mixed
    {
        return $this->wallets[$name] ?? [];
    }

    public function getCurrency(string $name, string $currency): float
    {
        if(!isset($this->wallets[$name]) || !isset($this->wallets[$name][$currency])) {
            return 0;
        }
        return $this->wallets[$name][$currency];
    }

    public function addCurrency(string $name, string $currency, float $amount): void
    {
        if(!isset($this->wallets[$name])) {
            $this->wallets[$name] = [];
        }

        $old = $this->wallets[$name][$currency] ?? 0;
        $this->wallets[$name][$currency] = ($amount + $old);
    }

    public function setCurrency(string $name, string $currency, float $amount): void
    {
        if(!isset($this->wallets[$name])) {
            $this->wallets[$name] = [];
        }
        $this->wallets[$name][$currency] = $amount;
    }

    public function TakeCurrency(string $name, string $currency, float $amount): bool
    {
        $old = $this->wallets[$name][$currency] ?? 0;
        $new = $old - $amount;

        if ($new >= 0){
            $this->wallets[$name][$currency] = $new;
            return true;
        } else {
            return false;
        }
    }

    public function createWallet(string $name): void
    {
        if(!isset($this->wallets[$name])) {
            $this->wallets[$name] = [];
        }
    }

    public function walletExists(string $name): bool
    {
        return isset($this->wallets[$name]);
    }

    /**
     * @throws JsonException
     */
    public function saveAllWallets(): void
    {
        $this->tradeSystem->getWallets()->setAll($this->wallets);
        $this->tradeSystem->getWallets()->save();
    }
}