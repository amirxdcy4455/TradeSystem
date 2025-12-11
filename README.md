# 🏦 TradeSystem for PocketMine-MP 5

## ✨ Features
- 20+ cryptocurrencies with realistic price simulation
- Physical wallet item system
- Real-time price updates with momentum algorithm
- EconomyAPI integration
- Beautiful UI forms
- Optimized performance

## 📦 Installation
1. Download the latest `.phar` from Releases
2. Place in `plugins/` folder
3. Restart server
4. Configure in `currency.yml`
5. Use `/trade` or `/wallet`

## 🎮 Commands
| Command | Description | Permission |
|---------|-------------|------------|
| `/trade` | Open trading interface | `trade.use.cmd` |
| `/wallet` | Get/access digital wallet | `trade.use.cmd` |



## ! Info
| author | Version | api |
|---------|-------------|------------|
| `Amirxd` | `1.0.0`| `5.0.0` |



## ⚙️ Configuration
### `settings.yml`
```yaml
update_interval: 30
default_volatility: 3.0
save_interval_runs: 4
max_price_change_percent: 5.0
```

### `currency.yml`
```yaml
bitcoin:
  min: 100000
  max: 1000000
  start_price: 160000
  volatility: 3.5
  image: "none"
```

## 📊 API Documentation

### Basic Access
```php
$tradeSystem = TradeSystem::getTradeSystem();
$wallet = $tradeSystem->getWalletManager();
$currency = $tradeSystem->getCurrency();
```

### Wallet Operations
```php
// Check wallet exists
if($wallet->walletExists($playerName)) {
    // Get balance
    $balance = $wallet->getCurrency($playerName, "bitcoin");
    
    // Add currency
    $wallet->addCurrency($playerName, "ethereum", 5.5);
    
    // Remove currency
    $wallet->TakeCurrency($playerName, "solana", 2.0);
}
```

### Currency Operations
```php
// Get currency info
$info = $currency->getCurrency("bitcoin");
$currentPrice = $info["price"];

// Update prices
$currency->updateAllPrices(5.0, true);

// Manually set price
$currency->setNewPrice("bitcoin", 200000);
```

### Form Integration
```php
// Open trading interface
(new MainForm())->MainForm($player);

// Open wallet
(new MainForm())->WalletForm($player);
```

### Transaction Processing
```php
// Programmatic buy/sell
$success = $mainForm->processTransaction($player, "bitcoin", 2.5, "buy");
```

## 🔧 Event System
Wallet items can be detected via:
```php
if($item->getNamedTag()->getTag("wallet") !== null) {
    // This is a wallet item
}
```

## 🚀 Advanced Usage

### Custom Currency Registration
```php
$currency->Currency["customcoin"] = [
    "price" => 10000,
    "old" => 10000,
    "min" => 0,
    "max" => 50000
];
```

### Portfolio Calculation
```php
// Calculate total portfolio value
$walletData = $wallet->getWalletData($playerName);
$totalValue = 0;

foreach($walletData as $currency => $amount) {
    if($currency === "money") {
        $totalValue += $amount;
    } else {
        $price = $currency->getCurrency($currency)["price"] ?? 0;
        $totalValue += ($amount * $price);
    }
}
```

## 📈 Price Algorithm
Prices update using:
1. Random fluctuation based on volatility
2. Momentum from previous changes
3. Min/max boundaries
4. Configurable update intervals

## 🔍 Troubleshooting
- **Prices not updating?** Check `update_interval`
- **Wallet issues?** Verify EconomyAPI is installed
- **Forms not showing?** FormAPI required

## 📄 License
MIT License

---
*For complete code examples and advanced usage, refer to the source code.*