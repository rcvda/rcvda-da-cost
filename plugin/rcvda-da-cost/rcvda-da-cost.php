<?php
/**
 * Plugin Name:       RCVDA Domestic Abuse Cost
 * Description:       Static dashboard estimating the annual economic and social cost of domestic abuse in Cleveland, via the [rcvda_da_cost] shortcode. A single point-in-time modelled estimate (not a living time series), server-rendered from a bundled, versioned data payload, with a viewer switch between two ONS recorded-crime measures. Headline range plus KPI tiles, cost-component breakdown, evidence panel, method strip, caveats and a sources registry. Figures are reissued as new estimate versions when the inputs refresh; the payload is the citable artefact (see .zenodo.json).
 * Version:           0.1.12
 * Author:            RCVDA
 * License:           MIT
 * Text Domain:       rcvda-da-cost
 * Update URI:        https://github.com/rcvda/rcvda-da-cost
 * Primary Branch:    main
 * Release Asset:     true
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'RCVDA_DA_COST_VER', '0.1.12' );
define( 'RCVDA_DA_COST_URL', plugin_dir_url( __FILE__ ) );
define( 'RCVDA_DA_COST_DIR', plugin_dir_path( __FILE__ ) );

/**
 * Register (not enqueue) the stylesheet. Enqueued on demand by the shortcode.
 * This dashboard is static and non-interactive (the source switch is pure CSS),
 * so it ships no JavaScript: the figures are rendered into the page HTML, which
 * keeps them readable with scripting off and present for assistive technology.
 */
function rcvda_da_cost_register_assets() {
	wp_register_style(
		'rcvda-da-cost',
		RCVDA_DA_COST_URL . 'assets/css/da-cost.css',
		array(),
		RCVDA_DA_COST_VER
	);
}
add_action( 'init', 'rcvda_da_cost_register_assets' );

/**
 * Load the bundled estimate payload and return the version to render.
 * Defaults to the version named in current_version, else the last in the list.
 */
function rcvda_da_cost_load( $want_version = '' ) {
	$path = RCVDA_DA_COST_DIR . 'assets/data/da-cost-estimates.json';
	if ( ! is_readable( $path ) ) {
		return null;
	}
	$raw = file_get_contents( $path );
	$data = json_decode( $raw, true );
	if ( ! is_array( $data ) || empty( $data['versions'] ) ) {
		return null;
	}
	$want = $want_version ? $want_version : ( isset( $data['current_version'] ) ? $data['current_version'] : '' );
	$chosen = null;
	foreach ( $data['versions'] as $v ) {
		if ( $want && isset( $v['version'] ) && (string) $v['version'] === (string) $want ) {
			$chosen = $v;
			break;
		}
	}
	if ( ! $chosen ) {
		$chosen = end( $data['versions'] );
	}
	$data['_chosen'] = $chosen;
	return $data;
}

/**
 * Inline Lucide icon (per WEB.md: Lucide glyphs, 1.5 stroke, currentColor).
 * Decorative by default (aria-hidden); pass $label to make it meaningful.
 */
function rcvda_da_cost_icon( $name, $size = 16, $label = '' ) {
	$paths = array(
		'pound'    => '<path d="M18 7c0-5.333-8-5.333-8 0"/><path d="M10 7v14"/><path d="M6 21h12"/><path d="M6 13h10"/>',
		'building' => '<rect width="16" height="20" x="4" y="2" rx="2"/><path d="M9 22v-4h6v4"/><path d="M8 6h.01"/><path d="M16 6h.01"/><path d="M12 6h.01"/><path d="M12 10h.01"/><path d="M12 14h.01"/><path d="M16 10h.01"/><path d="M16 14h.01"/><path d="M8 10h.01"/><path d="M8 14h.01"/>',
		'pin'      => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
		'info'     => '<circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/>',
		'alert'    => '<path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/>',
		'history'  => '<path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M12 7v5l4 2"/>',
		'external' => '<path d="M15 3h6v6"/><path d="M10 14 21 3"/><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h6"/>',
		'scale'    => '<path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/><path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/><path d="M7 21h10"/><path d="M12 3v18"/><path d="M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2"/>',
	);
	$d = isset( $paths[ $name ] ) ? $paths[ $name ] : '';
	$a11y = $label ? ' role="img" aria-label="' . esc_attr( $label ) . '"' : ' aria-hidden="true" focusable="false"';
	return '<svg class="dc-ic" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"' . $a11y . '>' . $d . '</svg>';
}

/** Allowed inline tags inside authored data strings. */
function rcvda_da_cost_kses( $s ) {
	return wp_kses( (string) $s, array( 'b' => array(), 'strong' => array(), 'br' => array() ) );
}

/**
 * Render one source citation through the registry, as a link where a URL exists
 * and plain (flagged) text where it does not (display-rule: never a faked link).
 */
function rcvda_da_cost_source( $key, $registry ) {
	if ( ! isset( $registry[ $key ] ) ) {
		return '';
	}
	$label = isset( $registry[ $key ]['label'] ) ? $registry[ $key ]['label'] : $key;
	$url   = isset( $registry[ $key ]['url'] ) ? $registry[ $key ]['url'] : '';
	if ( $url ) {
		return '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . esc_html( $label ) . '</a>';
	}
	return esc_html( $label ) . ' <span class="dc-unlinked">(no public link)</span>';
}

/**
 * [rcvda_da_cost version="" title=""]
 *   version — estimate version to render (default: the payload's current_version).
 *   title   — masthead heading ("none" suppresses the H1 for pages that already carry it).
 */
function rcvda_da_cost_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'version' => '',
			'title'   => '',
		),
		$atts,
		'rcvda_da_cost'
	);

	$data = rcvda_da_cost_load( trim( $atts['version'] ) );
	if ( ! $data ) {
		return '<div class="rcvda-da-cost"><p class="dc-err">The domestic abuse cost estimate could not be loaded.</p></div>';
	}
	wp_enqueue_style( 'rcvda-da-cost' );

	$v        = $data['_chosen'];
	$registry = isset( $data['source_registry'] ) ? $data['source_registry'] : array();
	$area     = isset( $data['area'] ) ? $data['area'] : 'Cleveland';

	$title = $atts['title'];
	if ( 'none' === strtolower( trim( $title ) ) ) {
		$title = '';
	} elseif ( '' === $title ) {
		$title = 'The cost of domestic abuse in ' . $area;
	}
	// Sections sit directly under the page's own title when the masthead is suppressed.
	$sub = $title ? 'h3' : 'h2';

	static $n = 0;
	$n++;
	$id  = 'dc' . $n;
	$h   = function ( $s ) { return esc_html( $s ); };
	$k   = 'rcvda_da_cost_kses';

	ob_start();
	?>
	<div class="rcvda-da-cost" id="rcvda-da-cost-<?php echo esc_attr( $id ); ?>">
	  <div class="dc-wrap">

	    <?php if ( ! empty( $v['status'] ) ) : ?>
	    <div class="dc-top">
	      <span class="dc-flag"><?php echo $h( $v['status'] ); ?> &middot; <?php echo $h( date_i18n( 'd/m/Y', strtotime( $v['date'] ) ) ); ?></span>
	    </div>
	    <?php endif; ?>

	    <?php if ( $title ) : ?><h2 class="dc-h1"><?php echo $h( $title ); ?></h2><?php endif; ?>
	    <p class="dc-lede">An estimate of the annual economic and social cost of domestic abuse across the Cleveland area, in <?php echo $h( $v['price_basis'] ); ?> prices.</p>
	    <?php if ( ! empty( $data['area_definition'] ) ) : ?><p class="dc-geo"><?php echo $h( $data['area_definition'] ); ?></p><?php endif; ?>

	    <?php if ( ! empty( $v['headline'] ) ) : $hd = $v['headline']; ?>
	    <div class="dc-headline">
	      <div class="dc-hl-row">
	        <div class="dc-big"><?php echo $h( $hd['big'] ); ?><small><?php echo $h( $hd['unit'] ); ?></small></div>
	        <div class="dc-cap"><?php echo $k( $hd['caption'] ); ?></div>
	      </div>
	      <?php if ( ! empty( $hd['per_resident'] ) ) : ?><div class="dc-perres"><?php echo $h( $hd['per_resident'] ); ?> <b><?php echo $h( $hd['per_resident_label'] ); ?></b></div><?php endif; ?>
	    </div>
	    <?php endif; ?>

	    <div class="dc-grid dc-tiles">
	      <?php foreach ( $v['kpis'] as $t ) : ?>
	      <div class="dc-card dc-tile"><div class="dc-tk"><?php echo $h( $t['k'] ); ?></div><div class="dc-tv tnum"><?php echo $h( $t['v'] ); ?></div><div class="dc-tn"><?php echo $h( $t['n'] ); ?></div></div>
	      <?php endforeach; ?>
	    </div>

	    <div class="dc-grid dc-two">
	      <div class="dc-card">
	        <p class="dc-ch"><?php echo rcvda_da_cost_icon( 'pound', 18 ); ?> Where the cost falls</p>
	        <div class="dc-bar" role="img" aria-label="<?php
	          $al = array();
	          foreach ( $v['components'] as $c ) { $al[] = $c['label'] . ' ' . $c['pct'] . '%'; }
	          echo esc_attr( 'Cost structure: ' . implode( ', ', $al ) );
	        ?>">
	          <?php foreach ( $v['components'] as $c ) : ?><span style="width:<?php echo (float) $c['pct']; ?>%;background:var(--dc-<?php echo esc_attr( $c['colour'] ); ?>)"></span><?php endforeach; ?>
	        </div>
	        <div class="dc-legend">
	          <?php foreach ( $v['components'] as $c ) : ?>
	          <div class="dc-row"><span class="dc-sw" style="background:var(--dc-<?php echo esc_attr( $c['colour'] ); ?>)"></span><span class="dc-lab"><?php echo $h( $c['label'] ); ?></span><span class="dc-val tnum"><?php echo $h( $c['pct'] ); ?>%</span><span class="dc-amt tnum"><?php echo $h( $c['amount'] ); ?></span></div>
	          <?php endforeach; ?>
	        </div>
	        <p class="dc-note"><?php echo $h( $v['components_note'] ); ?> <span class="dc-of">(of the <?php echo $h( $v['components_of'] ); ?>.)</span></p>
	      </div>

	      <?php if ( ! empty( $v['context'] ) ) : $cx = $v['context']; ?>
	      <div class="dc-card dc-context">
	        <p class="dc-ch"><?php echo rcvda_da_cost_icon( 'scale', 18 ); ?> <?php echo $h( $cx['title'] ); ?></p>
	        <div class="dc-cx-grid">
	          <?php foreach ( $cx['items'] as $it ) : ?>
	          <div class="dc-cx-item">
	            <div class="dc-cx-big tnum"><?php echo $h( $it['big'] ); ?></div>
	            <div class="dc-cx-lead"><?php echo $h( $it['lead'] ); ?></div>
	            <div class="dc-cx-detail"><?php echo $h( $it['detail'] ); ?></div>
	          </div>
	          <?php endforeach; ?>
	        </div>
	        <?php if ( ! empty( $cx['note'] ) ) : ?><p class="dc-note"><?php echo rcvda_da_cost_icon( 'info', 15 ); ?> <span><?php echo $h( $cx['note'] ); ?></span></p><?php endif; ?>
	      </div>
	      <?php endif; ?>

	      <?php $ev = $v['evidence']; $eds = $ev['editions']; $def = isset( $ev['default_edition'] ) ? $ev['default_edition'] : 'a'; ?>
	      <div class="dc-card dc-ev">
	        <input type="radio" class="dc-radio dc-radio-a" name="dc-ed-<?php echo esc_attr( $id ); ?>" id="dc-ed-a-<?php echo esc_attr( $id ); ?>"<?php echo 'a' === $def ? ' checked' : ''; ?>>
	        <input type="radio" class="dc-radio dc-radio-b" name="dc-ed-<?php echo esc_attr( $id ); ?>" id="dc-ed-b-<?php echo esc_attr( $id ); ?>"<?php echo 'b' === $def ? ' checked' : ''; ?>>
	        <p class="dc-ch"><?php echo rcvda_da_cost_icon( 'pin', 18 ); ?> <?php echo $h( $ev['title'] ); ?></p>
	        <div class="dc-switch" role="radiogroup" aria-label="Choose domestic-abuse measure">
	          <label class="dc-tab dc-tab-a" for="dc-ed-a-<?php echo esc_attr( $id ); ?>"><?php echo $h( $eds['a']['tab'] ); ?></label>
	          <label class="dc-tab dc-tab-b" for="dc-ed-b-<?php echo esc_attr( $id ); ?>"><?php echo $h( $eds['b']['tab'] ); ?></label>
	        </div>
	        <div class="dc-panels">
	          <?php foreach ( array( 'a', 'b' ) as $ek ) : $ed = $eds[ $ek ]; ?>
	          <div class="dc-panel dc-panel-<?php echo esc_attr( $ek ); ?>">
	            <p class="dc-edsub"><?php echo $h( $ed['sub'] ); ?></p>
	            <ul class="dc-ctx">
	              <?php foreach ( $ed['rows'] as $r ) : $cls = ! empty( $r['rate'] ) ? ' dc-rate' : ''; ?>
	              <li><span class="dc-m<?php echo $cls; ?>"><?php echo $h( $r['m'] ); ?></span><span class="dc-t"><?php echo $k( $r['t'] ); ?></span></li>
	              <?php endforeach; ?>
	            </ul>
	          </div>
	          <?php endforeach; ?>
	        </div>
	        <p class="dc-switch-note"><?php echo rcvda_da_cost_icon( 'info', 15 ); ?> <span><?php echo $k( $ev['switch_note'] ); ?></span></p>
	      </div>
	    </div>

	    <?php if ( ! empty( $v['method'] ) ) : ?>
	    <div class="dc-card dc-method-card">
	      <p class="dc-ch">How the estimate is built</p>
	      <div class="dc-method">
	        <?php foreach ( $v['method']['steps'] as $s ) : ?>
	          <?php if ( isset( $s['op'] ) ) : ?><span class="dc-op"><?php echo $h( $s['op'] ); ?></span><?php else : ?><div class="dc-step"><?php echo $h( $s['label'] ); ?><b class="tnum"><?php echo $h( $s['value'] ); ?></b></div><?php endif; ?>
	        <?php endforeach; ?>
	      </div>
	      <p class="dc-note"><?php echo $h( $v['method']['note'] ); ?></p>
	    </div>
	    <?php endif; ?>

	    <div class="dc-caveats">
	      <<?php echo $sub; ?> class="dc-cav-h"><?php echo rcvda_da_cost_icon( 'alert', 16 ); ?> How to read this figure</<?php echo $sub; ?>>
	      <ul>
	        <?php foreach ( $v['caveats'] as $c ) : ?>
	        <li><b><?php echo $h( $c['b'] ); ?></b> <?php echo $h( $c['t'] ); ?></li>
	        <?php endforeach; ?>
	      </ul>
	    </div>

	    <?php if ( ! empty( $v['inputs'] ) ) : ?>
	    <details class="dc-revisions">
	      <summary><?php echo rcvda_da_cost_icon( 'history', 15 ); ?> Estimate version <?php echo $h( $v['version'] ); ?> &middot; <?php echo $h( date_i18n( 'd/m/Y', strtotime( $v['date'] ) ) ); ?> &mdash; inputs &amp; revision history</summary>
	      <div class="dc-rev-body">
	        <p class="dc-rev-changed"><b>This version:</b> <?php echo $h( $v['changed'] ); ?></p>
	        <p class="dc-rev-lab">Built from:</p>
	        <ul>
	          <?php foreach ( $v['inputs'] as $inp ) : ?><li><?php echo $h( $inp ); ?></li><?php endforeach; ?>
	        </ul>
	        <p class="dc-rev-foot">This is a point-in-time estimate. When a source edition refreshes, it is recomputed and reissued as a new version; earlier versions are preserved.</p>
	      </div>
	    </details>
	    <?php endif; ?>

	    <footer class="dc-foot">
	      <div class="dc-src-h"><b>Sources</b></div>
	      <ul class="dc-src">
	        <?php foreach ( $v['sources'] as $sk ) : ?><li><?php echo rcvda_da_cost_source( $sk, $registry ); ?></li><?php endforeach; ?>
	      </ul>
	    </footer>

	  </div>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'rcvda_da_cost', 'rcvda_da_cost_shortcode' );
