# RCVDA Domestic Abuse Cost

A WordPress plugin that renders RCVDA's **point-in-time estimate of the annual economic and social cost of domestic abuse in Cleveland**, via the `[rcvda_da_cost]` shortcode.

Unlike the living dashboards in the estate (`rcvda-vcse-sector`, `rcvda-neet`, `rcvda-suspensions-exclusions`), this is a **static dashboard**: a single modelled estimate, not a time series. Its figures are bundled in `plugin/rcvda-da-cost/assets/data/da-cost-estimates.json` and change only on a release. There is **no JavaScript** — the dashboard is server-rendered and the source switch is a pure-CSS radio toggle, so every figure is present in the page HTML.

## Shortcode

```
[rcvda_da_cost]
[rcvda_da_cost title="none"]      // suppress the masthead H1 (page already carries it)
[rcvda_da_cost version="1.1"]     // pin a specific estimate version
```

## The estimate

- Headline range **£0.8bn–£1.3bn a year** (2026-27 prices).
- Built from the Home Office per-victim unit cost (HORR107, £34,015 in 2016/17), uprated to 2026-27 prices on the HM Treasury GDP deflator (October 2026 update, ×1.392), applied to Cleveland's population share of national domestic-abuse victims aged 16–59 (CSEW), then burden-adjusted by Cleveland's local recorded DA-crime rate.
- The evidence panel carries a **viewer switch** between two ONS measures: DA-related crimes *per 1,000 people* (Data Tool, year ending March 2025) and DA as a *share of all recorded crime* (prevalence appendix, year ending March 2026). Every rate carries its numerator and denominator, per the platform display rules.

## Versioning & preservation

The estimate is **versioned**: each entry in the payload carries its version number, date, figures, input provenance and a what-changed note. When a source edition refreshes, the estimate is recomputed and reissued as a new version; earlier versions are preserved. The payload is the citable artefact — see `.zenodo.json` for the deposit metadata.

## Build & release

Source lives in git; releases are tagged `vX.Y.Z` and built by `.github/workflows/release.yml`, which runs `build/build.sh` to package `dist/rcvda-da-cost.zip` (single top-level `rcvda-da-cost/` folder — the zip-root rule). Sites update through Git Updater from the tagged GitHub Release.

Licensed MIT. Published by Redcar & Cleveland Voluntary Development Agency (RCVDA).
