# FootballShirts

A Polish and English WooCommerce demo for finding a football shirt, selecting a size and testing checkout.

## Live demo

[Open in LocalWP](http://football-shirts-shop.local/) · Requires the matching local site. The screenshots below work directly on GitHub.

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

- [ ] Lighthouse — add a dated screenshot with the URL and device profile.
- [ ] PageSpeed Insights — add the measurement date, public URL and mobile and desktop screenshots.

## Installation

Start with a local WordPress installation. Place the theme files under `wp-content/themes` and activate the theme after setup. Use the folder `shop`. Install WooCommerce and Polylang, configure Polish and English, then create sample variable products with sizes, prices, categories and translations. Use ACF for the optional editor fields. Local order testing requires a local WordPress environment on football-shirts-shop.local. Keep payments simulated and use test data only.

The repository excludes the database, user uploads, credentials and site configuration. See [MEDIA.txt](MEDIA.txt) for media omitted from this source package. Supply licensed replacements at those paths to reproduce the populated demo.

## Manual check

Compare a club search with and without FC. Choose a size, add to cart and change quantity. Check both language versions.

## Author

[Piotr Okonek](https://github.com/piotrekkk220)
