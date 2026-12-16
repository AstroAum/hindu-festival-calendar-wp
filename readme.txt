=== Hindu Festival Calendar by AstroAum ===
Contributors: astroaum
Tags: hindu calendar, panchang, diwali, festivals, temple
Requires at least: 5.8
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

The coming Hindu festivals, today's panchang, Rahu Kaal or Choghadiya for your city — on the days your own city keeps them.

== Description ==

Temples and community sites outside India often type the festival dates in by hand each year, and many copy India's dates. But a Hindu festival is kept on the day its tithi (lunar day) covers its own time of day by the local clock, so many fall on a different day abroad. Diwali 2027 is Thursday 28 October in New York, Toronto and London, and Friday 29 October in India.

This plugin shows a small box that lists the coming festivals on the days your city keeps them, and moves on by itself as each one passes. It can also show today's panchang, Rahu Kaal or Choghadiya, in English or Hindi.

* 164 cities in India, the USA, Canada, the UK, Australia, New Zealand, the Gulf, Singapore, Malaysia, the Caribbean, Africa and Europe.
* Dates checked against Drik Panchang's own 2027 lists for 38 cities (1,252 of 1,268 festival-days match).
* No ads in the box, no cookies, nothing to set up.

Use a shortcode:

* `[hindu_festivals city="new-york"]` — the coming festivals
* `[aaj_ka_panchang city="delhi" lang="hi"]` — today's panchang
* `[rahu_kaal city="london"]` — Rahu Kaal today
* `[choghadiya city="mumbai" lang="hi"]` — Choghadiya today

Or add the "Hindu Festival Calendar (AstroAum)" widget to a sidebar or footer. The city is the last part of its page address on astroaum.in (new-york, toronto, london, sydney, delhi …).

== External services ==

The boxes are shown from AstroAum (https://www.astroaum.in), which works out the dates and times. When a visitor's browser loads a page with a box, it requests the box from astroaum.in (for example https://www.astroaum.in/embed/festivals/new-york). AstroAum receives the usual request details any web page receives (the visitor's IP address and browser, and the address of the page the box sits on), and the box counts once which website shows it — the site's name only, never the page or the visitor. No cookies are set and no personal data is stored.

AstroAum terms: https://www.astroaum.in/terms-conditions
AstroAum privacy policy: https://www.astroaum.in/privacy-policy

== Installation ==

1. Install and activate the plugin.
2. Add a shortcode to a page or post, or add the widget under Appearance → Widgets.
3. Optional: under Settings → Hindu Festival Calendar, turn on a small "Dates by AstroAum" credit line (off by default).

== Frequently Asked Questions ==

= Why does my city show Diwali a day before India? =

Lakshmi Puja is done on the evening the new-moon day (Amavasya) covers. By the local clock in the Americas and Europe that evening comes a day earlier than in India. The rule is explained at https://www.astroaum.in/hindu-festivals-2027/why-dates-differ

= My temple keeps a different day. =

Family and temple traditions sometimes differ, and theirs is the one to follow. Write to support@astroaum.in and we will check the date.

= Is it free? =

Yes.

== Changelog ==

= 1.0.0 =
* First release: festivals, panchang, Rahu Kaal and Choghadiya boxes; shortcodes; widget; optional credit line.
