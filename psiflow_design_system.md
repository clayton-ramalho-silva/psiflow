---
name: "PsiFlow"
description: "Minimalist, welcoming, and trustworthy clinical management design system for early-career psychologists and psychoanalysts."
---

## Overview

PsiFlow is a clinical practice management SaaS crafted for early-career psychologists and psychoanalysts in Brazil. The visual language balances clinical credibility and regulatory rigor (CFP resolutions, LGPD data minimization, Receita Saúde) with warmth, serenity, and emotional safety.

The aesthetic combines **Minimalism** and **Corporate / Modern** clarity: generous whitespace, calm slate-blue and botanical mint-green tones, soft neutral surfaces, rounded card geometry (`rounded-xl`), and subtle ambient shadows (`shadow-sm`). Instructional empty states and clear visual hierarchy guide new practitioners without overwhelming them.

## Colors

The palette pairs a serene slate-blue primary (`#01536B`) that communicates trust and confidentiality with a botanical mint-sage secondary (`#2B6957`) evoking mental health and balance. Warm amber (`#8A4B00` / `#FFF3E0`) is reserved strictly for regulatory attention banners (such as pending clinical notes under Resolução CFP 01/2009), while crisp neutrals keep the workspace calm and legible.

- **Primary:** Deep slate-blue for primary actions, active navigation states, and key clinical CTAs.
- **Secondary:** Botanical sage-green for confirmed sessions, completed compliance steps, and positive status indicators.
- **Tertiary / Warning:** Warm amber-ochre reserved for regulatory alerts, pending receipts, and attention banners.
- **Surfaces:** Cool off-white canvas (`#F8F9FF`) with pure white elevated cards (`#FFFFFF`) and soft blue-gray containers (`#EFF4FF`) for subtle grouping.

```yaml
colors:
  primary: "#01536B"
  on-primary: "#FFFFFF"
  primary-container: "#E0F4FF"
  on-primary-container: "#003546"
  secondary: "#2B6957"
  on-secondary: "#FFFFFF"
  secondary-container: "#D8F5EA"
  on-secondary-container: "#0A5040"
  tertiary: "#6D430D"
  on-tertiary: "#FFFFFF"
  tertiary-container: "#FFEEE0"
  on-tertiary-container: "#492900"
  warning: "#8A4B00"
  on-warning: "#FFFFFF"
  warning-container: "#FFF3E0"
  on-warning-container: "#4D2800"
  error: "#BA1A1A"
  on-error: "#FFFFFF"
  error-container: "#FFDAD6"
  on-error-container: "#93000A"
  background: "#F8F9FF"
  on-background: "#0B1C30"
  surface: "#F8F9FF"
  surface-container-lowest: "#FFFFFF"
  surface-container-low: "#EFF4FF"
  surface-container: "#E5EEFF"
  surface-container-high: "#DCE9FF"
  on-surface: "#0B1C30"
  surface-variant: "#DCE4E9"
  on-surface-variant: "#40484C"
  outline: "#70787D"
  outline-variant: "#C0C8CD"
```

## Typography

**Plus Jakarta Sans** anchors all headings, metric values, and card titles with friendly geometric warmth, while **Open Sans** handles body copy, clinical notes, and form labels for effortless legibility. **Sometype Mono** is used for patient codes (e.g., `P-0042`), session timestamps, and regulatory identifiers.

```yaml
typography:
  display-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.5px
  display-md-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 20px
    fontWeight: 700
    lineHeight: 28px
    letterSpacing: -0.2px
  headline-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  title-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 22px
    letterSpacing: 0px
  body-md:
    fontFamily: "Open Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 21px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Open Sans"
    fontSize: 12px
    fontWeight: 400
    lineHeight: 18px
    letterSpacing: 0.1px
  label-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  mono-sm:
    fontFamily: "Sometype Mono"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0px
```

## Layout & Spacing

PsiFlow uses a **Mobile-First Responsive Grid** that scales from a single-column stacked layout on mobile (`390px`) to a spacious 12-column dashboard layout (`max-width: 1280px`) on desktop, with a persistent top navigation bar on desktop and a compact header with quick drawer/nav on mobile. Spacing follows a strict `4px` / `8px` base rhythm.

```yaml
spacing:
  xs: 4px
  sm: 8px
  md: 16px
  lg: 24px
  xl: 32px
  2xl: 48px
```

## Elevation & Depth

Hierarchy relies on **tonal surface layering** paired with **subtle ambient shadows** (`shadow-sm`) and whisper-quiet hairline borders (`outline-variant`). Primary cards sit on `surface-container-lowest` (`#FFFFFF`) over the cool `background` (`#F8F9FF`), creating calm separation without heavy drop shadows or visual noise.

## Shapes

All cards, banners, and containers use welcoming rounded corners (`rounded-xl` at `12px`), while buttons, inputs, and status badges use `rounded-lg` (`8px`) or `rounded-full` (`9999px`) pills for status chips.

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  lg: 10px
  xl: 12px
  2xl: 16px
  full: 9999px
```

## Motion & Micro-interaction

Interactions are calm, responsive, and restrained. Hover and focus transitions complete within `150ms` using `ease-out`, while drawers and modals enter smoothly over `220ms`. Nothing bounces or loops decoratively, respecting `prefers-reduced-motion`.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Tone of voice:** Acolhedor, claro e profissional (welcoming, clear, and reassuring—never bureaucratic or intimidating).
- **Capitalisation:** Sentence case for headings, buttons, and status labels (e.g., "Registrar agora", "Abrir prontuário").
- **Terminology:** Use "paciente" (or "atendimento/sessão"), "prontuário", "evolução", and "recibo Receita Saúde" consistently. Never expose raw patient names in public/notification contexts when initials or internal codes (`P-0042`) protect privacy.
- **Button labels:** Action-oriented verb phrases ("Cadastrar paciente", "Gerar recibo Receita Saúde", "Registrar agora").
- **Numbers & dates:** Brazilian Portuguese formatting (`R$ 150,00`, `03/12/2026`, `14:00`).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Banner** → `@components/banner.html` — `banner-info`, `banner-with-action`, `banner-dismissible`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
