<?php
/**
 * NORIKS PureTitan — tava od 100 % cistog titana bez premaza: why sekcije po strukturi originala
 * (titanoxufficiale.com/products/padella-100-titanio-puro-titanox-it).
 *
 * STRUKTURA ORIGINALA:
   1. "IN AZIONE": naslov + vodoravni karusel 5 pokoncnih videov kuhanja - pri nas enako (5 videov originala, karusel s puscicami)
   2. "Hanno ritrovato il piacere di cucinare" + ocena + karusel kartic kupcev (fotografija ali video zgoraj, citat, ime, preverjen kupec) - pri nas enako, 6 kartic (videi in fotografije originala; znamka na etiketi in vrecki zamenjana z NORIKS, fotografije z vidno tujo znamko izpuscene); tuja ocena/stevilo mnenj zamenjana z nasim (4,8 / 1.081)
   3. trak logotipov medijev (ticker) - IZPUSCENO: tuje znamke medijev
   4. "7 MOTIVI": naslov + 7 ostevilcenih vrstic slika/video ob besedilu - pri nas 7 vrstic cik-cak z mediji originala (4 videi, 3 slike); "dozivljenjsko jamstvo" zamenjano z izdrzljivostjo, zdravstvene trditve izpuscene
   5. gumb CTA - IZPUSCENO (brez CTA blokov)
   6. "IL PROBLEMA": naslov + 3 kartice s sliko v vrsti (lijepljenje, premaz v hrani, nova tava vsake 2 godine) - pri nas enako, 3 kartice z ikonami in slikami originala
   7. slideshow brez vsebine - IZPUSCENO
   8. "RECENSIONI DEI CLIENTI": karusel tekstnih mnenj z zvezdicami, naslovom in imenom - pri nas mreza 6 kartic mnenj (3 v vrsti) + nasa ocena
   9. promo slika ustanovitelja s tujo znamko in akcijo - IZPUSCENO (tuja znamka, akcija)
  10. ponovljena nakupna skatla - IZPUSCENO (je ze zgoraj)
  11. FAQ - pri nas FAQ v sekciji mnenj (Informacije o proizvodu)
  12. "OFFERTA LIMITATA" z odstevalnikom - IZPUSCENO (promo)
  13. 4 ikone (brezplacna dostava, podpora, 30 dni, varno placilo) - pri nas skupna sekcija NORIKS pogoji na koncu
 * BARVA ORIGINALA: #273b84 (temno modre oznake in gumbi na infografikah originala); svetel ton za --bg #eef1f8, akcent #273b84
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$wspt_tema = get_template_directory_uri();
$wspt_img = $wspt_tema . '/img/puretitan/';
$wspt_svg = '<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">';
$wspt_vid = function ( $pot ) use ( $wspt_tema ) {
	return '<video src="' . esc_url( $wspt_tema . $pot ) . '" poster="' . esc_url( $wspt_tema . str_replace( '.mp4', '.jpg', $pot ) ) . '" autoplay muted loop playsinline webkit-playsinline preload="metadata"></video>';
};
$wspt_razlogi = array(
	array( 'video' => '/img/puretitan/noriks-puretitan-razlog-1.mp4', 'znacka' => 'Bez powłoki', 'naslov' => 'Powierzchnia, do której <em>nic nie przywiera</em>',
		'p' => array( 'Jedzenie naturalnie słabo przywiera do czystego tytanu, a kuta powierzchnia patelni tworzy tysiące drobnych wypukłości, które ograniczają kontakt jedzenia z dnem. Właśnie to połączenie sprawia, że jajka, ryby i mięso odchodzą same – bez żadnej powłoki.',
			'Nie potrzebujesz specjalnych sztuczek ani długiego rozgrzewania jak przy zwykłej patelni ze stali nierdzewnej. Gotujesz normalnie, podważasz łopatką i jedzenie się ześlizguje.' ),
		'zak' => 'Jajko ześlizguje się z patelni – nawet bez powłoki.' ),
	array( 'slika' => '/img/puretitan/noriks-puretitan-razlog-2.webp', 'alt' => 'Klasyczna patelnia ze zniszczoną powłoką i patelnia z czystego tytanu na kuchence gazowej', 'znacka' => 'Bez PFAS', 'naslov' => 'Bez powłoki – <em>bez PFAS, PTFE i PFOA</em>',
		'p' => array( 'W klasycznej patelni powłoka z czasem się zużywa, a jej drobne kawałki trafiają do jedzenia. NORIKS PureTitan nie ma powłoki, która mogłaby się łuszczyć – gotujesz bezpośrednio na powierzchni z czystego tytanu.',
			'Nie ma warstwy chemicznej, nie ma impregnacji i nie ma ukrytych dodatków. Na patelni jest tylko to, co na nią położysz: twoje jedzenie.' ),
		'zak' => 'Tylko tytan i twoje jedzenie – nic pomiędzy.' ),
	array( 'slika' => '/img/puretitan/noriks-puretitan-razlog-3.webp', 'alt' => 'Łosoś z makaronem na patelni z czystego tytanu', 'znacka' => 'Równomiernie', 'naslov' => 'Tytan dla <em>pełniejszego smaku</em>',
		'p' => array( 'Patelnia szybko się nagrzewa, a ciepło rozchodzi się równomiernie po całym dnie – bez zimnych brzegów i przypalonego środka. Mięso zyskuje ładną skórkę, warzywa się zapiekają, a soki zostają w potrawie.',
			'Równomierne smażenie to mniej mieszania i mniej zgadywania: danie jest usmażone tak samo od brzegu do środka i ma pełniejszy smak.' ),
		'zak' => 'Równo usmażone od brzegu do środka.' ),
	array( 'slika' => '/img/puretitan/noriks-puretitan-razlog-4-pl.webp?v=2', 'alt' => 'Jajko smażone na klasycznej patelni z dużą ilością oleju i na patelni z tytanu z małą ilością oleju', 'znacka' => '', 'naslov' => '<em>3 razy mniej</em> oleju',
		'p' => array( 'Nie musisz już topić jedzenia w oleju, żeby danie się udało. Kuta powierzchnia potrzebuje tylko kropli tłuszczu, by dać ten sam efekt – jajko, naleśnik czy stek nie przywierają nawet przy małej ilości oleju.',
			'Mniej oleju na patelni to lżejsze danie na talerzu i mniej tłustych plam na kuchence.' ),
		'zak' => 'Wystarczy kropla oleju.' ),
	array( 'video' => '/img/puretitan/noriks-puretitan-razlog-5.mp4', 'znacka' => 'Każda płyta', 'naslov' => 'Na <em>każdy rodzaj płyty</em>',
		'p' => array( 'Indukcja, gaz, płyta elektryczna, ceramiczna czy piekarnik – patelnia działa na wszystkich rodzajach płyt i bez trudu odnajdzie się w twojej kuchni.',
			'Dno patelni jest przystosowane do indukcji, a w piekarniku wytrzymuje do 260 °C. Mięso obsmażasz na płycie, a kończysz w piekarniku – na tej samej patelni.' ),
		'zak' => 'Jedna patelnia na płytę i do piekarnika.' ),
	array( 'video' => '/img/puretitan/noriks-puretitan-razlog-6.mp4', 'znacka' => 'Zmywarka', 'naslov' => 'Czyści się <em>w kilka sekund</em>',
		'p' => array( 'Ciepła woda, odrobina płynu i jedno pociągnięcie gąbką – i patelnia jest jak nowa. Jedzenie nie przywiera i się nie przypala, więc nie ma szorowania ani namaczania przez noc.',
			'Patelnię można też myć w zmywarce, ale prawdopodobnie nawet nie będzie to potrzebne.' ),
		'zak' => 'Gąbka, woda – i gotowe.' ),
	array( 'video' => '/img/puretitan/noriks-puretitan-razlog-7.mp4?v=2', 'znacka' => 'Z metalu', 'naslov' => 'Wykonana z metalu, <em>stworzona na lata</em>',
		'p' => array( 'To nie jest jednorazowa patelnia z powłoką, która tylko wygląda jak tytan. Jest wykonana z metalu, odporna i stworzona, by na lata zostać w twojej kuchni.',
			'Metalowych łopatek, trzepaczek i szczypiec możesz używać bez obaw – nie ma powłoki, która mogłaby się porysować albo zedrzeć.' ),
		'zak' => 'Kup raz – gotuj latami.' ),
);
$wspt_kupci = array(
	array( 'video' => '/img/puretitan/noriks-puretitan-kupac-1.mp4?v=2', 'ime' => 'Weronika S.', 't' => 'Nagrałam swój pierwszy przepis na tej patelni. Miałam dość gotowania na patelni, z której łuszczy się powłoka. Teraz gotuję na luzie i nic nie przywiera. Polecam w 100%!' ),
	array( 'slika' => '/img/puretitan/noriks-puretitan-kupac-2-pl.webp', 'alt' => 'Pieczony kurczak z ziemniakami na patelni z czystego tytanu', 'ime' => 'Katarzyna M.', 't' => 'Pierwszy kurczak na nowej patelni. Trochę się bałam, że bez powłoki przywrze, ale nic z tych rzeczy. A mycie zajęło mi tylko dwie minuty. Jestem zadowolona z zakupu.' ),
	array( 'video' => '/img/puretitan/noriks-puretitan-kupac-3.mp4', 'ime' => 'Paulina W.', 't' => 'Wzięłam ją, żeby pozbyć się starej patelni z powłoką, a w końcu najbardziej zachwyciła mnie jakość smażenia. Dania zawsze mi wychodzą bez większego wysiłku.' ),
	array( 'slika' => '/img/puretitan/noriks-puretitan-kupac-4.webp?v=2', 'alt' => 'Klient trzyma patelnię z czystego tytanu nad ogrodowym grillem', 'ime' => 'Andrzej D.', 't' => 'Gotuję prawie codziennie, a na patelni nie ma jeszcze ani jednej rysy. To jasne – najlepsza inwestycja, jaką mogłem zrobić dla swojej kuchni.' ),
	array( 'video' => '/img/puretitan/noriks-puretitan-kupac-5.mp4', 'ime' => 'Elena R.', 't' => 'Moją specjalnością są kotleciki mielone. Na starej patelni przywierały, rozpadały się i ciągle musiałam skrobać. Teraz same się ześlizgują, a smażenie jest dużo bardziej równomierne.' ),
	array( 'slika' => '/img/puretitan/noriks-puretitan-kupac-6.webp', 'alt' => 'Mama z dziećmi w kuchni trzyma patelnię z czystego tytanu', 'ime' => 'Elżbieta B.', 't' => 'Chciałam patelni bez powłoki, na której spokojnie gotuję dla całej rodziny. Dzieci jedzą swoje ulubione dania, a ja nie myślę o tym, co łuszczy się z patelni.' ),
);
$wspt_recenzije = array(
	array( 'Gotuję spokojniej', 'Wcześniej nie zastanawiałam się nad powierzchnią, na której gotuję… teraz zwracam na to uwagę. Weszło mi to w nawyk i szczerze mówiąc, zmieniło całe moje podejście do gotowania. Dziękuję!', 'Natalia P.' ),
	array( 'Jedyna patelnia, która dotrzymuje obietnicy', 'Próbowałem wszystkiego – żeliwa, stali nierdzewnej, ceramiki. Nic nie wytrzymało długo. Tę mam od 8 miesięcy: zero rys, nic nie przywiera. Łosoś odchodzi sam.', 'Marek B.' ),
	array( 'Mniej zmartwień', 'Gotuję na szybko, kiedy wracam z pracy, i denerwowało mnie, gdy jedzenie przywierało albo się przypalało. Teraz wszystko jest czystsze, szybsze i prostsze. Oszczędzam czas.', 'Sara T.' ),
	array( 'Prosto, szybko, bez stresu', 'Szczerze, przywróciła mi przyjemność z gotowania. Jest łatwa w użyciu, prawie nic nie przywiera i nie muszę myśleć o każdym ruchu.', 'Kamila F.' ),
	array( 'Czuć różnicę', 'Wypróbowałam sporo patelni i ta jest naprawdę inna. Smażenie jest bardziej równomierne, czystsze i mam większą kontrolę. Nie ma porównania z patelniami z powłoką.', 'Eliza G.' ),
	array( 'Bez komplikacji', 'Nie jestem kucharką, chcę po prostu gotować bez komplikacji. Ta patelnia robi dokładnie to. I nie ma już powłoki, która łuszczy się do jedzenia. Tylko tego potrzebowałam.', 'Amelia L.' ),
);
?>
<div class="wspt">

<section class="wspt__s wspt__s--bg"><div class="wspt__v">
  <div class="wspt__kicker wspt__c">W akcji</div>
  <h2 class="wspt__h2 wspt__c">NORIKS PureTitan <em>w prawdziwej kuchni</em></h2>
  <p class="wspt__p wspt__c">Jajka, steki, ryby i warzywa – zobacz, jak jedzenie smaży się i odchodzi od kutej powierzchni z czystego tytanu, bez powłoki i bez dużej ilości oleju.</p>
  <div class="wspt__kar wspt__kar--vid" data-wspt-kar>
    <?php foreach ( array( '/img/puretitan/noriks-puretitan-na-djelu-1.mp4', '/img/puretitan/noriks-puretitan-na-djelu-2.mp4', '/img/puretitan/noriks-puretitan-na-djelu-3.mp4', '/img/puretitan/noriks-puretitan-na-djelu-4.mp4?v=2', '/img/puretitan/noriks-puretitan-na-djelu-5.mp4' ) as $wspt_v ) : ?>
    <div class="wspt__vk"><?php echo $wspt_vid( $wspt_v ); ?></div>
    <?php endforeach; ?>
  </div>
  <p class="wspt__zak">Gotujesz normalnie – a jedzenie samo odchodzi.</p>
</div></section>

<section class="wspt__s"><div class="wspt__v">
  <div class="wspt__kicker wspt__c">Klienci gotują</div>
  <h2 class="wspt__h2 wspt__c">Znów cieszą się gotowaniem <em>bez powłoki</em></h2>
  <div class="wspt__ocena"><span class="wspt__zv">★★★★★</span><strong>Świetnie 4,8 / 5</strong><span>na podstawie 1081 opinii</span></div>
  <div class="wspt__kar wspt__kar--kup" data-wspt-kar>
    <?php foreach ( $wspt_kupci as $k ) : ?>
    <div class="wspt__kk">
      <div class="wspt__kkm"><?php echo isset( $k['video'] ) ? $wspt_vid( $k['video'] ) : '<img src="' . esc_url( $wspt_tema . $k['slika'] ) . '" alt="' . esc_attr( $k['alt'] ) . '" loading="eager" decoding="async">'; ?></div>
      <div class="wspt__kkt">
        <span class="wspt__prov"><?php echo $wspt_svg; ?><circle cx="12" cy="12" r="9"/><path d="M7.8 12.3l2.8 2.8 5.6-5.8"/></svg>Zweryfikowany klient</span>
        <p>„<?php echo esc_html( $k['t'] ); ?>“</p>
        <strong><?php echo esc_html( $k['ime'] ); ?></strong>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <p class="wspt__zak">Od pierwszego jajka po niedzielny obiad – patelnia, po którą sięgają codziennie.</p>
</div></section>

<section class="wspt__s wspt__s--bg"><div class="wspt__v">
  <div class="wspt__kicker wspt__c">7 powodów</div>
  <h2 class="wspt__h2 wspt__c">Dlaczego NORIKS PureTitan będzie <em>ostatnią patelnią, jaką kupisz</em></h2>
  <p class="wspt__p wspt__c">Patelnia z czystego tytanu, która zastępuje wszystkie inne.</p>
  <div class="wspt__razlogi">
    <?php foreach ( $wspt_razlogi as $n => $r ) : ?>
    <div class="wspt__dva<?php echo $n % 2 ? ' wspt__dva--rev' : ''; ?>">
      <div class="wspt__media"><?php echo isset( $r['video'] ) ? $wspt_vid( $r['video'] ) : '<img src="' . esc_url( $wspt_tema . $r['slika'] ) . '" alt="' . esc_attr( $r['alt'] ) . '" loading="eager" decoding="async">'; ?><?php if ( $r['znacka'] ) : ?><span class="wspt__znacka"><?php echo esc_html( $r['znacka'] ); ?></span><?php endif; ?></div>
      <div>
        <span class="wspt__st"><?php echo (int) $n + 1; ?></span>
        <h3 class="wspt__h3"><?php echo wp_kses( $r['naslov'], array( 'em' => array() ) ); ?></h3>
        <?php foreach ( $r['p'] as $p ) : ?><p class="wspt__p"><?php echo esc_html( $p ); ?></p><?php endforeach; ?>
        <p class="wspt__zak"><?php echo esc_html( $r['zak'] ); ?></p>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div></section>

<section class="wspt__s"><div class="wspt__v">
  <div class="wspt__kicker wspt__c">Problem</div>
  <h2 class="wspt__h2 wspt__c">Klasyczne patelnie <em>nie dotrzymują obietnic</em></h2>
  <p class="wspt__p wspt__c">Za pięknymi obietnicami kryje się patelnia, która się zużywa, łuszczy i którą co kilka lat trzeba kupować od nowa.</p>
  <div class="wspt__grid">
    <div class="wspt__k"><div class="wspt__km"><img src="<?php echo esc_url( $wspt_img . 'noriks-puretitan-problem-1.webp' ); ?>" alt="Jajko przywarte do zniszczonej patelni z powłoką" loading="eager" decoding="async"><span class="wspt__kst">1</span></div><div class="wspt__kt"><span class="wspt__ik"><?php echo $wspt_svg; ?><circle cx="12" cy="12" r="8.5"/><path d="M8 15c1-1.2 2.4-1.8 4-1.8s3 .6 4 1.8"/><path d="M9 9.5h.01M15 9.5h.01"/></svg></span><strong>W końcu wszystko przywiera</strong><p>Powłoka zużywa się przy każdym gotowaniu. Jedzenie przywiera, potrzeba coraz więcej tłuszczu, a danie i tak się nie udaje.</p></div></div>
    <div class="wspt__k"><div class="wspt__km"><img src="<?php echo esc_url( $wspt_img . 'noriks-puretitan-problem-2.webp' ); ?>" alt="Stek i fasolka szparagowa na talerzu ze znakiem ostrzegawczym" loading="eager" decoding="async"><span class="wspt__kst">2</span></div><div class="wspt__kt"><span class="wspt__ik"><?php echo $wspt_svg; ?><path d="M12 3l9 16H3z"/><path d="M12 10v4M12 17h.01"/></svg></span><strong>Powłoka ląduje na talerzu</strong><p>Przy każdym gotowaniu powłoka się zużywa i łuszczy. Jej drobne kawałki trafiają do jedzenia całej rodziny.</p></div></div>
    <div class="wspt__k"><div class="wspt__km"><img src="<?php echo esc_url( $wspt_img . 'noriks-puretitan-problem-3.webp' ); ?>" alt="Stare zniszczone patelnie w koszu na śmieci" loading="eager" decoding="async"><span class="wspt__kst">3</span></div><div class="wspt__kt"><span class="wspt__ik"><?php echo $wspt_svg; ?><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/><path d="M10 11v6M14 11v6"/></svg></span><strong>Nowa patelnia co 2 lata</strong><p>Powłoka się zużywa i patelnia ląduje w śmieciach. Tanie przy zakupie, a w ciągu 10 lat kosztują cię prawie 650 zł.</p></div></div>
  </div>
  <p class="wspt__zak">Dlatego stworzyliśmy patelnię bez powłoki – z czystego tytanu.</p>
</div></section>

<section class="wspt__s wspt__s--bg"><div class="wspt__v">
  <div class="wspt__kicker wspt__c">Opinie klientów</div>
  <h2 class="wspt__h2 wspt__c">Co mówią ci, którzy <em>już na niej gotują</em></h2>
  <div class="wspt__grid wspt__grid--rec">
    <?php foreach ( $wspt_recenzije as $r ) : ?>
    <div class="wspt__rk">
      <span class="wspt__zv">★★★★★</span>
      <strong class="wspt__rn"><?php echo esc_html( $r[0] ); ?></strong>
      <p><?php echo esc_html( $r[1] ); ?></p>
      <div class="wspt__ri"><span class="wspt__av"><?php echo esc_html( mb_substr( $r[2], 0, 1 ) ); ?></span><span><strong><?php echo esc_html( $r[2] ); ?></strong> · Zweryfikowana opinia</span></div>
    </div>
    <?php endforeach; ?>
  </div>
  <p class="wspt__zak"><span class="wspt__vel">4,8 / 5</span> na podstawie 1081 opinii i ponad 120 000 klientów.</p>
</div></section>

<section class="wspt__s npg-s"><?php $npg = array( 'izdelek' => 'NORIKS PureTitan', 'barva' => '#273b84' ); include __DIR__ . '/noriks-pogoji.php'; ?></section>
</div>
<style>
.wspt{color:#1c1c1c;font-family:inherit}
.wspt__s{padding:72px 0;background:#fff}.wspt__s.wspt__s--bg{background:#eef1f8}
.wspt__v{width:100%;max-width:1240px;margin:0 auto;padding:0 24px;box-sizing:border-box}
.wspt__c{text-align:center}
.wspt__kicker{font-size:12.5px;letter-spacing:1.8px;text-transform:uppercase;color:#273b84;margin:0 0 8px;font-weight:700}
.wspt__kicker::before{content:"";display:inline-block;width:22px;height:2px;background:#273b84;vertical-align:middle;margin:-2px 10px 0 0;border-radius:2px}
.wspt__h2{font-size:clamp(24px,3vw,34px);font-weight:800;line-height:1.2;margin:0 0 18px;color:#1c1c1c}.wspt__h2 em,.wspt__h3 em{font-style:italic;color:#273b84}
.wspt__h3{font-size:clamp(21px,2.4vw,27px);font-weight:800;line-height:1.25;margin:0 0 14px;color:#1c1c1c}
.wspt__p{font-size:15.5px;line-height:1.65;color:#333;margin:0 0 14px}
.wspt__zak{font-size:16px;font-weight:800;line-height:1.5;margin:22px 0 0}
.wspt__v>.wspt__zak{text-align:center}
.wspt__dva .wspt__zak{border-left:3px solid #273b84;padding-left:14px;margin-top:16px}
/* karusel */
.wspt__karw{position:relative;margin-top:26px}
.wspt__kar{display:grid;grid-auto-flow:column;gap:20px;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:none;padding:4px 2px 14px}
.wspt__kar::-webkit-scrollbar{display:none}
.wspt__kar>*{scroll-snap-align:start}
.wspt__kar--vid{grid-auto-columns:calc((100% - 80px) / 5)}
.wspt__kar--kup{grid-auto-columns:calc((100% - 40px) / 3)}
.wspt__pus{position:absolute;top:50%;transform:translateY(-50%);width:44px;height:44px;border-radius:50%;border:0;background:#fff;box-shadow:0 4px 14px rgba(39,59,132,.25);font-size:24px;line-height:44px;cursor:pointer;z-index:2;color:#273b84;padding:0}
.wspt__pus--l{left:-16px}.wspt__pus--d{right:-16px}
.wspt__vk{border-radius:16px;overflow:hidden;aspect-ratio:9/16;background:#1c1c1c;box-shadow:0 10px 26px rgba(39,59,132,.18)}
.wspt__vk video{width:100%;height:100%;object-fit:cover;display:block}
/* kupci */
.wspt__ocena{display:flex;align-items:center;justify-content:center;gap:10px;flex-wrap:wrap;font-size:15px;color:#444;margin:-4px 0 0}
.wspt__ocena strong{font-size:17px;color:#1c1c1c}
.wspt__zv{color:#e0a33c;letter-spacing:2px;font-size:17px}
.wspt__kk{background:#fff;border-radius:16px;overflow:hidden;display:flex;flex-direction:column;box-shadow:0 8px 24px rgba(39,59,132,.12)}
.wspt__kkm{aspect-ratio:1/1;background:#1c1c1c}.wspt__kkm img,.wspt__kkm video{width:100%;height:100%;object-fit:cover;display:block}
.wspt__kkt{padding:20px 22px 22px;flex:1;display:flex;flex-direction:column}
.wspt__kkt p{margin:10px 0 14px;font-size:15.5px;line-height:1.55;color:#333;flex:1}
.wspt__kkt strong{font-size:15px}
.wspt__prov{display:inline-flex;align-items:center;gap:6px;font-size:12.5px;font-weight:700;letter-spacing:.6px;text-transform:uppercase;color:#1f8a4c}
.wspt__prov svg{width:18px;height:18px}
/* 7 razloga */
.wspt__razlogi{display:flex;flex-direction:column;gap:56px;margin-top:34px}
.wspt__dva{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center}.wspt__dva--rev>div:first-child{order:2}
.wspt__media{position:relative;border-radius:16px;overflow:hidden;box-shadow:0 14px 34px rgba(39,59,132,.20);aspect-ratio:4/5;background:#1c1c1c}
.wspt__media img,.wspt__media video{width:100%;height:100%;object-fit:cover;display:block}
.wspt__razlogi .wspt__media{aspect-ratio:1/1}
.wspt__znacka{position:absolute;left:16px;top:16px;background:#fff;color:#273b84;font-size:12px;font-weight:800;letter-spacing:1px;text-transform:uppercase;padding:7px 12px;border-radius:20px;box-shadow:0 4px 12px rgba(0,0,0,.15)}
.wspt__st{display:inline-flex;align-items:center;justify-content:center;width:46px;height:46px;border-radius:50%;background:#273b84;color:#fff;font-size:20px;font-weight:800;margin:0 0 14px;box-shadow:0 6px 14px rgba(39,59,132,.30)}
/* problem */
.wspt__grid{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;margin-top:26px;align-items:stretch}
.wspt__k{background:#fff;border-radius:16px;overflow:hidden;display:flex;flex-direction:column;box-shadow:0 8px 24px rgba(39,59,132,.12);transition:transform .2s,box-shadow .2s}
.wspt__k:hover,.wspt__rk:hover{transform:translateY(-3px);box-shadow:0 14px 30px rgba(39,59,132,.20)}
.wspt__km{position:relative}.wspt__km img{width:100%;aspect-ratio:4/3;object-fit:cover;display:block}
.wspt__kst{position:absolute;left:14px;top:14px;width:36px;height:36px;border-radius:50%;background:#c62828;color:#fff;font-weight:800;display:flex;align-items:center;justify-content:center}
.wspt__kt{padding:22px 24px 24px;text-align:center;flex:1}
.wspt__kt strong{display:block;font-size:18px;font-weight:800;margin:0 0 8px}.wspt__kt p{margin:0;font-size:15px;line-height:1.6;color:#444}
.wspt__ik{width:54px;height:54px;border-radius:50%;background:#dfe5f3;color:#273b84;border:1px solid #273b84;display:flex;align-items:center;justify-content:center;margin:-50px auto 12px;position:relative;box-shadow:0 0 0 5px #fff}
/* recenzije */
.wspt__rk{background:#fff;border-radius:16px;padding:26px 24px;display:flex;flex-direction:column;box-shadow:0 8px 24px rgba(39,59,132,.10);transition:transform .2s,box-shadow .2s}
.wspt__rn{display:block;font-size:17px;font-weight:800;margin:8px 0 8px}
.wspt__rk p{margin:0 0 16px;font-size:15.5px;line-height:1.55;color:#333;flex:1}
.wspt__ri{display:flex;align-items:center;gap:10px;font-size:14px;color:#555}
.wspt__av{width:38px;height:38px;border-radius:50%;background:#dfe5f3;color:#273b84;font-weight:800;display:flex;align-items:center;justify-content:center;flex:0 0 38px}
.wspt__vel{font-size:22px;color:#273b84}
@media (max-width:860px){
  .wspt__s{padding:48px 0}
  .wspt__v{padding:0 16px}
  .wspt__dva{grid-template-columns:1fr;gap:22px}.wspt__dva--rev>div:first-child{order:0}
  .wspt__razlogi{gap:44px}
  .wspt__kar--vid{grid-auto-columns:46%}
  .wspt__kar--kup{grid-auto-columns:84%}
  .wspt__pus--l{left:4px}.wspt__pus--d{right:4px}
  .wspt__grid{grid-template-columns:1fr;gap:30px}
}
@media (min-width:561px) and (max-width:860px){.wspt__grid--rec{grid-template-columns:1fr 1fr;gap:20px}}
</style>
<script>
(function(){document.querySelectorAll('[data-wspt-kar]').forEach(function(k){
  var w=document.createElement('div');w.className='wspt__karw';k.parentNode.insertBefore(w,k);w.appendChild(k);
  ['l','d'].forEach(function(s){var b=document.createElement('button');b.type='button';b.className='wspt__pus wspt__pus--'+s;b.setAttribute('aria-label',s==='l'?'Prethodno':'Sljedeće');b.innerHTML=s==='l'?'&#8249;':'&#8250;';
    b.addEventListener('click',function(){var x=k.firstElementChild;var d=x?x.getBoundingClientRect().width+20:300;k.scrollBy({left:s==='l'?-d:d,behavior:'smooth'});});w.appendChild(b);});
});})();
</script>
