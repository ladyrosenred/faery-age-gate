# 🔞 Faery Age Gate

WordPress plugin 18+ tartalmak valódi védelmére. A védett cikkek tartalma **egyáltalán nem kerül kiküldésre** amíg a látogató nem igazolja életkorát.

## ✨ Funkciók

- **Backend-szintű védelem** - A cikk HTML-je nem jelenik meg a forráskódban (F12) sem
- **User-friendly** - Egyszerű checkbox a bejegyzés szerkesztőben
- **Gutenberg & Klasszikus szerkesztő** - Mindkettővel működik
- **Cookie alapú megjegyzés** - Beállítható időtartam (session vagy X nap)
- **Modern, reszponzív UI** - Szép age gate oldal
- **Admin beállítások** - Szövegek, színek, cookie időtartam testreszabása
- **Elementor támogatás** - Saját sablon készítése Elementorban
- **Globális age gate** - Opcionálisan az egész weboldal védelme
- **Többnyelvű** - Magyar és angol nyelv támogatás (WP nyelv alapján)

## � Követelmények

| Követelmény | Minimum verzió |
|-------------|----------------|
| WordPress | 5.0+ |
| PHP | 7.4+ |
| Elementor (opcionális) | 3.0+ |

## �📦 Telepítés

1. Töltsd fel a `faery-age-gate` mappát a `/wp-content/plugins/` könyvtárba
2. Aktiváld a plugint a WordPress admin felületen
3. Kész! 🎉

## 🎯 Használat

### Bejegyzés védése
1. Nyiss meg egy bejegyzést szerkesztésre
2. A jobb oldalsávban keresd a **"🔞 Age Rating"** meta boxot
3. Pipáld be a **"This is 18+ content"** checkboxot
4. Mentsd el a bejegyzést

A védett cikkek a bejegyzéslistában 🔞 ikonnal jelennek meg.

### Beállítások
**Beállítások → 🔞 Age Gate** menüpont alatt:
- **Globális Age Gate** - Az egész weboldal védelme egyetlen kattintással
- **Általános** - Minimum életkor, cookie időtartam, redirect URL
- **Szövegek** - Cím, alcím, figyelmeztetés, gombok feliratai
- **Színek** - Háttér és gomb színek
- **Elementor** - Egyedi sablon kiválasztása

### Globális vs. Egyedi védelem

| Mód | Leírás |
|------|--------|
| **Globális** | Az egész weboldal védett - minden oldal előtt megjelenik az age gate |
| **Egyedi** | Csak a megjelölt bejegyzések védettek (meta box checkbox) |

A globális mód felülírja az egyedi beállításokat.

## 🎨 Elementor integráció

Ha Elementort használsz, készíthetsz saját age gate sablont:

1. **Elementor → Sablonok** → Új sablon létrehozása
2. Tervezd meg az age gate oldalt tetszés szerint
3. Használd a **[fa_age_gate_form]** shortcode-ot a gombok helyén
4. Mentsd el a sablont
5. **Beállítások → Age Gate → Elementor Template** → válaszd ki a sablont

### Elérhető shortcode-ok
| Shortcode | Leírás |
|-----------|--------|
| `[fa_age_gate_form]` | Mindkét gomb (Confirm + Deny) |
| `[fa_age_gate_confirm_btn]` | Csak az "Elmúltam 18" gomb |
| `[fa_age_gate_deny_btn]` | Csak a "Nem múltam el 18" gomb |

### Elementor Widget
Ha Elementor aktív, az **Age Gate Form** widget is elérhető a widget listában, teljes stílus testreszabással.

## 🔧 Működés

### Frontend
- 18+ cikkre kattintva az age gate oldal jelenik meg
- **"Elmúltam 18 éves"** → Cookie mentése, cikk megjelenítése
- **"Nem múltam el 18 éves"** → Redirect a beállított URL-re

### Backend logika
- `template_redirect` hook-on fut (a téma előtt)
- Ha védett a cikk ÉS nincs cookie → age gate sablon + `exit`
- A cikk tartalma **sosem** kerül kiküldésre védetlen állapotban

## 📁 Fájlstruktúra

```
faery-age-gate/
├── faery-age-gate.php              # Fő plugin fájl
├── includes/
│   ├── class-age-gate.php          # Fő logika (template redirect, cookie)
│   ├── class-meta-box.php          # Admin meta box
│   ├── class-settings.php          # Admin beállítások oldal
│   ├── class-elementor.php         # Elementor integráció
│   └── widgets/
│       └── class-age-gate-widget.php  # Elementor widget
├── templates/
│   └── age-gate.php                # Age gate oldal sablon
├── assets/
│   └── css/
│       └── age-gate.css            # Stílusok
├── languages/
│   ├── faery-age-gate.pot          # Fordítási sablon
│   └── faery-age-gate-hu_HU.po     # Magyar fordítás
└── README.md
```

## 🗄️ Adatmodell

### Post Meta
- **Kulcs:** `_fa_age_restricted`
- **Érték:** `'1'` ha védett, egyébként üres

### Options
- **Kulcs:** `fa_age_gate_options`
- **Értékek:** `min_age`, `cookie_days`, `redirect_on_deny`, szövegek, színek, `elementor_template_id`

### Cookie
- **Név:** `fa_age_verified_18`
- **Érték:** `'1'`
- **Érvényesség:** Beállítható (alapértelmezett: 30 nap, 0 = session)
- **Beállítások:** `httponly`, `samesite=Lax`, `secure` (SSL esetén)

## � Changelog

### 1.0.1 - 2026-02-19
**Bugfix:**
- Javítva: Elementor szerkesztő hozzáférés globális age gate mód esetén
  - Korábban globális védelem mellett nem lehetett Elementorral szerkeszteni az oldalakat
  - Hozzáadva `is_edit_mode()` ellenőrzés a `maybe_show_age_gate()` függvényhez

### 1.0.0 - 2026-02-19
- Kezdeti kiadás

## �🚀 Tervezett fejlesztések

- [ ] Több korhatár támogatása (16+, 18+, 21+)
- [ ] Kategória alapú védelem
- [ ] Template override támogatás (theme-ből)
- [ ] Gutenberg sidebar panel
- [ ] REST API endpoints

## 📄 Licensz

GPL v2 or later

## 💜 Készítette

Web in Spiration - [in-spiration.hu](https://in-spiration.hu)
