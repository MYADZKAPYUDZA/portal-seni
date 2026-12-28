---
name: Institut Seni dan Budaya Nusantara
colors:
  surface: '#fcf9f4'
  surface-dim: '#dcdad5'
  surface-bright: '#fcf9f4'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f6f3ee'
  surface-container: '#f0ede9'
  surface-container-high: '#ebe8e3'
  surface-container-highest: '#e5e2dd'
  on-surface: '#1c1c19'
  on-surface-variant: '#56423d'
  inverse-surface: '#31302d'
  inverse-on-surface: '#f3f0eb'
  outline: '#8a726c'
  outline-variant: '#ddc0b9'
  surface-tint: '#a13f26'
  primary: '#a03e25'
  on-primary: '#ffffff'
  primary-container: '#c0563b'
  on-primary-container: '#ffffff'
  inverse-primary: '#ffb4a2'
  secondary: '#615e5a'
  on-secondary: '#ffffff'
  secondary-container: '#e4dfd9'
  on-secondary-container: '#65625e'
  tertiary: '#00696a'
  on-tertiary: '#ffffff'
  tertiary-container: '#008485'
  on-tertiary-container: '#ffffff'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#ffdad2'
  primary-fixed-dim: '#ffb4a2'
  on-primary-fixed: '#3c0700'
  on-primary-fixed-variant: '#812811'
  secondary-fixed: '#e7e1dc'
  secondary-fixed-dim: '#cbc6c1'
  on-secondary-fixed: '#1d1b18'
  on-secondary-fixed-variant: '#494643'
  tertiary-fixed: '#91f3f3'
  tertiary-fixed-dim: '#74d6d7'
  on-tertiary-fixed: '#002020'
  on-tertiary-fixed-variant: '#004f50'
  background: '#fcf9f4'
  on-background: '#1c1c19'
  surface-variant: '#e5e2dd'
typography:
  display-lg:
    fontFamily: Playfair Display
    fontSize: 56px
    fontWeight: '500'
    lineHeight: 64px
    letterSpacing: -0.02em
  display-lg-mobile:
    fontFamily: Playfair Display
    fontSize: 36px
    fontWeight: '500'
    lineHeight: 44px
    letterSpacing: -0.015em
  headline-lg:
    fontFamily: Playfair Display
    fontSize: 40px
    fontWeight: '500'
    lineHeight: 48px
    letterSpacing: -0.015em
  headline-lg-mobile:
    fontFamily: Playfair Display
    fontSize: 28px
    fontWeight: '500'
    lineHeight: 36px
    letterSpacing: -0.01em
  headline-md:
    fontFamily: Playfair Display
    fontSize: 32px
    fontWeight: '400'
    lineHeight: 40px
    letterSpacing: -0.01em
  headline-sm:
    fontFamily: Playfair Display
    fontSize: 24px
    fontWeight: '500'
    lineHeight: 32px
  title-lg:
    fontFamily: Plus Jakarta Sans
    fontSize: 20px
    fontWeight: '600'
    lineHeight: 28px
  title-md:
    fontFamily: Plus Jakarta Sans
    fontSize: 16px
    fontWeight: '600'
    lineHeight: 24px
  body-lg:
    fontFamily: Plus Jakarta Sans
    fontSize: 18px
    fontWeight: '400'
    lineHeight: 30px
  body-md:
    fontFamily: Plus Jakarta Sans
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 26px
  label-lg:
    fontFamily: Plus Jakarta Sans
    fontSize: 14px
    fontWeight: '500'
    lineHeight: 20px
    letterSpacing: 0.02em
  label-sm:
    fontFamily: Plus Jakarta Sans
    fontSize: 12px
    fontWeight: '600'
    lineHeight: 16px
    letterSpacing: 0.06em
rounded:
  sm: 0.125rem
  DEFAULT: 0.25rem
  md: 0.375rem
  lg: 0.5rem
  xl: 0.75rem
  full: 9999px
spacing:
  gutter: 1.5rem
  margin: 3rem
  space-xs: 0.25rem
  space-sm: 0.5rem
  space-md: 1rem
  space-lg: 2rem
  space-xl: 4rem
---

## Brand & Style

This design system establishes a contemplative, authoritative, and culturally rooted digital presence for **Institut Seni dan Budaya Nusantara**. Designed for art patrons, academic researchers, students, and curators, the interface evokes the quiet prestige of a contemporary museum gallery paired with the intellectual rigor of an academic journal.

The visual language blends **Editorial Minimalism** with **Architectural Restraint**:
- **Museum-Grade Focus:** Generous whitespace and uncluttered compositions allow archival photography, exhibition plates, and curatorial essays to command attention.
- **Understated Luxury:** High-contrast editorial typography and warm, tactile neutrals replace decorative flourishes.
- **Editorial Clarity:** Clean hairline dividers and disciplined alignment guide readers effortlessly through long-form scholarship, exhibition schedules, and institutional archives.

## Colors

The palette is anchored in warm, gallery-inspired neutrals that reduce screen glare and honor the tactile warmth of archival paper and natural stone.

- **Canvas & Surfaces (`#FAF7F2`):** Warm cream serves as the primary page background, creating a calm, inviting reading environment. Pure white (`#FFFFFF`) and soft alabaster (`#F4EFE6`) are reserved for elevated exhibition cards and featured academic callouts.
- **Ink & Typography (`#1F1D1A`):** Deep charcoal black provides crisp, high-contrast legibility for headlines and body copy without the harshness of pure `#000000`. Muted charcoal (`#5C574F`) supports secondary metadata, captions, and dates.
- **Terracotta Accent (`#C0563B`):** Used sparingly for primary calls to action, active navigation indicators, curatorial tags, and interactive hover states.
- **Hairline Borders (`#E6DFD5`):** Subtle warm stone defines structural grid lines, section dividers, and card outlines.

## Typography

The typographic hierarchy pairs the expressive, high-contrast elegance of **Playfair Display** with the clean, humanist clarity of **Plus Jakarta Sans**.

- **Editorial Voice:** `Playfair Display` is reserved for exhibition titles, hero statements, and section headings. Its classic proportions lend literary authority and cultural gravitas.
- **Academic & UI Clarity:** `Plus Jakarta Sans` handles all long-form essays, navigation, form controls, and archival metadata. Generous line heights (`26px`–`30px` for body text) ensure effortless reading across dense academic content.
- **Uppercase Micro-Labels:** `label-sm` is styled in uppercase with `0.06em` letter spacing for exhibition dates, gallery room numbers, and academic categories.
- **Responsive Scaling:** Display and large headline roles automatically step down to `display-lg-mobile` and `headline-lg-mobile` below `768px` to preserve balanced line lengths on smaller viewports.

## Layout & Spacing

The layout uses a **12-column fluid grid** anchored within a **1366px maximum container width**, ensuring editorial compositions remain balanced and readable on wide desktop monitors.

- **Desktop (`>= 1024px`):** 12 columns with `24px` (`1.5rem`) gutters and `48px` (`3rem`) outer margins. Long-form academic articles are constrained to 7 or 8 columns to maintain an optimal 65–75 character line length.
- **Tablet (`768px – 1023px`):** Collapses to an 8-column grid with `24px` gutters and `32px` outer margins. Multi-column exhibition grids reflow from 3–4 columns down to 2 columns.
- **Mobile (`< 768px`):** Uses a 4-column grid with `16px` gutters and `20px` outer margins. Side-by-side editorial blocks stack vertically with generous `space-lg` (`2rem`) vertical rhythm.
- **Breathing Room:** Sections are separated by `space-xl` (`4rem`) or greater to reinforce the unhurried, gallery-like pacing of the interface.

## Elevation & Depth

Visual hierarchy is achieved through **low-contrast outlines** and **tonal surface layering** rather than heavy drop shadows.

- **Hairline Dividers:** `1px solid #E6DFD5` borders define structural boundaries, separate editorial columns, and frame archival metadata without visual noise.
- **Tonal Layering:** Pure white (`#FFFFFF`) cards sit gently atop the warm cream (`#FAF7F2`) canvas, creating subtle, natural separation.
- **Floating Overlays:** Modals, dropdown menus, and sticky navigation drawers use a `1px solid #E6DFD5` border paired with a soft, diffused ambient shadow (`0 12px 32px rgba(31, 29, 26, 0.06)`) to establish clear foreground priority.

## Shapes

The design system adopts a **Soft (`1`)** shape language (`0.25rem` base radius, `0.5rem` for `rounded-lg`, `0.75rem` for `rounded-xl`). This architectural restraint keeps photography frames, academic cards, and buttons crisp and gallery-appropriate while subtly softening sharp digital corners.

## Components

- **Buttons:**
  - *Primary:* Solid terracotta (`#C0563B`) background with warm cream (`#FAF7F2`) text, `0.25rem` radius, `label-lg` typography, and `12px 24px` padding. Darkens slightly on hover (`#A84830`).
  - *Secondary:* Transparent background with `1px solid #1F1D1A` border and charcoal text, transitioning to a subtle `#F4EFE6` fill on hover.
  - *Editorial Link:* Text-only with a `1px` terracotta underline that expands or shifts on hover.
- **Chips & Tags:** Compact `0.25rem` rounded badges with `1px solid #E6DFD5` borders and `#F4EFE6` backgrounds, using `label-sm` uppercase text for exhibition categories (e.g., *Seni Rupa*, *Arsip*, *Simposium*).
- **Cards (Exhibition & Academic):** Pure white (`#FFFFFF`) surface with `1px solid #E6DFD5` border and `0.5rem` (`rounded-lg`) corners. Exhibition cards feature edge-to-edge museum photography at the top, followed by generous `space-md` (`1rem`) to `space-lg` (`2rem`) internal padding, `Playfair Display` titles, and `label-sm` date/location metadata.
- **Lists:** Clean vertical stacks separated by `1px solid #E6DFD5` hairline dividers, ideal for lecture schedules, faculty directories, and archival indices.
- **Input Fields:** `#FFFFFF` background, `1px solid #E6DFD5` border, `0.25rem` radius, and `12px 16px` padding. Focus states transition the border to `#C0563B` without heavy glow rings.
- **Checkboxes & Radio Buttons:** `1px solid #5C574F` outlines on `#FFFFFF` backgrounds; checked states fill with `#C0563B` and crisp `#FAF7F2` indicators.
- **Curatorial Metadata Blocks:** Structured two-column key-value pairs separated by hairline rules for artwork provenance, dimensions, medium, and academic citations.