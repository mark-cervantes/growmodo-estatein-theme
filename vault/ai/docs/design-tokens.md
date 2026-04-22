# Design Tokens — Estatein / Growmodo

Source of truth: `figma-local_*` reads from page `45:2` (`🌈 Design`) and guide page `301:2` (`🚀 Guide`).

## Core palette

### Base / surfaces

- `--color-base`: `#141414`
- `--color-surface`: `#1A1A1A`
- `--color-surface-2`: `#262626`
- `--color-surface-3`: `#333333`
- border stroke sampled from shared UI frames: `#262626`

### Primary purple ladder

- `#703BF7`
- `#8254F8`
- `#946CF9`
- `#A685FA`
- `#DBCEFD`
- `#EDE7FE`
- `#F4F0FE`
- `#FBFAFF`

### White / neutral ladder

- `#FFFFFF`
- `#FCFCFD`
- `#F7F7F8`
- `#F1F1F3`
- `#E4E4E8`

### Grey ladder

- `#141414`
- `#1A1A1A`
- `#262626`
- `#333333`
- `#4D4D4D`
- `#666666`
- `#808080`
- `#999999`

## Typography

## Live UI font family

- Primary live UI family: `Urbanist`
- Weight samples observed:
  - `Medium`
  - `SemiBold`

### Sampled live UI sizes

- Desktop banner/nav/button text: `Urbanist Medium 18px`
- Desktop section heading (`Featured Properties`): `Urbanist SemiBold 48px`
- Desktop body paragraph: `Urbanist Medium 18px`
- Mobile button text: `Urbanist Medium 14px`

### Guide/documentation typography

- Guide section heading: `Inter Semi Bold 34px`
- Guide section body: `Inter Regular 18px`
- Color subsection heading: `Inter Semi Bold 38px`

Implementation decision: **use Urbanist for the site UI**. Inter appears to belong to the template guide / documentation layer, not the live page chrome.

## Spacing / layout

- Shared canvas background: `#141414`
- Shared banner/nav fills: `#1A1A1A`
- Shared section border stroke: `#262626`
- Home desktop frame: `1920 × 5196`
- Home laptop frame: `1440 × 4074`
- Home mobile frame: `390 × 4882`
- Sampled desktop content width container: `1596px`

## Breakpoints

### Figma-native design breakpoints

- Desktop: `1920px`
- Laptop: `1440px`
- Mobile: `390px`

### Project QA breakpoints

- `375px`
- `768px`
- `1024px`
- `1440px`

Implementation decision: preserve the 1440/390 design intent while ensuring layouts remain stable at the sprint QA widths of 375/768/1024/1440.

## Component observations

- Header structure:
  - banner + navigation bar
  - dark surfaces with subtle border outlines
  - nav + CTA text in white on dark background
- Footer structure:
  - brand/newsletter zone on left
  - 5-column links zone on desktop
  - bottom legal + social strip on darker surface
- CTA strip:
  - title `Start Your Real Estate Journey Today`
  - body text in muted gray
  - single filled purple CTA button

## Implementation notes

- Use CSS custom properties for all color roles and spacing roles
- Keep live UI weights mostly `500` and `600`
- Prefer large-radius cards on dark surfaces with subtle borders
- Primary buttons use `#703BF7`; secondary buttons use `#1A1A1A` with `#262626` border
