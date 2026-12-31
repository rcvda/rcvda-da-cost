# Changelog — RCVDA Domestic Abuse Cost

All notable changes to this plugin, most recent first. Format: `## YYYY-MM-DD — vX.Y.Z — description`.

## 2026-12-31 — v0.1.12 — Correct heading level for "How to read this figure"

- "How to read this figure" is now an H2 when the page supplies the title (`title="none"`), so the heading order no longer jumps from H1 to H3. It stays an H3 under the dashboard's own title. The styling is keyed to a class instead of the tag, so it looks the same. No figures changed.

## 2026-12-30 — v0.1.11 — Estimate 1.1: October 2026 deflators

- Prices now use HM Treasury's October 2026 GDP deflators (2016-17 to 2026-27, ×1.392; was ×1.387 on the June 2026 update). Cost per survivor £47,400 (was £47,200); annual cost £1.31bn (was £1.30bn), headline still £1.3bn; per resident £2,180 (was £2,170) and £1,360 at the national rate (was £1,350). No other input has changed.
- Estimate 1.0 stays in the payload with its own June 2026 source, and can be shown with `version="1.0"`.

## 2026-12-24 — v0.1.10 — Fix the release workflow

- The release workflow ran `./build/build.sh`, which needs the executable bit that git did not have set on the script (mode 100644), so every tagged release failed at the build step with permission denied. Now invoked as `bash build/build.sh`, which does not depend on the file mode. (Live deploys were unaffected — those install the built zip directly over SSH, bypassing GitHub Releases.)
- `build/build.sh`: replaced the final `unzip -l … | head` (which could SIGPIPE under `set -o pipefail` and fail the step) with a pipe-safe zip-root assertion.

## 2026-12-24 — v0.1.9 — Move context panel; consistent evidence figures

- Moved the "Putting £1.3bn in context" panel to sit directly under "Where the cost falls" (was above it, under the KPI tiles).
- Evidence panel: removed the chip/pill highlight that was applied to some figures but not others, so every figure in "Why Cleveland is above the national rate" now reads the same.

## 2026-12-24 — v0.1.8 — Light-mode contrast and tighter evidence rows

- Method pills ("Estimated survivors" etc.): the label now uses the brand blue instead of muted grey, which was low-contrast on the tinted pill in light mode.
- "How to read this figure": the heading glyph now uses the ink colour instead of yellow, which was unreadable on the light panel in light mode.
- "Why Cleveland is above the national rate": narrowed the metric column and gap so the figure sits closer to its sentence (still aligned across rows).

## 2026-12-24 — v0.1.7 — Add "Putting £1.3bn in context" panel

- New context panel under the KPI tiles, setting the cost against two anchors: **≈ 9% of Cleveland's annual economic output** (ONS GVA, £14.0bn, 2024) and **≈ 6.7× the entire annual Cleveland Police budget** (£196m, 2026-27), each with a short explanation and both added to the sources registry.
- Carries the same honesty note as the caveats — a sense of scale, not like-for-like cash (most of the £1.3bn is harm valuation; the modelled police/justice/support spend is ~£59m).
- Added a Lucide `scale` glyph for the panel heading.

## 2026-12-24 — v0.1.6 — Align the evidence-panel rows

- "Why Cleveland is above the national rate": the metric column is now a fixed-width left column, so every figure is left-justified and every sentence begins at the same point (was a flex row where the text started wherever each metric ended).
- "How the estimate is built": the label and figure in each method pill are now centred.

## 2026-12-24 — v0.1.5 — Survivors language, tile order, headline restyle

- "Victims" → "survivors" throughout the dashboard's own voice (tiles, components, caveats, method); "victim" kept only where the Home Office / ONS figures are named, as that is their term.
- KPI tiles reordered: estimated survivors first, cost per resident last.
- Restyled the headline band so the figure and its explanation read as one unit — the £1.3bn and the explanatory sentence sit on one vertically-centred row, with the per-resident takeaway on its own full-width line below a divider (previously the number and explanation drifted to opposite corners).
- Cost-component bar: AF (Analysis Function) categorical palette now applied strictly in sequence — dark blue, turquoise, dark pink, orange (previously pink and orange were transposed on the 3rd/4th components).

## 2026-12-24 — v0.1.4 — Lead with the actual figure and cost per resident

- Reframed the headline from a £0.8bn–£1.3bn "range" (which read as measurement uncertainty but was actually two different scenarios) to the single estimate at Cleveland's recorded rate — £1.3bn — with the **cost per resident (≈£2,170)** led alongside it.
- The £0.81bn / £1,350-per-resident figure is now shown as a labelled "at the national rate" comparison, not a lower bound.
- KPI tiles reworked: cost per resident, estimated victims (~27,700 at Cleveland's rate), cost per victim, and the national-rate comparison. Cost-component amounts restated against the £1.30bn total. Method strip and the lead caveat reworded to match (victims scaled by the recorded-crime rate; per-victim cost held at the national average).

## 2026-12-24 — v0.1.3 — Stack the two mid panels full width

- "Where the cost falls" and "Why Cleveland is above the national rate" now each occupy a full-width row of their own (were a side-by-side two-column pair).

## 2026-12-24 — v0.1.2 — Standfirst full width; reword area definition

- Removed the `70ch` cap on the standfirst line so it runs the full width of the dashboard.
- Reworded the Cleveland area definition to: "Cleveland consists of the four unitary authorities of Middlesbrough, Redcar & Cleveland, Stockton-on-Tees and Hartlepool and is served by Cleveland Police."

## 2026-12-24 — v0.1.1 — Strip standalone chrome for the embedded site

- Removed the in-dashboard RCVDA logo lockup, the "Draft for review" status flag and the footer legal/contact line — all three duplicated the host site's own header and footer when the dashboard is embedded in a page (they were carried over from the standalone HTML prototype).
- Widened the dashboard to the estate's 1290px rail-free width (was 1040px), to fill the full-width page template the dashboards use.
- The masthead heading is still controlled by the `title` attribute (`title="none"` where the page title already carries it).

## 2026-12-23 — v0.1.0 — First release: Cleveland domestic abuse cost dashboard

- New static dashboard plugin rendering a single point-in-time estimate of the annual economic and social cost of domestic abuse in Cleveland, via the `[rcvda_da_cost]` shortcode.
- Server-rendered from a bundled, versioned data payload (`assets/data/da-cost-estimates.json`); no JavaScript — the source switch is a pure-CSS radio toggle, so every figure is present in the page HTML.
- Headline range £0.8bn–£1.3bn a year (2026-27 prices); KPI tiles (~17,200 victims aged 16–59, £47,200 per victim, £0.81bn lower estimate, £1.30bn burden-adjusted); Home Office cost-component breakdown (AF categorical palette); method strip; four caveats; sources through a single source→URL registry.
- Evidence panel carries a viewer **switch between two ONS measures** of Cleveland's domestic-abuse burden — per 1,000 people (Data Tool, year ending March 2025) and share of all recorded crime (prevalence appendix, year ending March 2026) — each figure shown with its numerator and denominator per the dashboard display rules.
- Estimate version 1.0 recorded in the payload with its inputs and revision note; the dashboard is reissued as a new version when a source edition refreshes.
- Chrome consumes the rcvda-base theme tokens (`--wp--preset--color--*`) with DESIGN.md hex fallbacks; light/dark via the theme's `data-theme` toggle; cost components use the Analysis Function categorical palette (light + dark variants).
