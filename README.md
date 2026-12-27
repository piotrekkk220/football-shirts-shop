# FootballShirts

A Polish and English WooCommerce demo for finding a football shirt, selecting a size and testing checkout.

## Live demo

[Open the public demo](https://footballshirts.zevoristudio.pl/) · [Screenshots](#screenshots)

Use the local WordPress setup below to test the simulated checkout.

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

[Demo homepage](https://footballshirts.zevoristudio.pl/) · 27 December 2026

### Google PageSpeed Insights

| Report | Performance | Accessibility | Best practices | SEO |
| --- | ---: | ---: | ---: | ---: |
| [Mobile](https://pagespeed.web.dev/analysis/https-footballshirts-zevoristudio-pl/ncox20vc0wju5jrxuded4i?form_factor=mobile) | 99 | 100 | 100 | 100 |
| [Desktop](https://pagespeed.web.dev/analysis/https-footballshirts-zevoristudio-pl/ncox20vc0wju5jrxuded4i?form_factor=desktop) | 100 | 97 | 100 | 100 |

### Lighthouse CLI 13.9.1

| Device | Performance | Accessibility | Best practices | SEO | LCP | CLS |
| --- | ---: | ---: | ---: | ---: | ---: | ---: |
| Mobile | 94 | 100 | 100 | 100 | 1.7 s | 0 |
| Desktop | 95 | 97 | 100 | 100 | 0.7 s | 0.009 |

Each tool measured the public homepage separately, one site at a time. These lab scores can vary with the test environment and network conditions.

## Installation

Start with a local WordPress installation. Place the theme files under `wp-content/themes` and activate the theme after setup. Use the folder `shop`. Install WooCommerce and Polylang, configure Polish and English, then create sample variable products with sizes, prices, categories and translations. Use ACF for the optional editor fields. The simulated payment checks for `WP_ENVIRONMENT_TYPE` set to `local` and a WordPress home URL of `http://football-shirts-shop.local`. Keep payments simulated and use test data only.

The repository excludes the database, user uploads, credentials and site configuration. See [MEDIA.txt](MEDIA.txt) for media omitted from this source package. Supply licensed replacements at those paths to reproduce the populated demo.

Set a static homepage under **Settings → Reading**. Add a heading and a WooCommerce product collection or the `[products limit="4"]` shortcode. The theme renders the page content.

## Manual check

Compare a club search with and without FC. Choose a size, add to cart and change quantity. Check both language versions.

## Author

[Piotr Okonek](https://github.com/piotrekkk220)
