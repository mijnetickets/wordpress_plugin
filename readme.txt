=== mijnetickets.nl ticketshop ===

Contributors: mijnetickets
Tags: mijnetickets.nl,tickets,ticketshop
Author: mijnetickets.nl
Requires at least: 5.5
Requires PHP: 7.0
Tested up to: 6.3
Stable tag: 1.1
License: GPLv2 or later

mijnetickets.nl ticketshop Shortcode Plugin

== Description ==

Met deze plugin voeg je eenvoudig je ticketshop toe aan je WordPress website.

== Installation ==

1. Upload the plugin to the `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Vul onder "mijnetickets.nl" je organisatie slug in en plaats de shortcode
   `[mijnetickets]` op de pagina waar de ticketshop moet komen.

== Changelog ==

= 1.1 =
* Opgelost: de evenementenlijst op de instellingenpagina bleef leeg en de
  pagina-opmaak viel weg. Evenementnamen komen als meertalig object uit de API
  en werden rechtstreeks uitgevoerd, wat de pagina halverwege afbrak.
* Admin CSS en JS worden nu als bestand ingeladen in plaats van midden in de
  pagina, zodat de opmaak niet meer afhankelijk is van de rest van de pagina.
* Alpine.js van een externe CDN vervangen door eigen JavaScript.
* Nette foutmeldingen bij een onbekende slug, een storing of geen verbinding.
* API-antwoorden worden 5 minuten gecachet.
* Uitvoer wordt geescaped en de shortcode laadt het embed script één keer per
  pagina.
* Vereiste rechten voor de instellingenpagina zijn nu `manage_options`.

= 1.0 =
* Eerste versie.
