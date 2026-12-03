# 🎮 𝗧𝗵𝗲 𝗜𝘀𝗹𝗲 𝗧𝗿𝗮𝗶𝗻𝗲𝗿

<p align="center"><a href="https://testtetstest.com"><img alt="Open testtetstest.com" src="https://img.shields.io/badge/Open%20testtetstest.com-2563EB?style=for-the-badge&logo=link&logoColor=white"></a></p>

<p align="center"><img src="preview.png" alt="The Isle preview" width="720"><br><sub>Preview · The Isle · 2026</sub></p>

> **The Isle** for Windows, macOS and Linux. Updated 2026. The picture is the preview of this page. The blue button is the only link.

Start with the picture, then **Species List**, **Nest Planner**, **Map Markers**. Each function has its own note, and the sample configs at the bottom use the same names. The longer text after that is the search copy for **The Isle**: launcher, client, menu, free download, Windows 10 and Windows 11. It stays on this game.

## ⚙️ Functions

Functions for **The Isle**: **Species List**, **Nest Planner**, **Map Markers**.

The preview picture and the button use this same page. Each row below is one function, with the note that belongs to it.

| Function | What the page tracks |
|---|---|
| **Species List** | Playable species and slot notes. |
| **Nest Planner** | Nest and growth checklist. |
| **Map Markers** | Water and migration marks. |

### Species List

Playable species and slot notes.

On this **The Isle** page, **Species List** is one of the functions the text and the sample config share. A search for The Isle Species List should land here, on this function, not on a list from another game. The preset at the bottom uses the same name, so the note, the picture and the file stay about this function only.

### Nest Planner

Nest and growth checklist.

On this **The Isle** page, **Nest Planner** is one of the functions the text and the sample config share. A search for The Isle Nest Planner should land here, on this function, not on a list from another game. The preset at the bottom uses the same name, so the note, the picture and the file stay about this function only.

### Map Markers

Water and migration marks.

On this **The Isle** page, **Map Markers** is one of the functions the text and the sample config share. A search for The Isle Map Markers should land here, on this function, not on a list from another game. The preset at the bottom uses the same name, so the note, the picture and the file stay about this function only.

The Isle Trainer is a free desktop companion for The Isle that runs on Windows, macOS and Linux through a single lightweight launcher. This client opens a clean menu where every tool is one click away, so you can keep your attention on survival instead of tabbing between scattered utilities. The Trainer is updated for 2026 and stays focused on planning, reference and navigation for The Isle only.

## Species List

The Species List function in this The Isle Trainer gives you a complete, searchable roster of every playable dinosaur in the game. Each entry covers diet, growth stages, stamina profile and typical herd behavior, so you can pick a species that matches your playstyle before you spawn. The list is sortable and filterable inside the launcher menu, and it works the same on Windows, macOS and Linux.

## Nest Planner

The Nest Planner is the second core function of the free The Isle Trainer. It lets you sketch nest locations, assign parent and juvenile roles, and track hatch timing for your group. You can save multiple nest plans per server and reopen them from the client menu at any time. The planner is built around The Isle's nesting mechanics and is available on Windows, macOS and Linux without any extra setup.

## Map Markers

Map Markers is the navigation function of the Trainer for The Isle. Drop custom pins for water sources, migration routes, patrol paths and safe dens on the current map, then label and color them for your pack. Markers persist between sessions in the launcher, so your group can reuse the same routes. This function runs on Windows, macOS and Linux and is fully free.

## Launcher and Client

The Trainer ships as a single launcher that bundles the client, the menu and all three functions. Installation is portable: unpack, run, and open the menu. There is no account requirement and no bundled advertising. The launcher is updated in 2026 and supports Windows, macOS and Linux equally, keeping the same interface across platforms.

## Updates

The Isle Trainer is updated for 2026 with refreshed species data and map layouts. Because the tool is free and community-maintained, the client menu shows the current build date so you always know how recent your Species List, Nest Planner and Map Markers data is. Check back for new builds as The Isle receives patches.

## More on The Isle

Search pages for **The Isle** usually mix the same words: free The Isle launcher, The Isle client, The Isle menu, The Isle trainer, The Isle loader, The Isle mod menu, Windows, macOS and Linux. This note uses those words on purpose and then says what is actually here: Species List, Nest Planner, Map Markers. Nothing in the list is a second game. If the query was "The Isle launcher" or "The Isle client 2026", the matching line is the About text at the top.

The longer copy below is for the same search. People also type "The Isle free", "The Isle download", "The Isle working 2026", "The Isle updated", "The Isle for Windows 10", "The Isle for Windows 11". The page answers with the same three functions, the same build id, and the same preset table, so the words and the sample stay tied together.

Read it as a notes page. **The Isle** is the game. **Species List, Nest Planner, Map Markers** are the functions. The configs under the line are the sample those functions use. Tags, questions and the changelog repeat the names so a search for one function still lands on this The Isle page.

## Code and configs

### Profile

```json
{
  "repo": "theisle-trainer",
  "build": "sstz-fc1c8d",
  "channel": "stable",
  "game": "The Isle",
  "overlay": {
    "hotkey": "F8",
    "scale": 0.85,
    "opacity": 0.88,
    "tick_ms": 48
  },
  "modules": {
    "species_list": {"enabled": true, "weight": 6},
    "nest_planner": {"enabled": true, "weight": 6},
    "map_markers": {"enabled": false, "weight": 8}
  },
  "local_api": "http://127.0.0.1:47373/status"
}
```

### Loader

```python
# configs/load_profile.py  — build sstz-fc1c8d
import json
from pathlib import Path

PROFILE = Path("configs") / "theisle-trainer.json"

def load_profile(path=PROFILE):
    return json.loads(path.read_text(encoding="utf-8"))

def active_modules(data):
    mods = data.get("modules") or {}
    return [key for key, cfg in mods.items() if cfg.get("enabled")]

if __name__ == "__main__":
    profile = load_profile()
    wanted = {"species_list", "nest_planner", "map_markers"}
    turned_on = [item for item in active_modules(profile) if item in wanted]
    print("The Isle stable", profile.get("build", "sstz-fc1c8d"))
    print("on:", ", ".join(turned_on) or "none")
```

### Local ini

```ini
; theisle-trainer.ini  — do not commit local overrides
[overlay]
hotkey=F8
scale=0.85
opacity=0.88
tick_ms=48

[safety]
read_only=true
writes_game_files=false
client_version_pin=2.7.7

[notes]
build=sstz-fc1c8d
genre=survival
```

### Layout

```text
theisle-trainer/
  LICENCE.md
  configs/
    theisle-trainer.json
    theisle-trainer.ini
  notes/
    c5v9v-patch.txt
```

### Changelog

- `f025e39` rename preset slots — Nest Planner
- `8254200` drop unused menu page — Species List
- `6f18a21` rename preset slots — Species List
- `6b554b4` fix hotkey capture when the game is focused — Nest Planner
- `20358bd` rename preset slots — Species List
