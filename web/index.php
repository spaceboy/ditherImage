<?php declare(strict_types = 1);

require __DIR__ . '/../vendor/autoload.php';

use Spaceboy\DitherImage\DitherImage;
use Spaceboy\DitherImage\Model\Exceptions\ADitherImageException;

const METHODS = [
    DitherImage::ATKINSON => 'Atkinson',
    DitherImage::BURKES => 'Burkes',
    DitherImage::FLOYD_STEINBERG => 'Floyd-Steinberg',
    DitherImage::JARVIS => 'Jarvis-Judice-Ninke',
    DitherImage::SIERRA2 => 'Sierra 2',
    DitherImage::SIERRA2_4A => 'Sierra 2-4a',
    DitherImage::SIERRA3 => 'Sierra 3',
    DitherImage::STUCKI => 'Stucki',
];

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES);
}

$method = (int) ($_POST['method'] ?? DitherImage::FLOYD_STEINBERG);
$threshold = max(0, min(255, (int) ($_POST['threshold'] ?? 127)));
$black = (string) ($_POST['black'] ?? '#000000');
$white = (string) ($_POST['white'] ?? '#ffffff');
$error = null;
$result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $file = $_FILES['image'] ?? null;
    if ($file === null || $file['error'] !== UPLOAD_ERR_OK) {
        $error = 'Obrázek se nepodařilo nahrát (zkontrolujte, že je vybraný a není příliš velký).';
    } elseif (!isset(METHODS[$method])) {
        $error = 'Neznámá metoda.';
    } else {
        try {
            $data = (string) file_get_contents($file['tmp_name']);
            $image = DitherImage::fromString($data)
                ->setThreshold($threshold)
                ->setBlack($black)
                ->setWhite($white)
                ->dither($method);
            ob_start();
            imagepng($image);
            $result = base64_encode((string) ob_get_clean());
        } catch (ADitherImageException $e) {
            $error = $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="utf-8">
    <title>Dither Image</title>
    <style>
        body { font-family: sans-serif; max-width: 960px; margin: 2em auto; padding: 0 1em; }
        form { display: grid; grid-template-columns: max-content 1fr; gap: .6em 1em; align-items: center; }
        .error { color: #b00020; }
        img { max-width: 100%; image-rendering: pixelated; border: 1px solid #ccc; margin-top: 1em; }
    </style>
</head>
<body>
<h1>Dither Image</h1>
<form method="post" enctype="multipart/form-data">
    <label for="image">Obrázek</label>
    <input type="file" id="image" name="image" accept="image/*" required>

    <label for="method">Metoda</label>
    <select id="method" name="method">
        <?php foreach (METHODS as $id => $name): ?>
            <option value="<?= $id ?>"<?= $id === $method ? ' selected' : '' ?>><?= h($name) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="black">Černá</label>
    <input type="color" id="black" name="black" value="<?= h($black) ?>">

    <label for="white">Bílá</label>
    <input type="color" id="white" name="white" value="<?= h($white) ?>">

    <label for="threshold">Práh: <output id="thresholdValue"><?= $threshold ?></output></label>
    <input type="range" id="threshold" name="threshold" min="0" max="255" value="<?= $threshold ?>"
           oninput="thresholdValue.value = this.value">

    <span></span>
    <button type="submit">Vygenerovat</button>
</form>
<?php if ($error !== null): ?>
    <p class="error"><?= h($error) ?></p>
<?php endif; ?>
<?php if ($result !== null): ?>
    <div>
        <img src="data:image/png;base64,<?= $result ?>" alt="Výsledek">
        <p><a download="dithered.png" href="data:image/png;base64,<?= $result ?>">Stáhnout PNG</a></p>
    </div>
<?php endif; ?>
</body>
</html>
