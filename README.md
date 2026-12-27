# FootballShirts

A Polish and English WooCommerce demo for finding a football shirt, selecting a size and testing checkout.

## Live demo

[Open the public demo](https://zevoristudio.pl/realizacje/footballshirtsshop/) · [Screenshots](#screenshots)

The public version is a static preview. Product management, cart requests and the simulated checkout require the WordPress setup below.

## Technologies

WordPress · PHP · WooCommerce · Polylang · JavaScript · AJAX · CSS

## Features

- Live product suggestions and filters by team, league, price and size
- Variable products and an AJAX shopping cart
- Local checkout simulation and order history

## Technical challenge

A club name can appear with or without FC. The [search module](inc/woocommerce/search.php) normalizes accents, case and club abbreviations before looking up products. The [cart script](assets/js/cart.js) updates the cart without a full reload.

## Screenshots

| Desktop | Mobile |
| --- | --- |
| ![FootballShirts desktop](docs/desktop.jpg) | <img src="docs/mobile.jpg" width="220" alt="FootballShirts mobile"> |

## Technical SEO

The [SEO module](inc/seo/schema.php) generates product descriptions in Polish and English and links the two store home pages with `hreflang`. Product filters and checkout views stay out of search results. The XML sitemap at `/sitemap.xml` includes language alternatives.

Compare `/` and `/en/`, then check a product page for its name in the description and its canonical URL.

## Performance

Lighthouse 13.9.1 · 27 December 2026 · [Public demo](https://zevoristudio.pl/realizacje/footballshirtsshop/)

| Device | Performance | Accessibility | Best practices | SEO | LCP | CLS | PageSpeed performance |
| --- | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| Mobile | 100 | 94 | 100 | 69 | 1.3 s | 0 | [100/100](https://pagespeed.web.dev/analysis/https-zevoristudio-pl-realizacje-footballshirtsshop/kju2dsj8j7gtbsmx5fivei?form_factor=mobile) |
| Desktop | 99 | 94 | 100 | 69 | 0.8 s | 0.006 | [100/100](https://pagespeed.web.dev/analysis/https-zevoristudio-pl-realizacje-footballshirtsshop/kju2dsj8j7gtbsmx5fivei?form_factor=desktop) |

The last column links to separate Google PageSpeed Insights lab runs. All other columns come from one Lighthouse CLI run per device profile. The demo uses `noindex`, which affects the SEO score. These measurements describe the demo homepage and can vary between runs.

## Installation

Start with a local WordPress installation. Place the theme files under `wp-content/themes` and activate the theme after setup. Use the folder `shop`. Install WooCommerce and Polylang, configure Polish and English, then create sample variable products with sizes, prices, categories and translations. Use ACF for the optional editor fields. The simulated payment checks for `WP_ENVIRONMENT_TYPE` set to `local` and a WordPress home URL of `http://football-shirts-shop.local`. Keep payments simulated and use test data only.

The repository excludes the database, user uploads, credentials and site configuration. See [MEDIA.txt](MEDIA.txt) for media omitted from this source package. Supply licensed replacements at those paths to reproduce the populated demo.

Set a static homepage under **Settings → Reading**. Add a heading and a WooCommerce product collection or the `[products limit="4"]` shortcode. The theme renders the page content.

## Manual check

Compare a club search with and without FC. Choose a size, add to cart and change quantity. Check both language versions.

## Author

[Piotr Okonek](https://github.com/piotrekkk220)
