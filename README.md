# Veneer & Vogue Art Collective: Website

| Folder | What it is |
| --- | --- |
| `website/` | **The real store** (PHP 8.1+): shop, cart, checkout, Razorpay, admin. This is what gets uploaded to Hostinger. See `website/README.md`. |
| `demo/` | **Static client preview** (plain HTML, no server needed). Open `demo/index.html`. Cart works; checkout and forms are simulated. |
| `tools/export-demo.php` | Regenerates `demo/` from the live site running locally. |
| `Start Website.bat` | Windows: starts the local preview at http://localhost:8000 (needs portable PHP in `tools/php/`). |

## Run locally
1. Download PHP 8.3 (NTS x64 zip) from https://windows.php.net/download and extract it to `tools/php/`.
2. Copy `php.ini-development` to `php.ini` and enable `extension_dir = "ext"`, `extension=pdo_sqlite`, `extension=curl`, `extension=mbstring`, `extension=openssl`.
3. Double-click `Start Website.bat`.

## Rebuild the demo
With the local site running: `tools\php\php.exe -c tools\php\php.ini tools\export-demo.php`
