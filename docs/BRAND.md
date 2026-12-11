# Brand colours

Source: `public/images/logo/anl-logo.png` (200×200 PNG). Method: PHP GD pixel count, ignoring transparent pixels and low-saturation pixels (white, grey, background; max−min channel < 40). The remaining pixels were grouped by hue and each group's dominant colour was averaged from its 5 most common bins, to smooth out compression noise.

## Logo colours

| Colour | Hex | Share of coloured logo pixels | Where in the logo |
|---|---|---|---|
| Deep teal-green | `#12524D` | 63.5% | "ANL FOUNDATION" wordmark |
| Orange | `#E86F29` | 36.5% | Arc and figure icon |

The logo has only these two colours, so the hero dot colours (`dot-red`, `dot-blue`, `dot-green`) keep their fallback values.

## Tokens derived

| Token | Hex | How |
|---|---|---|
| `brand-green` | `#12524D` | Main logo colour |
| `brand-green-dark` | `#0F4641` | Green × 0.85 (15% darker) |
| `brand-orange` | `#E86F29` | Second logo colour |
| `brand-orange-dark` | `#BC5A21` | Orange × 0.81: 15% darker (`#C55E23`) only gave 4.20:1, so darkened until white text passes AA |
| `sand` | `#FCEBE1` | 14% tint of orange on white |

## Contrast (WCAG 2.1)

| Pair | Ratio | AA normal text (4.5) | AA large text (3.0) |
|---|---|---|---|
| White on `brand-green` | 8.98 | ✅ | ✅ |
| White on `brand-green-dark` | 10.65 | ✅ | ✅ |
| White on `brand-orange` | 3.12 | ❌ | ✅ |
| White on 15%-darker orange `#C55E23` | 4.20 | ❌ | ✅ |
| White on `brand-orange-dark` | 4.54 | ✅ | ✅ |
| `brand-orange` on `cream` | 2.96 | ❌ | ❌ |
| `brand-orange-dark` on `cream` | 4.31 | ❌ | ✅ |
| `brand-orange-dark` on white | 4.54 | ✅ | ✅ |
| `brand-green` on `cream` | 8.52 | ✅ | ✅ |
| `brand-green` on `sand` | 7.74 | ✅ | ✅ |
| `ink` on `sand` | 14.46 | ✅ | ✅ |
| `muted` on `cream` | 4.84 | ✅ | ✅ |

## Rules that follow

- **Donate and orange buttons:** use `bg-brand-orange-dark` with white text, never `bg-brand-orange`.
- **Orange text:** never `brand-orange`, even for large text (2.96:1 on cream is below the 3:1 large-text minimum). Headline accent words use `brand-orange-dark` (4.31:1 on cream passes as large text). `brand-orange` is for decorative fills only (progress bars, dots).
- **Eyebrows (12px):** orange fails on cream even in the dark shade (4.31). Phase 1 must pick one: eyebrows in `brand-orange-dark` on white sections only, or a darker eyebrow shade on cream sections.
