# Changelog — RCVDA Domestic Abuse Cost

All notable changes to this plugin, most recent first. Format: `## YYYY-MM-DD — vX.Y.Z — description`.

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
