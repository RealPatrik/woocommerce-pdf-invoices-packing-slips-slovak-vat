# Slovenská PDF faktúra pre WooCommerce

Šablóna PDF faktúry s jednotkovou cenou bez DPH a rozpisom dane podľa sadzieb. Funguje ako samostatný doplnok k [PDF Invoices & Packing Slips for WooCommerce](https://wordpress.org/plugins/woocommerce-pdf-invoices-packing-slips/) od WP Overnight.

## Čo sa zobrazí na faktúre

- Jednotková cena bez DPH, sadzba a cena s DPH pri tovare.
- Doprava ako samostatný riadok s cenou bez DPH, sadzbou a cenou s DPH.
- Základ dane a DPH podľa sadzieb vrátane účtovanej dopravy, súčet DPH pri viacerých sadzbách a konečná suma objednávky.

Šablóna čerpá z daňových údajov uložených v objednávke WooCommerce. Pri neúplných alebo nesúhlasných údajoch zobrazí upozornenie a ponechá neznámy základ dane nevyplnený. Konfigurácia sadzieb, údaje dodávateľa a vystavovanie faktúr sa spravujú vo WooCommerce a fakturačnom plugine. [Náležitosti faktúr podľa Finančnej správy SR](https://www.financnasprava.sk/sk/podnikatelia/dane/dan-z-pridanej-hodnoty/vyhotovovanie-faktur)

## Požiadavky

- Aktívny WooCommerce a základný plugin **PDF Invoices & Packing Slips for WooCommerce**.
- PHP 7.4 alebo novšie pre tento doplnok. Fakturačný plugin WP Overnight vo verzii 6 vyžaduje PHP 8.1 alebo novšie. [Požiadavky pre prechod na verziu 6](https://docs.wpovernight.com/woocommerce-pdf-invoices-packing-slips/preparing-your-store-for-version-6/)
- **Professional** od WP Overnight je voliteľný. Úpravy v tomto doplnku sa týkajú šablóny PDF faktúry.

Generovanie PDF bolo overené vo WordPresse 6.8.3, WooCommerce 10.3.0 a PHP 8.5 s fakturačným pluginom WP Overnight vo verziách 4.9.1 a 6.0.1.

## Inštalácia a aktualizácia

1. Stiahnite inštalačný súbor `wcpdf-slovenska-faktura-*.zip` z [najnovšieho vydania](https://github.com/RealPatrik/woocommerce-pdf-invoices-packing-slips-slovak-vat/releases/latest).
2. Vo WordPresse otvorte **Pluginy → Pridať nový → Nahrať plugin** a nahrajte ZIP bez rozbalenia. Pri novej inštalácii doplnok aktivujte. Pri aktualizácii potvrďte nahradenie existujúcej verzie.
3. V **WooCommerce → PDF Invoices → Všeobecné** vyberte šablónu **Slovenska-faktura** a uložte nastavenia.
4. Pred nasadením vyskúšajte PDF na testovacích objednávkach s dopravou, zľavou a viacerými sadzbami DPH. Ak obchod pri stiahnutí generuje už vystavené doklady znova, overte aj ich výstup.

Na návrat k pôvodnej šablóne vyberte v nastaveniach **Simple**, uložte zmenu a deaktivujte doplnok.

## Hlásenie chýb

Uveďte verzie WordPressu, WooCommerce a oboch fakturačných pluginov. Pripojte stručný postup a použite testovaciu objednávku s vymyslenými údajmi. [GitHub Issues](https://github.com/RealPatrik/woocommerce-pdf-invoices-packing-slips-slovak-vat/issues)

## Licencia

Doplnok je dostupný pod licenciou GPL-3.0-or-later. Šablóna vychádza zo šablóny Simple od WP Overnight. Text licencie je v súbore [LICENSE](LICENSE) a oznámenia pôvodných autorov sú v súbore [LICENSE.txt](wcpdf-slovenska-faktura/LICENSE.txt), ktorý je súčasťou inštalačného balíka.
