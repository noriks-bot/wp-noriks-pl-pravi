<?php
/**
 * NORIKS KneeSleeve — kompresijske navlake za koljena i noge: why sekcije po strukturi originala (reabtec.com/products/knitec-compression-supports-for-knees-and-legs).
 *
 * STRUKTURA ORIGINALA:
   1. trak logotipov medijev (Runner's World, Men's Health) - pri nas trak 4 prednosti z ikonami (tujih medijev in znamk ne kazemo)
   2. Our Athletes Trust: karusel fotografij sportnikov z imeni in opisi - pri nas mreza 3 fotografij sportnikov (3 v vrsti) z opisom sporta; imena tujih sportnikov, klubov in znamk izpuscena, logotipi na oblacilih odstranjeni
   3. video levo, besedilo desno: Regain control of your performance and mobility - pri nas video z originala (kader brez tuje znamke) + besedilo
   4. besedilo levo, animacija desno: Relieve pain and protect your knees - pri nas animacija z originala (mp4) + besedilo o oporu in stabilnosti (brez zdravstvenih trditev)
   5. promo trak BUY 2 GET 1 FREE - IZPUSCENO (tekoci promo trak, ponudbe ne nudimo)
   6. slika levo, besedilo desno: Reducing inflammation and swelling - pri nas slika z originala + besedilo o udobju kompresije (brez zdravstvenih trditev)
   7. besedilo levo, slika desno: One Solution. Multiple Conditions (seznam stanj) - pri nas slika z lokaliziranim seznamom aktivnosti (diagnoze zamenjane z aktivnostmi) + besedilo, nosenje v paru
   8. mnenja Trustpilot (kartice z mnenji) - pri nas 3 kartice mnenj z zvezdicami; Trustpilot in tuja ocena izpuscena, zdravstvene trditve izpuscene
   9. mreza 3 slik + besedilo: KniTec V2 is here - Lighter. Cooler. Stronger. - pri nas naslov + besedilo, pod tem mreza 3 slik (lokalizirane infografike)
   10. slika (tablica velikosti) + besedilo: New sizing - pri nas slika tablice (HR, samo EU cm) + tabela velikosti
   11. Beware of imitations + Over 46,000 athletes (samo besedilo) - IZPUSCENO: tuja znamka in tuje stevilo kupcev (nase stevilo v NORIKS pogojih)
   12. Customer Reviews s fotografijami - pri nas 3 kartice mnenj s fotografijami kupcev
   13. FAQ - pri nas FAQ v sekciji mnenj (Informacije o proizvodu)
   14. Featured collections, blog, Need help - IZPUSCENO (drugi izdelki tuje trgovine)
   15. Instagram galerija: Real people. Real results. - pri nas karusel 5 fotografij (napisi na majicah lokalizirani v NORIKS)
 * BARVA ORIGINALA: #d8dc1e (neonsko rumena barva znamke na slikah in vodnih zigih originala, crni izdelki); svetel ton za --bg #f6f7dc, akcent #5c5e0c
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$wsk_img = get_template_directory_uri() . '/img/kneesleeve/';
$wsk_svg = '<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">';
?>
<div class="wsknee">

<section class="wsknee__s wsknee__s--bg wsknee__traka"><div class="wsknee__v wsknee__tmreza">
  <div class="wsknee__tk"><span class="wsknee__ti"><?php echo $wsk_svg; ?><path d="M12 3c3 3.5 5 6.3 5 9a5 5 0 0 1-10 0c0-2.7 2-5.5 5-9z"/></svg></span><div class="wsknee__tt"><strong>Lekkie i przewiewne</strong><span>Dzianina, która oddycha nawet na długich treningach</span></div></div>
  <div class="wsknee__tk"><span class="wsknee__ti"><?php echo $wsk_svg; ?><rect x="4" y="5" width="16" height="5" rx="2.5"/><path d="M7 7.5h.01M10 7.5h.01M13 7.5h.01M16 7.5h.01"/><path d="M8 10v9M16 10v9"/></svg></span><div class="wsknee__tt"><strong>Silikon antypoślizgowy</strong><span>Trzymają się na miejscu nawet na długich dystansach</span></div></div>
  <div class="wsknee__tk"><span class="wsknee__ti"><?php echo $wsk_svg; ?><circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="4.5"/><circle cx="12" cy="12" r="1"/></svg></span><div class="wsknee__tt"><strong>Ukierunkowana kompresja</strong><span>Obejmuje kolano, łydkę i udo</span></div></div>
  <div class="wsknee__tk"><span class="wsknee__ti"><?php echo $wsk_svg; ?><circle cx="14" cy="4.5" r="2"/><path d="M8 21l3-6 3 2v4M6 12l3-3 4 1 3 3 3 1"/></svg></span><div class="wsknee__tt"><strong>Do każdego sportu</strong><span>Bieganie, siłownia, piłka nożna, Hyrox</span></div></div>
</div></section>

<section class="wsknee__s"><div class="wsknee__v">
  <div class="wsknee__kicker wsknee__c">Noszą je ci, którzy trenują</div>
  <h2 class="wsknee__h2 wsknee__c">Sportowcy im ufają – <em>na bieżni, boisku i siłowni</em></h2>
  <p class="wsknee__p wsknee__c">Trenerzy, biegacze i zawodnicy noszą je tam, gdzie kolana i nogi pracują najwięcej: na bieżni lekkoatletycznej, na siłowni i na zawodach. Kompresja podąża za każdym ruchem, a opaski trzymają się na miejscu od pierwszego do ostatniego powtórzenia.</p>
  <div class="wsknee__grid wsknee__g3">
    <div class="wsknee__k"><div class="wsknee__km"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-sportas-1.webp' ); ?>" alt="Sportowiec na bieżni lekkoatletycznej z opaskami kompresyjnymi na nogach" loading="eager" decoding="async"></div><div class="wsknee__kt"><span class="wsknee__oz">Lekkoatletyka</span><strong>Trener przygotowania sportowego</strong><p>Codziennie na bieżni: szybkość, siła i prawidłowy ruch – z kompresją, która nie przeszkadza.</p></div></div>
    <div class="wsknee__k"><div class="wsknee__km"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-sportasica-2.webp' ); ?>" alt="Sportsmenka odpoczywa na bieżni lekkoatletycznej w opaskach kompresyjnych" loading="eager" decoding="async"></div><div class="wsknee__kt"><span class="wsknee__oz">Bieganie</span><strong>Biegaczka długodystansowa</strong><p>Kilometry na bieżni i szosie – opaski nie zsuwają się i nie obcierają nawet na długich treningach.</p></div></div>
    <div class="wsknee__k"><div class="wsknee__km"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-sportas-3.webp' ); ?>" alt="Zawodnik Hyrox z workiem na ramionach i opaską kompresyjną na kolanie" loading="eager" decoding="async"></div><div class="wsknee__kt"><span class="wsknee__oz">Hyrox</span><strong>Zawodnik i trener</strong><p>Wykroki, przysiady i noszenie ciężarów – poczucie stabilności w kolanie przez cały wyścig.</p></div></div>
  </div>
  <p class="wsknee__zak">Od pierwszego treningu po zawody – opaski, które pracują z tobą.</p>
</div></section>

<section class="wsknee__s wsknee__s--bg"><div class="wsknee__v wsknee__dva">
  <div class="wsknee__media"><video src="<?php echo esc_url( get_template_directory_uri() . '/img/kneesleeve/noriks-kneesleeve-pokret-video.mp4' ); ?>" poster="<?php echo esc_url( get_template_directory_uri() . '/img/kneesleeve/noriks-kneesleeve-pokret-video.jpg' ); ?>" autoplay muted loop playsinline webkit-playsinline preload="auto"></video><span class="wsknee__znacka">Nowa generacja</span></div>
  <div>
    <div class="wsknee__kicker">Mobilność i wyniki</div>
    <h2 class="wsknee__h2">Odzyskaj kontrolę nad <em>swoim ruchem</em></h2>
    <p class="wsknee__p">Więcej <em>wygody</em>, więcej <em>wsparcia</em> i lepsze <em>samopoczucie w ruchu</em> – to obietnica nowego modelu. Gdy kolana dają ci się we znaki po długim dniu lub ciężkim treningu, każdy krok może być wyzwaniem.</p>
    <p class="wsknee__p">Dlatego opaski NORIKS KneeSleeve mają ukierunkowane wzmocnienie wokół kolana i wzdłuż całej nogi – żeby poruszać się swobodniej, trenować pewniej i żyć bez ograniczeń. Kompresyjna dzianina obejmuje kolano, łydkę i udo i podąża za każdym ruchem.</p>
    <ul class="wsknee__kv">
      <li><em>Ukierunkowana kompresja</em> – wsparcie wokół kolana i wzdłuż nogi</li>
      <li><em>Dzianina podążająca za ruchem</em> – bez ograniczeń</li>
      <li><em>Silikonowy brzeg</em> – opaska trzyma się na miejscu</li>
    </ul>
    <p class="wsknee__zak">Poruszaj się swobodniej – krok po kroku.</p>
  </div>
</div></section>

<section class="wsknee__s"><div class="wsknee__v wsknee__dva wsknee__dva--rev">
  <div class="wsknee__media"><video src="<?php echo esc_url( get_template_directory_uri() . '/img/kneesleeve/noriks-kneesleeve-koljeno-video.mp4' ); ?>" poster="<?php echo esc_url( get_template_directory_uri() . '/img/kneesleeve/noriks-kneesleeve-koljeno-video.jpg' ); ?>" autoplay muted loop playsinline webkit-playsinline preload="auto"></video></div>
  <div>
    <div class="wsknee__kicker">Wsparcie kolana</div>
    <h2 class="wsknee__h2">Stabilność i ochrona <em>dla twoich kolan</em></h2>
    <p class="wsknee__p">Opaski otulają kolana jak druga skóra i dają precyzyjne, równomierne wsparcie wokół stawu. Nie uciskają w jednym miejscu, tylko rozkładają nacisk na całą powierzchnię – więc ledwo je czujesz.</p>
    <p class="wsknee__p">Towarzyszą ci podczas długiego lub intensywnego wysiłku i dają <em>większą stabilność</em> i <em>trwałą wygodę</em> – od rozgrzewki po ostatni kilometr. Wiele osób nosi je też na długich spacerach albo gdy cały dzień spędza na nogach.</p>
    <ul class="wsknee__kv">
      <li><em>Druga skóra</em> – cienka dzianina, tylko 2 mm</li>
      <li><em>Równomierne wsparcie</em> – bez punktów ucisku</li>
      <li><em>Na długi wysiłek</em> – wygodne nawet po wielu godzinach</li>
    </ul>
    <p class="wsknee__zak">Więcej pewności w każdym kroku.</p>
  </div>
</div></section>

<section class="wsknee__s wsknee__s--bg"><div class="wsknee__v wsknee__dva">
  <div class="wsknee__media"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-kompresija.webp' ); ?>" alt="Opaski kompresyjne obejmują kolano i łydkę" loading="eager" decoding="async"></div>
  <div>
    <div class="wsknee__kicker">W trakcie treningu i po nim</div>
    <h2 class="wsknee__h2">Przyjemna kompresja <em>i lżejsze nogi</em></h2>
    <p class="wsknee__p">Opaski są stworzone do noszenia w trakcie treningu i po nim. Równomierna kompresja obejmuje mięśnie uda i łydki, dzięki czemu nogi mniej „latają” w ruchu, a zmęczenie łatwiej znieść.</p>
    <p class="wsknee__p">Dlatego wiele osób zostawia je na nogach także po aktywności sportowej – dla przyjemniejszego odczucia podczas odpoczynku, powrotu do domu czy rozciągania. Dzianina oddycha, więc nawet po dłuższym noszeniu nie robi się gorąca i lepka.</p>
    <ul class="wsknee__kv">
      <li><em>W trakcie treningu</em> – poczucie stabilności i kontroli</li>
      <li><em>Po treningu</em> – przyjemna kompresja podczas odpoczynku</li>
      <li><em>Przewiewna dzianina</em> – sucho i przyjemnie</li>
    </ul>
    <p class="wsknee__zak">Od rozgrzewki po rozciąganie – w tej samej parze.</p>
  </div>
</div></section>

<section class="wsknee__s"><div class="wsknee__v wsknee__dva wsknee__dva--rev">
  <div class="wsknee__media wsknee__media--kv"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-za-sve-aktivnosti-pl.webp' ); ?>" alt="Opaski kompresyjne do biegania, na siłownię, do piłki nożnej, na górskie wędrówki i długie stanie" loading="eager" decoding="async"></div>
  <div>
    <div class="wsknee__kicker">Jeden produkt, wiele sytuacji</div>
    <h2 class="wsknee__h2">Jedno rozwiązanie <em>do wszystkiego, co robisz</em></h2>
    <p class="wsknee__p">Od biegania i siłowni po piłkę nożną, górskie wędrówki czy pracę, w której cały dzień stoisz – opaski kompresyjne dopasowują się do twoich potrzeb i dają niezawodną wygodę, stabilność i ochronę w każdym kroku.</p>
    <p class="wsknee__p">Dla równomiernego wsparcia zalecamy noszenie ich w <em>parze</em> – bo gdy jedno kolano się męczy, drugie przejmuje obciążenie. Dlatego opaski są sprzedawane jako para, na lewą i prawą nogę.</p>
    <div class="wsknee__red3">
      <div><span class="wsknee__pi"><?php echo $wsk_svg; ?><circle cx="14" cy="4.5" r="2"/><path d="M8 21l3-6 3 2v4M6 12l3-3 4 1 3 3 3 1"/></svg></span><strong>Bieganie</strong><span>szosy i ścieżki</span></div>
      <div><span class="wsknee__pi"><?php echo $wsk_svg; ?><path d="M4 9v6M7 7v10M17 7v10M20 9v6M7 12h10"/></svg></span><strong>Siłownia</strong><span>przysiady, wykroki</span></div>
      <div><span class="wsknee__pi"><?php echo $wsk_svg; ?><path d="M3 20l6-10 4 6 3-4 5 8z"/></svg></span><strong>Góry</strong><span>podejście i zejście</span></div>
    </div>
    <p class="wsknee__zak">Noś je w parze – dla równowagi obu nóg.</p>
  </div>
</div></section>

<section class="wsknee__s wsknee__s--bg"><div class="wsknee__v">
  <div class="wsknee__kicker wsknee__c">Opinie klientów</div>
  <h2 class="wsknee__h2 wsknee__c">Co mówią ci, którzy <em>w nich trenują</em></h2>
  <div class="wsknee__grid wsknee__g3">
    <div class="wsknee__k wsknee__k--tekst"><div class="wsknee__kt"><span class="wsknee__zv">★★★★★</span><strong>Znów trenuję bez strachu</strong><p>Latami męczyłem się z kolanami, a te opaski zrobiły prawdziwą różnicę. Znów mogę trenować bez ciągłego strachu przed każdym ruchem.</p><span class="wsknee__ime"><i class="wsknee__av" aria-hidden="true">D</i>Dariusz K.</span></div></div>
    <div class="wsknee__k wsknee__k--tekst"><div class="wsknee__kt"><span class="wsknee__zv">★★★★★</span><strong>Duża różnica na treningu</strong><p>Gdy tylko zacząłem nosić je na treningach, zauważyłem dużą różnicę – więcej stabilności i dużo więcej pewności w ruchu.</p><span class="wsknee__ime"><i class="wsknee__av" aria-hidden="true">G</i>Grzegorz P.</span></div></div>
    <div class="wsknee__k wsknee__k--tekst"><div class="wsknee__kt"><span class="wsknee__zv">★★★★★</span><strong>Bez tarcia i otarć</strong><p>Kupiłem je przed ultramaratonem i przyszły dzień wcześniej. Zrobiłem ponad 100 000 kroków bez żadnego tarcia i otarć. Polecam każdemu, kto biega długie dystanse.</p><span class="wsknee__ime"><i class="wsknee__av" aria-hidden="true">N</i>Norbert A.</span></div></div>
  </div>
  <p class="wsknee__zak">Stabilność, wygoda i pewność siebie – na każdym treningu.</p>
</div></section>

<section class="wsknee__s"><div class="wsknee__v">
  <div class="wsknee__kicker wsknee__c">Nowa generacja</div>
  <h2 class="wsknee__h2 wsknee__c">Lżejsze. Bardziej przewiewne. <em>Mocniejsze.</em></h2>
  <div class="wsknee__dvastolpca">
    <p class="wsknee__p">Nowa generacja opasek kompresyjnych powstała, by dawać optymalne wsparcie i długofalowo towarzyszyć ci w treningach. Dzięki elastyczności i <em>ukierunkowanej kompresji</em> dopasowują się do twoich ruchów – dla płynnej mobilności i największej wygody.</p>
    <p class="wsknee__p">Ich <em>lekka i odporna</em> konstrukcja spełnia wymagania sportowców i sportsmenek, a przy tym zachowuje <em>swobodę ruchu</em> podczas ćwiczeń. W porównaniu ze starszym modelem dzianina jest cieńsza, gładsza i bez grubych szwów.</p>
  </div>
  <div class="wsknee__grid wsknee__g3 wsknee__galerija3">
    <div class="wsknee__gm"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-trcanje-park.webp' ); ?>" alt="Biegacz w opaskach kompresyjnych na moście" loading="eager" decoding="async"></div>
    <div class="wsknee__gm"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-v2-detalji-pl.webp' ); ?>" alt="Detale opasek: silikon antypoślizgowy, wsparcie stawu, kompresja łydki" loading="eager" decoding="async"></div>
    <div class="wsknee__gm"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-usporedba-pl.webp' ); ?>" alt="Porównanie nowej i starej wersji opasek" loading="eager" decoding="async"></div>
  </div>
  <p class="wsknee__zak">Cieńsza dzianina, to samo wsparcie – i pełna swoboda ruchu.</p>
</div></section>

<section class="wsknee__s wsknee__s--bg"><div class="wsknee__v wsknee__dva">
  <div class="wsknee__media wsknee__media--cela"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-tablica-velicina-pl.webp' ); ?>" alt="Tabela rozmiarów według obwodu uda" loading="eager" decoding="async"></div>
  <div>
    <div class="wsknee__kicker">Rozmiary</div>
    <h2 class="wsknee__h2">Nowe rozmiary dla <em>jeszcze lepszego dopasowania</em></h2>
    <p class="wsknee__p">Tabela rozmiarów obejmuje szerszy zakres sylwetek – aby opaski przylegały mocno, ale nie uciskały. Żeby dobrać właściwy rozmiar, zmierz obwód uda w najszerszym miejscu i sprawdź tabelę.</p>
    <div class="wsknee__tw"><table class="wsknee__tab"><thead><tr><th>Rozmiar</th><th>Obwód uda</th></tr></thead><tbody>
      <tr><td>S - 35 – 45 cm</td><td>35 – 45 cm</td></tr>
      <tr><td>M - 46 – 50 cm</td><td>46 – 50 cm</td></tr>
      <tr><td>L - 51 – 57 cm</td><td>51 – 57 cm</td></tr>
      <tr><td>XL - 58 – 63 cm</td><td>58 – 63 cm</td></tr>
      <tr><td>2XL - 64 – 69 cm</td><td>64 – 69 cm</td></tr>
      <tr><td>3XL - 70 – 75 cm</td><td>70 – 75 cm</td></tr>
    </tbody></table></div>
    <p class="wsknee__zak">Między dwoma rozmiarami? Weź mniejszy.</p>
  </div>
</div></section>

<section class="wsknee__s"><div class="wsknee__v">
  <div class="wsknee__kicker wsknee__c">Opinie klientów</div>
  <h2 class="wsknee__h2 wsknee__c">Zdjęcia klientów – <em>na prawdziwym treningu</em></h2>
  <p class="wsknee__p wsknee__c">Klienci noszą je na trawie, na macie do ćwiczeń i na szosie – zobacz, jak na nich wyglądają.</p>
  <div class="wsknee__grid wsknee__g3">
    <div class="wsknee__k"><div class="wsknee__km"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-kupac-1.webp' ); ?>" alt="Klient w czarnej opasce kompresyjnej na trawie" loading="eager" decoding="async"></div><div class="wsknee__kt"><span class="wsknee__zv">★★★★★</span><p>Na razie świetnie – są bardzo wygodne i mogę je nosić cały dzień.</p><span class="wsknee__ime"><i class="wsknee__av" aria-hidden="true">S</i>Sylwia D.</span></div></div>
    <div class="wsknee__k"><div class="wsknee__km"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-kupac-2.webp' ); ?>" alt="Klient w opaskach kompresyjnych na macie do ćwiczeń" loading="eager" decoding="async"></div><div class="wsknee__kt"><span class="wsknee__zv">★★★★★</span><p>Bardzo podoba mi się wsparcie, jakie dają – biegam z większą pewnością. Łatwiej je wciągnąć niż legginsy kompresyjne.</p><span class="wsknee__ime"><i class="wsknee__av" aria-hidden="true">S</i>Sabina D.</span></div></div>
    <div class="wsknee__k"><div class="wsknee__km"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-kupac-3.webp' ); ?>" alt="Klient w opaskach kompresyjnych i butach sportowych na szosie" loading="eager" decoding="async"></div><div class="wsknee__kt"><span class="wsknee__zv">★★★★★</span><p>Świetna jakość! Nosiłem je na długich biegach i na siłowni – znakomite wsparcie dla kolan. Gorąco polecam.</p><span class="wsknee__ime"><i class="wsknee__av" aria-hidden="true">M</i>Michał L.</span></div></div>
  </div>
  <p class="wsknee__zak">Pasują, trzymają się na miejscu i dobrze wyglądają.</p>
</div></section>

<section class="wsknee__s wsknee__s--bg"><div class="wsknee__v">
  <div class="wsknee__kicker wsknee__c">Prawdziwi ludzie, prawdziwe treningi</div>
  <h2 class="wsknee__h2 wsknee__c">Zobacz je <em>w ruchu</em></h2>
  <p class="wsknee__p wsknee__c">Bieganie, rozciąganie, skoki i długie spacery – opaski, które zmieniają sposób, w jaki się poruszasz, krok po kroku.</p>
  <div class="wsknee__kar">
    <div class="wsknee__km2"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-ugc-1.webp' ); ?>" alt="Biegacz w opaskach kompresyjnych na moście" loading="eager" decoding="async"></div>
    <div class="wsknee__km2"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-ugc-2.webp' ); ?>" alt="Sportowiec zakłada opaskę kompresyjną" loading="eager" decoding="async"></div>
    <div class="wsknee__km2"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-ugc-3.webp' ); ?>" alt="Bieganie w parku w opaskach kompresyjnych" loading="eager" decoding="async"></div>
    <div class="wsknee__km2"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-ugc-4.webp' ); ?>" alt="Skok na bieżni w opaskach kompresyjnych" loading="eager" decoding="async"></div>
    <div class="wsknee__km2"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-ugc-5.webp' ); ?>" alt="Sportowiec w opaskach kompresyjnych o zachodzie słońca" loading="eager" decoding="async"></div>
  </div>
  <p class="wsknee__zak">Wypróbuj i poczuj różnicę w ruchu.</p>
</div></section>

<section class="wsknee__s npg-s"><?php $npg = array( 'izdelek' => 'NORIKS KneeSleeve', 'barva' => '#d8dc1e' ); include __DIR__ . '/noriks-pogoji.php'; ?></section>
</div>
<style>
.wsknee{color:#1c1c1c;font-family:inherit}
.wsknee__s{padding:72px 0;background:#fff}.wsknee__s.wsknee__s--bg{background:#f6f7dc}
.wsknee__v{width:100%;max-width:1240px;margin:0 auto;padding:0 24px;box-sizing:border-box}
.wsknee__c{text-align:center}
.wsknee__kicker{font-size:12.5px;letter-spacing:1.8px;text-transform:uppercase;color:#5c5e0c;margin:0 0 8px;font-weight:700}
.wsknee__kicker::before{content:"";display:inline-block;width:22px;height:2px;background:#d8dc1e;vertical-align:middle;margin:-2px 10px 0 0;border-radius:2px;box-shadow:0 0 0 1px rgba(92,94,12,.25)}
.wsknee__h2{font-size:clamp(24px,3vw,34px);font-weight:800;line-height:1.2;margin:0 0 18px;color:#1c1c1c}.wsknee__h2 em{font-style:italic;color:#5c5e0c}
.wsknee__p{font-size:15.5px;line-height:1.65;color:#333;margin:0 0 14px}.wsknee__p em{font-style:normal;font-weight:700;color:#1c1c1c}
.wsknee__zak{font-size:16px;font-weight:800;line-height:1.5;margin:18px 0 0}
.wsknee__v>.wsknee__zak{text-align:center}
.wsknee__dva .wsknee__zak{border-left:3px solid #d8dc1e;padding-left:14px}
/* trak */
.wsknee__s.wsknee__traka{padding:40px 0}
.wsknee__tmreza{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}
.wsknee__tk{display:flex;align-items:center;gap:14px;background:#fff;border-radius:16px;padding:22px 18px;box-shadow:0 8px 24px rgba(92,94,12,.12)}
.wsknee__ti{flex:0 0 52px;width:52px;height:52px;border-radius:50%;background:linear-gradient(135deg,#1c1c1c,#3a3a3a);color:#d8dc1e;display:flex;align-items:center;justify-content:center;box-shadow:0 6px 14px rgba(0,0,0,.22)}
.wsknee__tt strong{display:block;font-size:16.5px;font-weight:800;line-height:1.25}.wsknee__tt span{display:block;font-size:13.5px;line-height:1.4;color:#5a5f6b;margin-top:3px}
/* slika + besedilo */
.wsknee__dva{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center}.wsknee__dva--rev>div:first-child{order:2}
.wsknee__media{position:relative;border-radius:16px;overflow:hidden;box-shadow:0 14px 34px rgba(0,0,0,.14);aspect-ratio:4/5;background:#e9e9e9}
.wsknee__media img,.wsknee__media video{width:100%;height:100%;object-fit:cover;display:block}
.wsknee__media--kv{aspect-ratio:1/1;background:#fff}.wsknee__media--kv img{object-fit:contain}
.wsknee__media--cela{aspect-ratio:auto;background:#fff}.wsknee__media--cela img{height:auto;object-fit:contain}
.wsknee__znacka{position:absolute;left:16px;top:16px;background:#d8dc1e;color:#1c1c1c;font-size:12px;font-weight:800;letter-spacing:1px;text-transform:uppercase;padding:7px 12px;border-radius:20px;box-shadow:0 4px 12px rgba(0,0,0,.15)}
.wsknee__kv{list-style:none;margin:4px 0 6px;padding:0}.wsknee__kv li{position:relative;padding-left:32px;margin:0 0 12px;font-size:15.5px;line-height:1.55;list-style:none}
.wsknee__kv li::before{content:"\2713";position:absolute;left:0;top:1px;width:21px;height:21px;border-radius:50%;background:#1c1c1c;color:#d8dc1e;font-size:12px;display:flex;align-items:center;justify-content:center}
.wsknee__kv em{font-style:normal;font-weight:800}
.wsknee__red3{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin:8px 0 6px}
.wsknee__red3>div{background:#fff;border-radius:14px;padding:16px 10px;text-align:center;box-shadow:0 6px 18px rgba(0,0,0,.06)}
.wsknee__red3 strong{display:block;font-size:15px}.wsknee__red3>div>span:not(.wsknee__pi){font-size:13px;color:#555}
.wsknee__pi{width:44px;height:44px;border-radius:50%;background:#eef0b4;color:#5c5e0c;display:flex;align-items:center;justify-content:center;margin:0 auto 8px}.wsknee__pi svg{width:22px;height:22px}
/* kartice */
.wsknee__grid{display:grid;gap:22px;margin-top:24px;align-items:stretch}.wsknee__g3{grid-template-columns:repeat(3,1fr)}
.wsknee__k{background:#fff;border-radius:16px;overflow:hidden;display:flex;flex-direction:column;box-shadow:0 8px 22px rgba(0,0,0,.08);transition:transform .2s,box-shadow .2s}
.wsknee__k:hover{transform:translateY(-3px);box-shadow:0 14px 30px rgba(92,94,12,.18)}
.wsknee__km img{width:100%;aspect-ratio:4/5;object-fit:cover;display:block}
.wsknee__kt{padding:20px 22px 22px;flex:1;display:flex;flex-direction:column}.wsknee__kt strong{display:block;font-size:17px;margin:0 0 6px}.wsknee__kt p{margin:0 0 12px;font-size:15.5px;line-height:1.55;color:#333;flex:1}
.wsknee__k--tekst .wsknee__kt{padding:28px 26px}
.wsknee__oz{display:inline-block;align-self:flex-start;background:#d8dc1e;color:#1c1c1c;font-size:13px;font-weight:800;letter-spacing:1px;text-transform:uppercase;padding:5px 10px;border-radius:20px;margin-bottom:10px}
.wsknee__zv{color:#e0a33c;letter-spacing:2px;display:block;margin-bottom:8px}
.wsknee__ime{display:flex;align-items:center;gap:10px;font-weight:700;font-size:14px}
.wsknee__av{flex:0 0 34px;width:34px;height:34px;border-radius:50%;background:#eef0b4;color:#5c5e0c;font-style:normal;font-weight:800;font-size:14px;display:inline-flex;align-items:center;justify-content:center}
/* nova generacija */
.wsknee__dvastolpca{display:grid;grid-template-columns:1fr 1fr;gap:32px;margin-top:6px}
.wsknee__gm{border-radius:16px;overflow:hidden;box-shadow:0 10px 28px rgba(0,0,0,.10)}.wsknee__gm img{width:100%;aspect-ratio:1/1;object-fit:cover;display:block}
/* tabela */
.wsknee__tw{overflow-x:auto;margin:6px 0 4px}.wsknee__tab{width:100%;border-collapse:collapse;background:#fff;border-radius:14px;overflow:hidden;font-size:15px}
.wsknee__tab th,.wsknee__tab td{padding:11px 14px;border-bottom:1px solid #eee;text-align:left}.wsknee__tab th{background:#111!important;color:#fff!important;font-weight:700}
.wsknee__tab tr:nth-child(even) td{background:#fafaf0}
/* karusel */
.wsknee__kar{display:grid;grid-auto-flow:column;grid-auto-columns:calc((100% - 66px)/4);gap:22px;margin-top:24px;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:thin;padding-bottom:8px}
.wsknee__kar>*{scroll-snap-align:start}
.wsknee__km2{border-radius:16px;overflow:hidden;box-shadow:0 10px 26px rgba(0,0,0,.12)}.wsknee__km2 img{width:100%;aspect-ratio:3/4;object-fit:cover;display:block}
@media (max-width:860px){.wsknee__s{padding:46px 0}.wsknee__s.wsknee__traka{padding:30px 0}
.wsknee__dva{grid-template-columns:1fr;gap:24px}.wsknee__dva--rev>div:first-child{order:0}
.wsknee__tmreza{grid-template-columns:1fr 1fr;gap:12px}.wsknee__tk{flex-direction:column;text-align:center;padding:18px 12px;gap:10px}.wsknee__tt strong{font-size:15px}
.wsknee__g3{grid-auto-flow:column;grid-auto-columns:82%;grid-template-columns:none;overflow-x:auto;scroll-snap-type:x mandatory;padding-bottom:6px}.wsknee__g3>*{scroll-snap-align:start}
.wsknee__dvastolpca{grid-template-columns:1fr;gap:0}.wsknee__kar{grid-auto-columns:72%}}
@media (max-width:767px){.wsknee__v{padding:0 16px}}
@media (max-width:420px){.wsknee__red3{grid-template-columns:1fr 1fr 1fr;gap:8px}.wsknee__red3>div{padding:12px 4px}.wsknee__red3 strong{font-size:13.5px}}
</style>
