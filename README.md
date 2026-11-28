# ditherImage

PHP knihovna pro ditherování obrázků (převod na dvě barvy, černou a bílou, pomocí rozptylu chyby). K balíčku patří i jednoduché webové rozhraní.

## Požadavky

- PHP 8.0 nebo novější
- rozšíření `ext-gd`
- pro webové rozhraní navíc Docker a Docker Compose

## Instalace

```bash
composer require spaceboy/dither-image
```

Při práci přímo s repozitářem:

```bash
composer install
```

## Použití knihovny

```php
<?php declare(strict_types = 1);

use Spaceboy\DitherImage\DitherImage;
use Spaceboy\DitherImage\Model\Exceptions\ADitherImageException;

require __DIR__ . '/vendor/autoload.php';

try {
    $image = DitherImage::fromPng('input.png')
        ->setThreshold(127)
        ->setBlack('#000')
        ->setWhite('#fff')
        ->dither(DitherImage::JARVIS);

    imagepng($image, 'output.png');
} catch (ADitherImageException $e) {
    echo $e->getMessage() . PHP_EOL;
}
```

### Načtení obrázku

| Metoda | Popis |
|---|---|
| `DitherImage::fromPng(string $fileName)` | načte PNG ze souboru |
| `DitherImage::fromJpeg(string $fileName)` | načte JPEG ze souboru |
| `DitherImage::fromString(string $imageString)` | načte obrázek z řetězce (formát GD pozná sám) |

### Nastavení

| Metoda | Popis | Výchozí |
|---|---|---|
| `setThreshold(int $threshold)` | práh 0–255; pixely s jasem od prahu nahoru jsou bílé | `127` |
| `setBlack(string $color)` | barva „černé“, např. `000`, `#000000` | `000000` |
| `setWhite(string $color)` | barva „bílé“, např. `fff`, `#ffffff` | `ffffff` |

Barvy lze zadat ve tvaru `RGB` nebo `RRGGBB`, volitelně s `#`. Metody jsou řetězitelné.

### Metody ditheringu

Metodu předáte jako argument `dither()`. Výchozí je `DitherImage::FLOYD_STEINBERG`.

| Konstanta | Algoritmus |
|---|---|
| `DitherImage::ATKINSON` | Bill Atkinson |
| `DitherImage::BURKES` | Burkes |
| `DitherImage::FLOYD_STEINBERG` | Floyd–Steinberg |
| `DitherImage::JARVIS` | Jarvis–Judice–Ninke |
| `DitherImage::SIERRA2` | Sierra 2 |
| `DitherImage::SIERRA2_4A` | Sierra 2-4a |
| `DitherImage::SIERRA3` | Sierra 3 |
| `DitherImage::STUCKI` | Stucki |

`dither()` vrací `GdImage`. Pozor: pracuje přímo nad načteným obrázkem (převede ho na stupně šedi a přepíše pixely), takže nad jednou instancí `DitherImage` volejte `dither()` jen jednou; pro další metodu obrázek načtěte znovu.

### Chyby

Všechny výjimky knihovny dědí z `Spaceboy\DitherImage\Model\Exceptions\ADitherImageException`, například při neexistujícím souboru, nečitelném obrázku, neplatné barvě nebo neznámé metodě.

### Příklad

Skript `example/example.php` vytvoří výstup všemi osmi metodami:

```bash
php example/example.php [soubor.png] [práh]
```

Výsledky se uloží do `example/output/`.

## Webové rozhraní

Jednoduchá stránka (`web/index.php`) umožňuje nahrát obrázek, vybrat metodu, barvu černé a bílé a práh. Výsledek zobrazí na stránce a nabídne ke stažení jako PNG.

### Spuštění v Dockeru

1. Nainstalujte závislosti (adresář `vendor/` musí existovat):

   ```bash
   composer install
   ```

2. Spusťte kontejner:

   ```bash
   docker compose up --build
   ```

3. Otevřete v prohlížeči <http://localhost:8080>.

Server naslouchá jen na `127.0.0.1:8080`. Zastavíte ho pomocí `Ctrl+C`, případně `docker compose down`.

### Postup v rozhraní

1. Vyberte obrázek (JPEG, PNG, WebP).
2. Zvolte metodu ditheringu.
3. Nastavte barvu černé a bílé.
4. Posuvníkem nastavte práh (0–255).
5. Klikněte na **Vygenerovat**. Výsledek se zobrazí pod formulářem, odkaz **Stáhnout PNG** ho uloží.

Limity nahrávání jsou v `Dockerfile` nastaveny na 20 MB pro soubor, 24 MB pro celý požadavek a 1 GB paměti. Velké obrázky se zpracovávají několik sekund.

## Vývoj

```bash
composer phpstan         # statická analýza (level 9)
composer phpcodesniffer  # kontrola stylu (PSR1)
composer tests           # php tests/run.php
composer benchmark       # php tests/benchmark.php [šířka] [výška] [počet běhů]
composer example         # php example/example.php
```

## Licence

MIT.
