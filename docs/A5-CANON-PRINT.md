# Canon printer A5 page support (Android)

## ISO A5 reference

| Unit | Width | Height |
|------|------:|-------:|
| millimetres | 148 | 210 |
| inches | 5.83 | 8.27 |
| PostScript points (PPD) | 420 | 595 |
| Android (mils, 1/1000 in) | via `ISO_A5` | via `ISO_A5` |

## How Canon Print Service uses page size

1. Android apps call `PrintManager` with `PrintAttributes` (optional media size).
2. **Canon Print Service** plugin advertises capabilities from driver data / PPD.
3. Job is rendered and sent using the selected media; if the app does not override size, **PPD `*DefaultPageSize`** wins for many paths.

This project sets:

```text
*DefaultPageSize: A5
*DefaultPageRegion: A5
*DefaultImageableArea: A5
*DefaultPaperDimension: A5
```

across all `decoded/assets/driver/ppd/*.ppd` files (57 drivers).

## LBP6030 / LBP6030w

- PPD: `CNPZNLBP6030ZN.ppd`
- Models: LBP6030 / 6040 / 6018L family (Wi‑Fi variant LBP6030w uses the same media table in practice)
- A5 entry:

```ppd
*PageSize A5/A5: "<</PageSize[420 595]/ImagingBBox null/MarginMode 0>>setpagedevice"
*PaperDimension A5/A5: "420 595"
*ImageableArea A5/A5: "14.173 14.173 405.827 580.827"
```

## Android MediaSize

```java
PrintAttributes.MediaSize.ISO_A5
```

Canon plugin media tables also map Letter, Legal, ISO_A4, ISO_A3, JIS_B5, JIS_B4, and custom Canon sizes. A5 remains available even when defaulted.

## SEO phrases this doc targets

- Canon LBP6030w A5 Android print
- Canon Print Service default paper size A5
- ISO_A5 Canon PPD 420 595
- Android print A5 148x210 Canon plugin
