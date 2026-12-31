# WordPress.org listing assets

Create a `.wordpress-org/` folder in the repo root and put these files in it. They are
uploaded to the SVN `assets/` folder (never into the plugin ZIP). Keep the full set in the folder: a file that is missing from it may be removed from the listing.

| File | Size | Notes |
|---|---|---|
| `banner-772x250.png` | 772 x 250 px | Standard plugin header banner |
| `banner-1544x500.png` | 1544 x 500 px | Retina banner (strongly recommended) |
| `icon-128x128.png` | 128 x 128 px | Plugin icon |
| `icon-256x256.png` | 256 x 256 px | Retina icon |
| `screenshot-1.png` | any, ~1200 px wide | The "You are leaving our website" page |
| `screenshot-2.png` | any, ~1200 px wide | The settings page |

- `png`, `jpg` or `gif` only; keep each file under 1 MB. Don't put README or .gitkeep files in that folder, because everything in it is uploaded.
- The screenshot captions come from `== Screenshots ==` in readme.txt, matched by number.
- Push assets alone with the **Update WordPress.org assets** workflow, no new release needed.
