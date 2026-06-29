=== MilitaryCalc BAH Map ===
Contributors: mixseo
Tags: military, bah, housing allowance, veterans, calculator
Requires at least: 6.0
Tested up to: 7.0
Requires PHP: 7.2
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Embed the free 2026 BAH-by-state map. Visitors tap their state and instantly see their tax-free military housing allowance.

== Description ==

A free, one-line way to put the 2026 Basic Allowance for Housing (BAH) map on your site. Your visitors tap their state and immediately see a real housing-allowance number for their paygrade and dependents, then a link to every base rate in that state.

Great for realtors and property managers near a base, PCS and relocation sites, military and veteran blogs, and base or campus resource pages. It keeps military readers on your page instead of sending them to a clunky .gov, and it updates itself with the official DoD rates - you never touch it.

**How to use it**

* Shortcode: `[militarycalc_bah_map]`
* Block: add the **MilitaryCalc BAH Map** block.
* Optional defaults under **Settings &rarr; BAH Map** (default state, paygrade, dependents, height). Leave the state on auto-detect to show each visitor their own state.

**External service disclosure**

This plugin embeds a widget served by **militarycalc.com** (an external service operated by MilitaryCalc). When the map is displayed, the visitor's browser loads it from militarycalc.com. The plugin itself stores only your display settings and collects no personal data.

* Service: https://militarycalc.com
* Privacy policy: https://militarycalc.com/privacy
* Terms: https://militarycalc.com/terms

== Installation ==

1. Install through **Plugins &rarr; Add New**, or upload the plugin folder to `/wp-content/plugins/`.
2. Activate it.
3. Add the `[militarycalc_bah_map]` shortcode to any page or post, or insert the **MilitaryCalc BAH Map** block.
4. (Optional) Set defaults under **Settings &rarr; BAH Map**.

== Frequently Asked Questions ==

= Is it free? =
Yes. The plugin and the widget are free.

= Does it collect data? =
The plugin collects no personal data. The embedded map is loaded from militarycalc.com; see their privacy policy linked above.

= Will the rates stay current? =
Yes. The widget is served live from militarycalc.com and reflects the current DoD BAH rates automatically.

= Can I set a default state? =
Yes, under Settings &rarr; BAH Map - or per-instance with the shortcode, e.g. `[militarycalc_bah_map state="NC" grade="E-6" height="600"]`.

== Changelog ==

= 1.0.0 =
* Initial release: shortcode, block, and settings for the 2026 BAH-by-state map.
