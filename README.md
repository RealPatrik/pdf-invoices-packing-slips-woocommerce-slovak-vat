# Slovak VAT add-on for PDF Invoices & Packing Slips for WooCommerce

Slovenská PDF faktúra pre WooCommerce je samostatná nadstavba pre [PDF Invoices & Packing Slips for WooCommerce](https://wordpress.org/plugins/woocommerce-pdf-invoices-packing-slips/) od WP Overnight. Pridáva šablónu `Slovenska-faktura` odvodenú zo šablóny Simple.

## Obsah šablóny

- Jednotková cena bez DPH a sadzba DPH pri položkách
- Doprava ako samostatný riadok pod tovarom s cenou bez DPH, sadzbou a cenou s DPH
- Kompaktný rozpis základu dane a DPH podľa sadzieb vrátane účtovanej dopravy
- Súčet DPH pri viacerých sadzbách a zvýraznená celková cena

Šablóna číta sadzby a sumy uložené v objednávke WooCommerce. Ak uložené údaje neumožňujú zostaviť spoľahlivý rozpis, PDF označí rekapituláciu ako neúplnú.

## Inštalácia

1. Stiahni súbor `wcpdf-slovenska-faktura-1.0.1.zip` zo sekcie [Releases](https://github.com/RealPatrik/pdf-invoices-packing-slips-woocommerce-slovak-vat/releases/latest).
2. Vo WordPresse otvor **Pluginy → Pridať nový → Nahrať plugin**, nahraj ZIP a aktivuj doplnok.
3. V **WooCommerce → PDF Invoices → Všeobecné → Zvoľte šablónu** vyber **Slovenska-faktura**.
4. V náhľade skontroluj sumy a rozpis podľa sadzieb. Ak e-shop staršie faktúry generuje znova, skontroluj aj opätovné stiahnutie vystaveného dokladu.

Doplnok vyžaduje WooCommerce a základný fakturačný plugin od WP Overnight. Overená zostava používala WordPress 6.8.3, WooCommerce 10.3.0, PDF Invoices & Packing Slips 4.9.1 a Professional 2.17.3. Na návrat vyber šablónu **Simple** a deaktivuj tento doplnok.

## Licencia

GPL-3.0-or-later. Šablóna faktúry vychádza zo šablóny Simple od WP Overnight. Licencia a oznámenia pôvodných autorov sú v súbore [LICENSE.txt](wcpdf-slovenska-faktura/LICENSE.txt).
