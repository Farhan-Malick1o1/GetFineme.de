<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SitemapController extends Controller
{
    public function index()
    {
        $baseDomain = 'https://getfineme.com/';

        $xml = new \SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"></urlset>');

        // Static pages (assumed for Germany)
        $staticPages = [
            'partner/register',
            'faq-contact',
            'login',
            'imprint',
            'about-us',
            'agb',
            'register',
            'privacy-policy',
            'terms',
        ];

        foreach ($staticPages as $page) {
            $url = $baseDomain . 'de-DE/' . ltrim($page, '/');
            $urlElement = $xml->addChild('url');
            $urlElement->addChild('loc', htmlspecialchars($url));
        }

        // === Non-Partner SEO Pages (dynamic locale based on city) ===
        $seoPartners = DB::table('seo_non_register_partners')
            ->select('slug', 'city')
            ->whereNotNull('slug')
            ->whereNotNull('city')
            ->where('city', '!=', '')
            ->get();

        foreach ($seoPartners as $partner) {
            $locale = $this->getLocaleFromCity($partner->city);
            $fullUrl = $baseDomain . $locale . '/salon-non-partners/' . $partner->slug;
            $urlElement = $xml->addChild('url');
            $urlElement->addChild('loc', htmlspecialchars($fullUrl));
        }

        // === Registered Partners (always de-DE) ===
        $partners = DB::table('partners')
            ->select('slug')
            ->whereNotNull('slug')
            ->get();

        foreach ($partners as $partner) {
            $fullUrl = $baseDomain . 'de-DE/salon/' . ltrim($partner->slug, '/');
            $urlElement = $xml->addChild('url');
            $urlElement->addChild('loc', htmlspecialchars($fullUrl));
        }

        return response($xml->asXML(), 200)
            ->header('Content-Type', 'application/xml');
    }

    // Determine locale based on city name
    private function getLocaleFromCity($city)
    {
        $city = strtolower(trim($city));
        $city = str_replace(['ß', 'ä', 'ö', 'ü'], ['ss', 'ae', 'oe', 'ue'], $city);
        $city = preg_replace('/[^a-z]/', '', $city); // remove non-letters

       
        $germanyCities = [
            "Berlin", "Hamburg", "Munich", "Cologne", "Frankfurt", "Stuttgart", "Düsseldorf", "Dresden", "Leipzig",
            "Nuremberg", "Bochum", "Essen", "Bremen", "Hannover", "Duisburg", "Wuppertal", "Bielefeld", "Bonn", "Mannheim",
            "Karlsruhe", "Wiesbaden", "Augsburg", "Gelsenkirchen", "Mönchengladbach", "Braunschweig", "Chemnitz",
            "Kiel", "Aachen", "Halle", "Magdeburg", "Freiburg", "Krefeld", "Lübeck", "Oberhausen", "Erfurt", "Mainz",
            "Rostock", "Kassel", "Hagen", "Hamm", "Saarbrücken", "Mülheim", "Potsdam", "Ludwigshafen", "Oldenburg",
            "Leverkusen", "Osnabrück", "Solingen", "Heidelberg", "Herne", "Neuss", "Darmstadt", "Paderborn", "Regensburg",
            "Ingolstadt", "Würzburg", "Wolfsburg", "Offenbach", "Ulm", "Heilbronn", "Pforzheim", "Göttingen", "Bottrop",
            "Trier", "Recklinghausen", "Reutlingen", "Bremerhaven", "Koblenz", "Bergisch Gladbach", "Jena", "Remscheid",
            "Erlangen", "Moers", "Siegen", "Hildesheim", "Salzgitter", "Cottbus", "Kaiserslautern", "Gütersloh",
            "Schwerin", "Witten", "Hanau", "Zwickau", "Gera", "Iserlohn", "Esslingen", "Düren", "Ratingen", "Marl",
            "Ludwigsburg", "Tübingen", "Flensburg", "Villingen-Schwenningen", "Konstanz", "Dessau-Roßlau", "Lüneburg",
            "Wilhelmshaven", "Landshut", "Bamberg", "Bayreuth"
        ];

        $netherlandsCities = [
            "Amsterdam", "Rotterdam", "The Hague", "Utrecht", "Eindhoven", "Tilburg", "Groningen", "Almere", "Breda",
            "Nijmegen", "Apeldoorn", "Haarlem", "Arnhem", "Zaanstad", "Den Bosch", "Amersfoort", "Maastricht",
            "Leiden", "Dordrecht", "Ede", "Zwolle", "Zoetermeer", "Deventer", "Born", "Delft", "Alkmaar", "Heerlen",
            "Venlo", "Leeuwarden", "Hilversum", "Emmen", "Amstelveen", "Sittard", "Roosendaal", "Spijkenisse",
            "Oss", "Hoorn", "Hengelo", "Purmerend", "Lelystad", "Almelo", "Gouda", "Vlaardingen", "Assen", "Bergen op Zoom",
            "Capelle", "Veenendaal", "Katwijk", "Den Helder", "Middelburg", "Tiel", "Heerhugowaard", "Hardenberg", "Rijswijk",
            "Waalwijk", "Soest", "Wageningen", "Culemborg", "Hoogeveen", "Weert", "Barendrecht", "Zeist", "Hellevoetsluis",
            "Doetinchem", "Alphen", "Nieuwegein", "Sneek", "Gorinchem", "Dronten", "Voorschoten", "Kerkrade", "Naaldwijk",
            "Ridderkerk", "Gouda", "Oosterhout", "Drachten", "Velsen", "Heemskerk", "Etten-Leur", "Beverwijk", "Zwijndrecht",
            "Goes", "Houten", "Schiedam", "IJmuiden", "Kampen", "Meppel", "Nijkerk", "Nuenen", "Oegstgeest", "Raalte",
            "Rheden", "Roermond", "Uden", "Veenendaal", "Vlissingen", "Waddinxveen", "Wormerveer", "Zutphen", "IJsselstein"
        ];

        $austriaCities = [
            "Vienna", "Graz", "Linz", "Salzburg", "Innsbruck", "Klagenfurt", "Villach", "Wels", "Sankt Pölten", "Dornbirn",
            "Wiener Neustadt", "Steyr", "Feldkirch", "Bregenz", "Leonding", "Klosterneuburg", "Baden", "Wolfsberg",
            "Traun", "Krems", "Amstetten", "Lustenau", "Kapfenberg", "Mödling", "Hallein", "Braunau", "Stockerau",
            "Saalfelden", "Ansfelden", "Ternitz", "Telfs", "Schwechat", "Spittal", "Bludenz", "Bruck", "Perchtoldsdorf",
            "Marchtrenk", "Neunkirchen", "Bad Vöslau", "Gänserndorf", "Enns", "Gmunden", "Vöcklabruck", "Traiskirchen",
            "Feldbach", "Leoben", "Hard", "Knittelfeld", "Kufstein", "Schwaz", "Hollabrunn", "Voitsberg", "Mistelbach",
            "Sankt Veit", "Seekirchen", "Wörgl", "Feldkirchen", "Lienz", "Völkermarkt", "Deutsch-Wagram", "Ebreichsdorf",
            "Bischofshofen", "Lustenau", "Hohenems", "Korneuburg", "Mank", "Mittersill", "Murau", "Perg", "Radstadt",
            "Reutte", "Ried", "Rust", "Sankt Johann", "Scheibbs", "Stadl-Paura", "Stegersbach", "Tamsweg", "Thal",
            "Völs", "Weiz", "Wolkersdorf", "Zeltweg", "Zwettl", "Ybbs", "Wagna", "Weitra", "St. Valentin", "Pöchlarn",
            "Pinkafeld", "Neusiedl", "Mattersburg", "Laa", "Judenburg", "Horn", "Grieskirchen", "Ferlach", "Deutschkreutz"
        ];

        $swissFrenchCities = [
            "Geneva", "Lausanne", "Neuchâtel", "Fribourg", "Sion", "Yverdon-les-Bains", "Montreux", "Vevey",
            "Biel/Bienne", "Nyon", "Carouge", "Renens", "Pully", "La Chaux-de-Fonds", "Delémont", "Bulle", "Onex",
            "Versoix", "Morges", "Le Locle", "Martigny", "Chêne-Bougeries", "Thônex", "Villars-sur-Glâne",
            "Vernier", "Gland", "Ecublens", "Chavannes-près-Renens", "Aigle", "Plan-les-Ouates", "Lancy",
            "Saint-Imier", "Romont", "Monthey", "La Tour-de-Peilz", "Crissier", "Cossonay", "Clarens", "Prilly",
            "Peseux", "Coppet", "Sierre", "Rolle", "Leysin", "Veyrier", "Le Mont-sur-Lausanne", "Cugy",
            "Collombey", "Châtel-Saint-Denis", "Estavayer", "Payerne", "Nendaz", "Ayent", "Saxon", "Conthey",
            "Fully", "Savièse", "Vouvry", "Orsières", "Echallens", "Aubonne", "Grand-Saconnex", "Bex",
            "Tramelan", "Torgon", "Epalinges", "Mont-sur-Rolle", "Avenches", "St-Cergue", "Bussigny",
            "Les Acacias", "Le Grand-Saconnex", "Cornol", "Orbe", "Montagny", "Founex", "Cheseaux",
            "Lausanne-Ouchy", "La Sarraz", "Chêne-Bourg", "Champex", "Lucens", "Ursy", "Begnins", "Bernex",
            "Savigny", "Gimel", "Aigle-Plan", "Saint-Prex", "Riaz", "Lutry", "Leytron", "Givisiez", "Ecoteaux",
            "Hermance", "Jongny", "Chexbres", "Préverenges", "Boncourt"
        ];


        if (in_array($city, $this->normalizeArray($germanyCities))) {
            return 'de-DE';
        } elseif (in_array($city, $this->normalizeArray($netherlandsCities))) {
            return 'nl-NL';
        } elseif (in_array($city, $this->normalizeArray($austriaCities))) {
            return 'de-AT';
        } elseif (in_array($city, $this->normalizeArray($swissFrenchCities))) {
            return 'fr-CH';
        } else {
            return 'de-DE'; // fallback default
        }
    }

    // Normalize all cities in array
    private function normalizeArray(array $cities)
    {
        return array_map(function ($c) {
            $c = strtolower(trim($c));
            $c = str_replace(['ß', 'ä', 'ö', 'ü'], ['ss', 'ae', 'oe', 'ue'], $c);
            return preg_replace('/[^a-z]/', '', $c);
        }, $cities);
    }
}
