# Wanderly demo data

Fake/demo dataset for the public portfolio demo, seeded by
`database/seeders/DemoSeeder.php`. It is idempotent: running it again
updates the same records instead of duplicating them, and event dates
are relative to seeding time so they always stay in the future.

## Contents

- 9 categories (Music, Culture, Food, Nature, History, Art, Festival,
  Historical, Cultural)
- 9 Moroccan monuments with photos
- 10 accepted events (Meknes, Marrakech, Fes, Casablanca, Chefchaouen,
  Essaouira, Agadir, Rabat) with Standard + VIP tickets in MAD
- 2 paid demo orders for the demo client (order history + PDF ticket)

## Demo accounts

| Role | Email | Password |
| --- | --- | --- |
| Client | `client@wanderly.test` | `password` |
| Organizer | `organizer@wanderly.test` | `password` |

These are public demo credentials — never reuse them anywhere real.

An admin account (`admin@wanderly.test`) is only created when the
`DEMO_ADMIN_PASSWORD` environment variable is set before seeding, so no
public admin password exists in the code:

```bash
DEMO_ADMIN_PASSWORD='choose-a-strong-one' php artisan db:seed
```

## Seed / reseed

```bash
php artisan storage:link   # once, so downloaded demo images are web-visible
php artisan migrate:fresh --seed
```

Images are downloaded at seed time from Wikimedia Commons into
`storage/app/public/demo/` (skipped when already present; a fallback
image is used if a download fails), so no binary files live in git.

## Image sources

All photos are from Wikimedia Commons under the licenses below.
| File | Source | License |
| --- | --- | --- |
| `demo/ait-benhaddou.jpg` | [Ksar_Aït_Benhaddou,_Marocco_(أيت_بن_حدو،_المغرب,_ⴰⵢⵜ_ⵃⴰⴷⴷⵓ).jpg](https://commons.wikimedia.org/wiki/File:Ksar_A%C3%AFt_Benhaddou,_Marocco_(%D8%A3%D9%8A%D8%AA_%D8%A8%D9%86_%D8%AD%D8%AF%D9%88%D8%8C_%D8%A7%D9%84%D9%85%D8%BA%D8%B1%D8%A8,_%E2%B4%B0%E2%B5%A2%E2%B5%9C_%E2%B5%83%E2%B4%B0%E2%B4%B7%E2%B4%B7%E2%B5%93).jpg) | CC BY-SA 4.0 |
| `demo/bab-mansour.jpg` | [Bab_Mansour_in_Meknes1732_(cropped).jpg](https://commons.wikimedia.org/wiki/File:Bab_Mansour_in_Meknes1732_(cropped).jpg) | CC BY 4.0 |
| `demo/bahia-palace.jpg` | [Bahia_Palace_large_court.jpg](https://commons.wikimedia.org/wiki/File:Bahia_Palace_large_court.jpg) | CC BY-SA 4.0 |
| `demo/chellah.jpg` | [Roman_Ruins_Zawiya_Chellah_Rabat_Nov25_A7CR_08989.jpg](https://commons.wikimedia.org/wiki/File:Roman_Ruins_Zawiya_Chellah_Rabat_Nov25_A7CR_08989.jpg) | CC BY-SA 4.0 |
| `demo/el-badi-palace.jpg` | [Κεντρική_αυλή_Ελ_Μπαντί_1127.jpg](https://commons.wikimedia.org/wiki/File:%CE%9A%CE%B5%CE%BD%CF%84%CF%81%CE%B9%CE%BA%CE%AE_%CE%B1%CF%85%CE%BB%CE%AE_%CE%95%CE%BB_%CE%9C%CF%80%CE%B1%CE%BD%CF%84%CE%AF_1127.jpg) | CC BY-SA 4.0 |
| `demo/event-agadir-amazigh.jpg` | [South_view_sea_side_from_Kasbah_of_Agadir_Oufella_(cropped).jpg](https://commons.wikimedia.org/wiki/File:South_view_sea_side_from_Kasbah_of_Agadir_Oufella_(cropped).jpg) | CC BY-SA 4.0 |
| `demo/event-atlas-hiking.jpg` | [High Atlas Mountains Taroudant Marrakesh (cropped).jpg](https://commons.wikimedia.org/wiki/File:High_Atlas_Mountains_Taroudant_Marrakesh_(cropped).jpg) | CC BY-SA 4.0 |
| `demo/event-casablanca-food.jpg` | [Tajine-marocain-un-plat-varie-et-sain (cropped).jpg](https://commons.wikimedia.org/wiki/File:Tajine-marocain-un-plat-varie-et-sain_(cropped).jpg) | CC BY-SA 4.0 |
| `demo/event-chefchaouen.jpg` | [Chefchaouen-the-blue-city-of-morocco-with-palm-trees-and-the-mountain-view-in-the-backrgound.jpg](https://commons.wikimedia.org/wiki/File:Chefchaouen-the-blue-city-of-morocco-with-palm-trees-and-the-mountain-view-in-the-backrgound.jpg) | CC BY-SA 4.0 |
| `demo/event-essaouira-surf.jpg` | ["Ein_bemerkenswertes_historisches_Denkmal"._16.jpg](https://commons.wikimedia.org/wiki/File:%22Ein_bemerkenswertes_historisches_Denkmal%22._16.jpg) | CC BY-SA 4.0 |
| `demo/event-fes-music.jpg` | [Bab Bou Jeloud Frame Minaret Fes Nov25 A7CR 09127-8 HDR3.jpg](https://commons.wikimedia.org/wiki/File:Bab_Bou_Jeloud_Frame_Minaret_Fes_Nov25_A7CR_09127-8_HDR3.jpg) | CC BY-SA 4.0 |
| `demo/event-gnawa.jpg` | [معلم_الگناوة.jpg](https://commons.wikimedia.org/wiki/File:%D9%85%D8%B9%D9%84%D9%85_%D8%A7%D9%84%DA%AF%D9%86%D8%A7%D9%88%D8%A9.jpg) | CC BY-SA 4.0 |
| `demo/event-meknes-medina.jpg` | [Medina, Meknes, Morocco - panoramio.jpg](https://commons.wikimedia.org/wiki/File:Medina,_Meknes,_Morocco_-_panoramio.jpg) | CC BY-SA 3.0 |
| `demo/event-rabat-art.jpg` | [MMVI.JPG](https://commons.wikimedia.org/wiki/File:MMVI.JPG) | CC BY-SA 4.0 |
| `demo/event-volubilis-sunset.jpg` | [Ruins of Volubilis, Morocco.jpg](https://commons.wikimedia.org/wiki/File:Ruins_of_Volubilis,_Morocco.jpg) | CC BY-SA 4.0 |
| `demo/hassan-ii-mosque.jpg` | [Sunshine on mosque Hassan II in Casablanca, Morocco - Flickr - Milamber's portfolio.jpg](https://commons.wikimedia.org/wiki/File:Sunshine_on_mosque_Hassan_II_in_Casablanca,_Morocco_-_Flickr_-_Milamber%27s_portfolio.jpg) | CC BY 2.0 |
| `demo/kasbah-udayas.jpg` | [Kasbah_of_the_Udayas,_Rabat_-_Bab_Oudaia_&_ramparts.jpg](https://commons.wikimedia.org/wiki/File:Kasbah_of_the_Udayas,_Rabat_-_Bab_Oudaia_%26_ramparts.jpg) | CC BY-SA 4.0 |
| `demo/koutoubia.jpg` | [Marokko0112_(retouched).jpg](https://commons.wikimedia.org/wiki/File:Marokko0112_(retouched).jpg) | CC BY-SA 4.0 |
| `demo/volubilis.jpg` | [Volubilis_Longshot_II.jpg](https://commons.wikimedia.org/wiki/File:Volubilis_Longshot_II.jpg) | CC BY-SA 3.0 |