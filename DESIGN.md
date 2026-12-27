---
version: "1.1.0"
name: "SafeDev Technologies"
---

# SafeDev Technologies Design System

## Brand Identity
- **Company Name**: `SafeDev Technologies`
- **Tagline**: `Focus on growth. Leave technology to us.`
- **Location**: `Dhaka, Bangladesh`
- **Contact Email**: `hello@safedevtech.com`
- **Logo Mark**: Geometric lightning-S emblem in Amber Gold (`#fec418`) on Deep Charcoal (`#1e1e1e`), stored at:
  - `assets/inqord/uploads/safedev-logo.png` (512x512 primary header/footer/dashboard logo)
  - `assets/inqord/uploads/safedev-favicon.png` (512x512 favicon)
  - `assets/images/logo/safedev-logo.png` (shared legacy layout logo)
  - `assets/images/safedev-favicon.png` (shared legacy layout favicon)

## Color Tokens

### Brand & Surface Palette (Derived from Logo)
| Token | Value | Role | Contrast Notes |
|---|---|---|---|
| `--base-skin` / `--primary-color` | `#fec418` | Primary brand accent, filled CTA buttons, active highlights | Use `--base-dark` (`#1e1e1e`) text on `#fec418` (10.42:1) |
| `--primary-hover` | `#e5ab00` | Hover state for filled primary surfaces | Use `--base-dark` (`#1e1e1e`) text (8.06:1) |
| `--primary-ink` / `--base-skin-ink` | `#946600` | Accent text, links, kickers, and icons on light/white surfaces | 5.05:1 on `#ffffff`, 4.63:1 on `#f7f5ef` |
| `--primary-ink-hover` | `#734f00` | Hover state for accent text/links on light surfaces | 7.45:1 on `#ffffff` |
| `--base-dark` / `--dark-bg` | `#1e1e1e` | Header, footer, dark sections, headings, dark buttons | `#ffffff` text (16.67:1), `#fec418` accent text (10.42:1) |
| `--dark-elevated` | `#2b2b2b` | Dark cards, hover surfaces, secondary dark panels | `#ffffff` text (14.1:1) |
| `--base-grey` | `#f7f5ef` | Warm off-white alternating section surface | `--base-dark` headings (15.3:1) |
| `--hero-accent-color` | `#fec418` | Highlighted spans inside dark hero banners and `[bracket]` text on dark surfaces | 10.42:1 on `#1e1e1e` |
| `--text-dark` | `#1e1e1e` | Primary body headings & strong labels | — |
| `--text-heading` | `#2b2b2b` | Subheadings | — |
| `--text-muted` | `#5c5952` | Secondary copy on light surfaces | Warm neutral slate |

### Semantic States
- **Success**: `#15803d` (surface `#ecfdf3`)
- **Warning**: `#b45309` (surface `#fffbeb`)
- **Danger**: `#dc2626` (surface `#fef2f2`)
- **Info**: `#0e7090` (surface `#ecfdff`)

## Typography
- **Frontend Display & Body**: `"Inter Tight", "Hind Siliguri", sans-serif` (supports Latin + Bengali scripts)
- **Dashboard**: `"Plus Jakarta Sans", "Hind Siliguri", system-ui, sans-serif`
- **Admin**: `"Hind Siliguri", "Noto Sans Bengali", sans-serif`
- **Scale & Hierarchy**: Hero `clamp(28px, 4vw, 58px)` weight 700; Section headings `clamp(28px, 3.2vw, 46px)` weight 700; Body `15px–16px` line-height `1.55–1.7`.

## Layout, Spacing & Elevation
- Spacing aligned to 4px / 8px increments.
- Cards use `16px–24px` border radius with subtle `1px solid` borders or soft charcoal shadows (`rgba(30, 30, 30, 0.08)`), never zero-blur block shadows.
- Pills (`50px` radius) reserved for buttons, tabs, and badges.

## Contrast & Accessibility Guardrails
- Never place `#ffffff` text on `#fec418` backgrounds (1.60:1 fails WCAG). All `--base-skin` / `--primary-color` filled buttons, badges, and footer strips must use `--base-dark` (`#1e1e1e`) foreground text.
- Never place raw `#fec418` text on `#ffffff` or `#f7f5ef` backgrounds. Use `--primary-ink` (`#946600`) for text/icons/links on light surfaces.
- Preserve minimum 24x24px (44x44px mobile) interactive targets and visible focus rings (`box-shadow: 0 0 0 4px rgba(254, 196, 24, 0.25)`).
