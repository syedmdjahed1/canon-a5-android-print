# Canon A5 Print for Android — LBP6030 / Print Service A5 Setup

**Canon Android Print Service configured for ISO A5 paper** (148 × 210 mm).  
Sideload-ready APK: [`Canon-A5.apk`](./Canon-A5.apk) · Default page size: **A5** on all bundled PPD drivers (including **Canon LBP6030 / LBP6030w**).

> Keywords: Canon A5 print Android, Canon Print Service A5, LBP6030 A5 paper size, Android print ISO_A5, Canon PPD A5, mobile A5 printer setup.

---

## Why this project exists

Stock **Canon Print Service** (`jp.co.canon.android.printservice.plugin`) ships with **A4** as the default page size in CUPS/PPD drivers. Many label, booklet, and regional workflows need **A5** by default—especially with compact lasers like the **Canon LBP6030w**.

This project documents and packages an A5-first driver configuration:

| Item | Value |
|------|--------|
| Paper | ISO **A5** |
| Millimetres | **148 × 210 mm** |
| PostScript points | **420 × 595** |
| Android API | `PrintAttributes.MediaSize.ISO_A5` |
| Imageable area (typical PPD) | `14.173 14.173 405.827 580.827` |
| Package | `jp.co.canon.android.printservice.plugin` |
| Install APK | `Canon-A5.apk` |

---

## Quick install (Android)

1. Uninstall any existing **Canon Print Service** (different signing key).
2. Transfer **`Canon-A5.apk`** via USB, browser, or Drive — **do not** use WhatsApp/WeChat (large APKs often become *“package appears to be invalid”*).
3. Allow *Install unknown apps* for your file manager/browser.
4. Open **Canon-A5.apk** → Install.
5. Settings → Connected devices → Printing → enable **Canon Print Service**.
6. Add printer (e.g. **LBP6030w** on LAN) and confirm paper size **A5**.

```bash
adb uninstall jp.co.canon.android.printservice.plugin
adb install -r Canon-A5.apk
```

---

## A5 support details (Canon PPD)

All **57** driver PPD files under `decoded/assets/driver/ppd/` use:

```ppd
*DefaultPageSize: A5
*DefaultPageRegion: A5
*DefaultImageableArea: A5
*DefaultPaperDimension: A5
*PageSize A5/A5: "<</PageSize[420 595]/ImagingBBox null/MarginMode 0>>setpagedevice"
*PaperDimension A5/A5: "420 595"
```

### Canon LBP6030 / LBP6030w

File: `decoded/assets/driver/ppd/CNPZNLBP6030ZN.ppd`

- Model: Canon LBP6030 / 6040 / 6018L  
- Default page size: **A5**  
- A5 dimensions: **420 × 595** pt  

Works with Android print pipelines that map `ISO_A5` through the Canon print plugin (same family as Niyama Print / system Print dialog when the plugin is enabled).

### Android MediaSize mapping

Canon’s plugin registers standard sizes including:

- `ISO_A5` → driver media id used for A5 jobs  
- `ISO_A4`, `ISO_A3`, Letter, Legal, JIS B4/B5, etc.

With PPD defaults set to A5, new print jobs prefer A5 unless the client app overrides `PrintAttributes`.

---

## Repository layout

```text
Canon-A5.apk                 # Installable A5-default Canon Print Service
decoded/assets/driver/ppd/   # 57 PPD drivers — all DefaultPageSize A5
decoded/AndroidManifest.xml
docs/A5-CANON-PRINT.md       # A5 technical notes
tools/                       # patch scripts (apktool.jar not vendored)
index.html                   # SEO landing page
llms.txt                     # LLM / AI crawler summary
robots.txt / sitemap.xml
```

Local-only (gitignored): full apktool decode (`smali/`, `lib/`), signing keystore, `apktool.jar`.

---

## Rebuild / patch notes

PPDs were patched into the stock plugin and re-signed for sideload. Helper scripts:

- `tools/patch_apk_ppd.php` — replace PPD entries inside an APK  
- `tools/patch_apk_ppd.py` — same (Python)  

Requires Android `build-tools` (`zipalign`, `apksigner`) and a local debug keystore (not published).

---

## Disclaimer

Canon Print Service is © Canon Inc. This repository is for **interoperability / A5 paper-size configuration** research and local sideload. Not affiliated with Canon. Redistribute and use only where you have the right to do so. Sideloaded builds use a **debug signature** — uninstall Play Store builds before installing.

---

## FAQ

**Q: Install fails with “package appears to be invalid”?**  
A: Re-download via browser/USB (not chat apps), uninstall the old Canon plugin first, then install `Canon-A5.apk`.

**Q: Does LBP6030w support A5?**  
A: Yes — tray/driver support includes A5; this package sets A5 as the **default** page size in the Android print plugin PPDs.

**Q: Can apps still print A4?**  
A: Yes. A5 is the default; apps can still request A4/Letter via `PrintAttributes`.
