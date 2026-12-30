# Tactical Combat & Encounter Tracker

A self-contained, single-file web application for running tabletop RPG (TTRPG) combat encounters directly in your browser. Built for Game Masters who want fast initiative management, clear action economy tracking, automated persistent effect timing, and clean session logs-with zero build tools, frameworks, or required servers.

Optionally pairs with a lightweight `save-encounter.php` script for self-hosted JSON encounter backups.

<p align="left">
  <img src="Screenshot_Action-Tracker.png" alt="Tactical Combat Tracker screenshot" width="800" />
</p>

---

## Table of Contents

- [Overview](#overview)
- [Features](#features)
- [Getting Started](#getting-started)
  - [Offline / Local Use](#offline--local-use)
  - [Self-Hosted Setup (with PHP Sync)](#self-hosted-setup-with-php-sync)
- [How to Use](#how-to-use)
  - [Managing Initiative & Ties](#managing-initiative--ties)
  - [Tracking Action Economy](#tracking-action-economy)
  - [Persistent Effects & Conditions](#persistent-effects--conditions)
  - [Combat Log & Snapshots](#combat-log--snapshots)
  - [Keyboard Shortcuts](#keyboard-shortcuts)
- [Exporting & Importing](#exporting--importing)
- [Customization Guide](#customization-guide)
- [Troubleshooting](#troubleshooting)
- [License](#license)

---

## Overview

**Tactical Combat & Encounter Tracker** lives in a single HTML file (`tactical-combat-tracker-v3.html`) styled with Tailwind CSS (via CDN) and powered by vanilla JavaScript. Everything runs client-side with automatic persistence to `localStorage`, so you can open it from a USB drive, bookmark it on a tablet, or host it alongside your campaign notes.

It intentionally omits HP tracking to keep the board uncluttered and system-agnostic-making it equally useful for D&D 5e, Pathfinder, OSR, and custom tabletop systems.

---

## Features

- **Single-File Architecture:** Zero build steps, npm packages, or database dependencies.
- **Dedicated Encounter / Session Header:** Full-width encounter naming bar with dynamic hover tooltips for long titles.
- **Decimal & Tie-Breaker Initiative:**
  - Supports whole and decimal initiative values (e.g., `15.1`, `15.2`) sorted accurately in descending order.
  - Explicit `tieOrder` tracking lets you manually break exact ties with `↑` / `↓` arrows-and keeps your tie resolution intact across auto-sorts and manual sorts.
  - Visual **`Tied Init #N`** badges highlight combatants sharing the same initiative score.
- **Action Economy Tracking:** Toggleable pills for **Action**, **Bonus Action**, **Free Action**, **Reaction**, and **Move** on every combatant, plus a per-combatant action note field.
- **Deterministic Persistent Effects Engine:**
  - Attach conditions/effects with optional source, duration (in rounds or indefinite), saving throw triggers, periodic damage/effect reminders, and mechanical notes.
  - Configurable expiration timing: *End/Start of Target's Turn*, *End/Start of Source's Turn*, *End of Round*, or *Until Saved / Manual*.
  - Built-in quick presets (*Burning, Poisoned, Blessed, Frightened, Concentration, Stunned, Prone, Custom*).
  - Inline toast alerts and combat log entries trigger automatically when effects tick, expire, or require saves.
- **Multi-Round Rewind (`← Prev`):** Maintains timeline checkpoints so stepping backward restores exact round numbers, turn positions, action states, and persistent effect durations.
- **Round-by-Round Combat Log:** Automatic logging of turns, rounds, action ticks, effect triggers, and custom GM notes-filterable by round.
- **Local Snapshots & Exports:**
  - Save/load multiple encounter snapshots in `localStorage`.
  - Export structured **Markdown (`.md`)** logs organized by round for Obsidian, Notion, or campaign wikis.
  - Export and import full encounter state as **JSON**.
- **Optional PHP Sync:** One-click `POST` to a self-hosted `save-encounter.php` endpoint to archive encounter JSON files directly on your server.

---

## Getting Started

### Offline / Local Use

1. Download or clone this repository.
2. Open `tactical-combat-tracker-v3.html` in any modern web browser.
3. That's it-state auto-saves to your browser's `localStorage` as you play.

### Self-Hosted Setup (with PHP Sync)

If you want to back up encounters to disk on your own web server:

1. Upload **both** files to the same directory on a PHP-enabled server:
   - `tactical-combat-tracker-v3.html`
   - `save-encounter.php`
2. Ensure the web server user has write permissions for that directory (the script will automatically create an `encounters/` subfolder on the first save).
3. *(Recommended)* Restrict direct public directory listing/browsing of `encounters/` in your web server config (`.htaccess`, Nginx, etc.) if you don't want saved JSON files publicly visible.

---

## How to Use

### Managing Initiative & Ties

- **Add Combatants:** Enter a name, type (`PC`, `NPC`, or `Monster`), and initiative value (decimals supported), then click **+ Add**.
- **Quick Sample Presets:** Use the one-click sample buttons beneath the form to populate test combatants immediately.
- **Sorting & Tie-Breaking:**
  - Leave **Auto-sort Initiative** checked to keep combatants ordered descending as you add or edit them.
  - Click **Sort Now** to re-sort on demand.
  - Use **↑ / ↓** on any combatant card to adjust order or resolve tied initiatives. The app records your chosen tie order so future sorts respect it.
- **Turn Controls:**
  - **Next Turn (`[N]`):** Advances to the next combatant, triggers end/start-of-turn effects, and refreshes the incoming combatant's actions.
  - **+ Round:** Steps through all remaining turns in the current round to start the next round cleanly.
  - **← Prev:** Rewinds to the previous timeline checkpoint, restoring actions and persistent effects.
  - **Reset Actions:** Clears used action pills and action notes for all combatants without changing the round or turn.
  - **Reset:** Returns to Round 1, Turn 1 and clears action ticks and rewind history (combatants, effects, and logs remain intact).

### Tracking Action Economy

Click any pill (**Action**, **Bonus Action**, **Free Action**, **Reaction**, **Move**) on a combatant card to mark it as used (struck through and dimmed) or available again. Use the note field directly underneath for quick tactical reminders like *Dash*, *Dodge*, or *Readied action*.

### Persistent Effects & Conditions

- Click **+ Attach Effect** in the right-hand panel (or **+ Effect** on a specific combatant card).
- Pick a quick preset or fill in custom fields for duration, expiration timing, saving throw triggers, and periodic effects.
- On active effect cards, you can:
  - **✓ Saved (End Effect):** Removes the effect and logs the successful save.
  - **⚡ Apply Effect Now:** Logs and displays the effect trigger immediately.
  - **-1 Round:** Manually ticks down timed effects.
  - **✕:** Removes the effect.

### Combat Log & Snapshots

- Type tactical notes, rolls, or rulings into the **Combat Log** tab and filter entries by round.
- Switch to **Saved Encounters** to click **Save Snapshot**, load previous snapshots, delete old ones, or manage the **PHP Endpoint Sync** URL.

### Keyboard Shortcuts

| Key | Action |
| :--- | :--- |
| `N` | Advance to Next Turn *(disabled while typing in inputs or when a modal is open)* |
| `Esc` | Close open modal (Attach Effect / Edit Combatant) |

---

## Exporting & Importing

- **Export .md:** Downloads a clean, human-readable Markdown report containing the encounter header, initiative order with action notes, active persistent effects, and chronological round-by-round log.
- **Export JSON:** Downloads the full encounter state as a `.json` file.
- **Import JSON:** Restores an encounter from a previously exported JSON file (also accepts wrapped payloads saved by `save-encounter.php`).

---

## Customization Guide

Because the entire app is inside one HTML file, customizing it is straightforward:

1. **Quick Sample Combatants** - Edit `QUICK_PRESETS` inside the `<script>` tag to match your own party or frequent monsters:
   ```javascript
   const QUICK_PRESETS = {
     fighter: { name: 'Thalia Vance', type: 'PC', initiative: 18 },
     wizard:  { name: 'Orin Duskweaver', type: 'PC', initiative: 13 },
     // Add your own presets here
   };
   ```

2. **Effect / Condition Presets** - Edit `EFFECT_PRESETS` to add system-specific conditions or house rules (e.g., *Blinded*, *Exhaustion*, *Haste*).

3. **Action Economy Types** - Edit `ACTION_KEYS` if your system uses different action categories (e.g., 3-action economy or *Minor / Major / Swift* actions).

4. **Default Starting Encounter** - In `createInitialState()`, replace the sample combatants (`c1`, `c2`, `c3`) and `initialEffects` with your own defaults-or set `const initialEffects = [];` to start with no pre-seeded effects.

5. **PHP Endpoint Path** - Open **Saved Encounters → PHP Endpoint Sync** in the UI to point to a custom path (persisted in `localStorage` under `ttrpg_combat_php_endpoint_v3`).

6. **Styling & Theme** - Tweak the CSS custom properties in `<style>` (`--bg-canvas`, `--bg-surface`, `--accent-amber`, `--text-primary`) or swap Tailwind utility classes directly in the markup.

---

## Troubleshooting

- **`PHP save unavailable (HTTP 404)`**
  - Confirm `save-encounter.php` is uploaded in the **same directory** as the HTML file and matches the exact lowercase filename on Linux servers.
  - Check **Saved Encounters → PHP Endpoint Sync** to ensure the URL field wasn't overridden with a different path.
  - Verify your host isn't blocking `POST` requests to `.php` files via rewrite rules or proxy/CDN routing.
- **Changes not saving locally**
  - Make sure your browser allows `localStorage` for the page (some strict privacy modes clear it on exit).

---

## License

MIT License - feel free to use, modify, and share for your tabletop campaigns.
