# ITHilbert Customer

**Beschreibung**: Kundenverwaltung.

## Dokumentation

Die ausführliche Dokumentation befindet sich im Ordner `.project/doku/`:
- [Kontext & Zielsetzung](.project/doku/00_README_Kontext.md)
- [Architekturübersicht](.project/doku/01_Architekturübersicht.md)
- [Modulstruktur](.project/doku/07_Modulstruktur.md)

## Installation

```bash
composer require ithilbert/customer
```

## Namespace
`ITHilbert\Customer`

## Konfiguration
Das Paket bringt seine Standardwerte mit (`src/Config/config.php`, per `mergeConfigFrom` geladen). Ohne eigene `config/customer.php` belegt das Formular „Neuer Kunde“ Stundensatz (`hourly_rate`, Vorlage `760`) und Kilometergeld (`mileage_allowance`, Vorlage `1`) mit diesen Werten vor. Beide Felder sind Euro-Beträge (`input-euro`, Spalte `double(8,2)`); passende Werte trägt die App in ihrer eigenen Config ein, sie gehen vor:

```bash
php artisan vendor:publish --provider="ITHilbert\Customer\CustomerServiceProvider"
```
