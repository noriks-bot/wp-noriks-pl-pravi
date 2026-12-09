<?php
/**
 * 6 izdelkov, prenesenih s HR 3. 12. 2026 (PL): Comfort (tank), UtilityPants, PureTitan, ShapeBody (gordura), Leash, KneeSleeve.
 * Tabele velikosti (zavihek + modal) in cena tave po premeru. Samo barve in velikosti, ki so v dobavi.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

if ( ! function_exists( 'noriks_port6_tip' ) ) {
	function noriks_port6_tip( $product_id = null ) {
		if ( ! function_exists( 'noriks_is_type' ) ) { return ''; }
		foreach ( array( 'tank', 'utilitypants', 'puretitan', 'gordura', 'leash', 'kneesleeve', 'grandpa', 'straw' ) as $t ) {
			if ( noriks_is_type( $t, $product_id ) ) { return $t; }
		}
		return '';
	}

	function noriks_port6_tabela( $product_id = null ) {
		$t = array(
			'tank' => array(
				'uvod' => 'Rozmiar wybierz według <strong>obwodu biustu</strong> – zmierz go centymetrem w najpełniejszym miejscu.',
				'glava' => array( 'Rozmiar', 'Obwód biustu' ),
				'vrstice' => array( array( 'S', '84 – 89 cm' ), array( 'M', '89 – 97 cm' ), array( 'L', '97 – 104 cm' ), array( 'XL', '104 – 112 cm' ), array( '2XL', '112 – 119 cm' ), array( '3XL', '119 – 127 cm' ) ),
				'opomba' => 'Między dwoma rozmiarami? Dla luźniejszego kroju weź większy, dla mocniejszego podtrzymania mniejszy.',
			),
			'kneesleeve' => array(
				'uvod' => 'Rozmiar wybierz według <strong>obwodu uda</strong> – zmierz go centymetrem w najszerszym miejscu uda.',
				'glava' => array( 'Rozmiar', 'Obwód uda' ),
				'vrstice' => array( array( 'S', '35 – 45 cm' ), array( 'M', '46 – 50 cm' ), array( 'L', '51 – 57 cm' ), array( 'XL', '58 – 63 cm' ), array( '2XL', '64 – 69 cm' ), array( '3XL', '70 – 75 cm' ) ),
				'opomba' => 'Między dwoma rozmiarami? Weź mniejszy.',
			),
			'gordura' => array(
				'uvod' => 'Body jest dostępne w <strong>sześciu rozmiarach</strong>, od S do 3XL.',
				'glava' => array( 'Rozmiar', 'Rozmiar odzieży (EU)' ),
				'vrstice' => array( array( 'S', '36 – 38' ), array( 'M', '38 – 40' ), array( 'L', '40 – 42' ), array( 'XL', '42 – 44' ), array( '2XL', '44 – 46' ), array( '3XL', '46 – 48' ) ),
				'opomba' => 'Wybierz rozmiar, który zwykle nosisz.',
			),
			'puretitan' => array(
				'uvod' => 'Patelnia jest dostępna w trzech średnicach – wybierz według <strong>liczby osób, dla których gotujesz</strong>.',
				'glava' => array( 'Średnica', 'Dla kogo' ),
				'vrstice' => array( array( '26 cm', '3 jajka · 1–2 porcje – do szybkiego codziennego gotowania' ), array( '28 cm', '5 jajek · 2–3 porcje – najczęstszy wybór na co dzień' ), array( '30 cm', '8 jajek · 3–4 porcje – dla rodziny i na większe posiłki' ) ),
				'opomba' => '',
			),
			'utilitypants' => array(
				'uvod' => '<strong>Krój: od normalnego do wąskiego.</strong> Jeśli jesteś między dwoma rozmiarami, <strong>polecamy większy rozmiar</strong>. Wszystkie wymiary podano w cm.',
				'glava' => array( 'Rozmiar', 'Talia', 'Biodra', 'Wzrost', 'Długość', 'Wewnętrzna długość nogawki' ),
				'vrstice' => array( array( 'S', '78–82', '94–98', '170–175', '102', '76,2' ), array( 'M', '82–86', '98–102', '175–180', '104', '77' ), array( 'L', '86–91', '102–107', '180–185', '106', '77,8' ), array( 'XL', '91–96', '107–112', '185–190', '108', '78,6' ), array( '2XL', '96–102', '112–118', '185–190', '110', '79,4' ), array( '3XL', '102–107', '119–125', '190–195', '111', '80,2' ) ),
				'opomba' => '<strong>Talia:</strong> obwód w połowie drogi między górną krawędzią kości biodrowej a dołem żeber. <strong>Biodra:</strong> w najszerszym miejscu, około 4 cm poniżej zamka. <strong>Wewnętrzna długość nogawki:</strong> od kroku do kostki (wymiar spodni, nie ciała).',
			),
		);
		$k = noriks_port6_tip( $product_id );
		return isset( $t[ $k ] ) ? $t[ $k ] : array();
	}

	/** PureTitan: cena na kos po premeru => array( redna, array( 1 kos, 2 kosa, 3 kosi ) ). Paket = vsota cen na kos izbranih premerov. */
	function noriks_puretitan_cene() {
		return array(
			'26 cm' => array( 510, array( 255, 205, 180 ) ),
			'28 cm' => array( 550, array( 275, 220, 195 ) ),
			'30 cm' => array( 595, array( 295, 240, 210 ) ),
		);
	}
}
