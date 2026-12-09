
<?php
/* Bunion / ortopas / fisiorest: dedykowane sekcje why (bez return — potem działa
   wspólny system recenzji). Pozostałe produkty pozostają nietknięte. */
if ( function_exists( 'noriks_is_type' ) ) {
    if ( noriks_is_type( 'bunion' ) ) {
        get_template_part( 'template_parts/product-bottom/why-bunion' );
    } elseif ( noriks_is_type( 'ortopas' ) ) {
        get_template_part( 'template_parts/product-bottom/why-ortopas' );
    } elseif ( noriks_is_type( 'fisiorest' ) ) {
        get_template_part( 'template_parts/product-bottom/why-fisiorest' );
    } elseif ( noriks_is_type( 'norikshers' ) ) {
        get_template_part( 'template_parts/product-bottom/why-norikshers' );
    } elseif ( noriks_is_type( 'kompresijske-nogavice' ) ) {
        get_template_part( 'template_parts/product-bottom/why-kompresijske' );
    } elseif ( noriks_is_type( 'leakboxers' ) ) {
        get_template_part( 'template_parts/product-bottom/why-leakboxers' );
    } elseif ( noriks_is_type( 'kompresijske-majice' ) ) {
        get_template_part( 'template_parts/product-bottom/why-kompresijske-majice' );
    } elseif ( noriks_is_type( 'kneefix' ) ) {
        get_template_part( 'template_parts/product-bottom/why-kneefix' );
    } elseif ( noriks_is_type( 'controlpro' ) ) {
        get_template_part( 'template_parts/product-bottom/why-controlpro' );
    } elseif ( noriks_is_type( 'kidsnest' ) ) {
        get_template_part( 'template_parts/product-bottom/why-kidsnest' );
    } elseif ( noriks_is_type( 'ortopedski-jastuk' ) ) {
        get_template_part( 'template_parts/product-bottom/why-ortopedski-jastuk' );
    } elseif ( noriks_is_type( 'cloath' ) ) {
        get_template_part( 'template_parts/product-bottom/why-cloath' );
    } elseif ( noriks_is_type( 'cloud' ) ) {
        get_template_part( 'template_parts/product-bottom/why-cloud' );
    } elseif ( noriks_is_type( 'hyd' ) ) {
        get_template_part( 'template_parts/product-bottom/why-hyd' );
    } elseif ( noriks_is_type( 'snug' ) ) {
        get_template_part( 'template_parts/product-bottom/why-snug' );
    } elseif ( noriks_is_type( 'kompwom' ) ) {
        get_template_part( 'template_parts/product-bottom/why-kompwom' );
    } elseif ( noriks_is_type( 'bowl' ) ) {
        get_template_part( 'template_parts/product-bottom/why-bowl' );
    } elseif ( noriks_is_type( 'mamabelt' ) ) {
        get_template_part( 'template_parts/product-bottom/why-mamabelt' );
    } elseif ( noriks_is_type( 'winecooler' ) ) {
        get_template_part( 'template_parts/product-bottom/why-winecooler' );
    } elseif ( noriks_is_type( 'pal' ) ) {
        get_template_part( 'template_parts/product-bottom/why-pal' );
    } elseif ( noriks_is_type( 'red' ) ) {
        get_template_part( 'template_parts/product-bottom/why-red' );
    } elseif ( noriks_is_type( 'kneeheat' ) ) {
        get_template_part( 'template_parts/product-bottom/why-kneeheat' );
    } elseif ( noriks_is_type( 'slabproof' ) ) {
        get_template_part( 'template_parts/product-bottom/why-slabproof' );
    } elseif ( noriks_is_type( 'tradesman' ) ) {
        get_template_part( 'template_parts/product-bottom/why-tradesman' );
    } elseif ( noriks_is_type( 'shiftclog' ) ) {
        get_template_part( 'template_parts/product-bottom/why-shiftclog' );
    } elseif ( noriks_is_type( 'shapeshorts' ) ) {
        get_template_part( 'template_parts/product-bottom/why-shapeshorts' );
    } elseif ( noriks_is_type( 'tank' ) ) {
        get_template_part( 'template_parts/product-bottom/why-tank' );
    } elseif ( noriks_is_type( 'utilitypants' ) ) {
        get_template_part( 'template_parts/product-bottom/why-utilitypants' );
    } elseif ( noriks_is_type( 'puretitan' ) ) {
        get_template_part( 'template_parts/product-bottom/why-puretitan' );
    } elseif ( noriks_is_type( 'gordura' ) ) {
        get_template_part( 'template_parts/product-bottom/why-gordura' );
    } elseif ( noriks_is_type( 'leash' ) ) {
        get_template_part( 'template_parts/product-bottom/why-leash' );
    } elseif ( noriks_is_type( 'kneesleeve' ) ) {
        get_template_part( 'template_parts/product-bottom/why-kneesleeve' );
    } elseif ( noriks_is_type( 'grandpa' ) ) {
        get_template_part( 'template_parts/product-bottom/why-grandpa' );
    } elseif ( noriks_is_type( 'straw' ) ) {
        get_template_part( 'template_parts/product-bottom/why-straw' );
    } elseif ( noriks_is_type( 'slim' ) ) {
        get_template_part( 'template_parts/product-bottom/why-slim' );
    }
}
?>
<?php
if (  has_term( array( 'pakiety-startowe','orto-starter' ), 'product_cat', get_the_id() )  )   :
?>



<section  class="why-section">
  <div style="max-width: 1440px;" class="container why-container">

    <!-- Left Video -->
    <div class="why-col">
      <div class="video-wrapper">
          <img style="" src="https://noriks.com/pl/wp-content/uploads/2026/02/starter-1_Pl.png">
      </div>
    </div>

    <!-- Right Content -->
    <div class="why-col why-content">
      <h2 style="color: #222; text-align:left; margin-left: 20px; font-family: 'Barlow', sans-serif; color:#222223;">
DLACZEGO LUDZIE WYBIERAJĄ PAKIET STARTOWY?
      </h2>

      <div style="margin-left: 20px;" class="why-point">
        <p  style="    font-style: italic;
    line-height: 1.2;"  ><strong>„Wziąłem, bo nie byłem pewien, czy będzie mi pasować.”



</strong><span style="font-weight:normal;">Marko - Zagreb</span></p>
        <p class="description">Wielu klientów zaczyna od pakietu startowego, ponieważ chcą najpierw zobaczyć, jak NORIKS leży i jak się nosi. Jedna koszulka i jedna para bokserek wystarczą, aby bez dużej inwestycji podjąć decyzję.



</p>
      </div>

      <div style="margin-left: 20px;" class="why-point">
        <p  style="    font-style: italic;
    line-height: 1.2;" ><strong>“Po pierwszym założeniu od razu zamówiłem kolejne.” 



</strong><span style="font-weight:normal;">Pavle - Split</span></p>
        <p class="description">Ponad 95% klientów po pakiecie startowym składa kolejne zamówienie. Nie dlatego, że planowali — ale dlatego, że już pierwszego dnia czują różnicę w kroju, komforcie i jakości.


</p>
      </div>

      <div style="margin-left: 20px;" class="why-point">
        <p  style="    font-style: italic;
    line-height: 1.2;"  ><strong>“Materiał i dopasowanie mnie przekonały.” 



</strong><span style="font-weight:normal;">Ante - Pula</span></p>
        <p class="description">Koszulka i bokserki są miękkie, lekkie i przyjemne dla skóry. Pakiet startowy to najczęstszy powód, dla którego NORIKS szybko staje się częścią codziennej garderoby.



</p>
      </div>
    </div>

  </div>
</section>



<section style="background: white;" class="why-section">
   <div style="max-width: 1440px;" class="container why-container">

    <!-- Left Video -->
    <div class="why-col">
      <div class="video-wrapper">
           <img style="" src="https://noriks.com/pl/wp-content/uploads/2026/02/starter-2_Pl.png">
      </div>
    </div>

    <!-- Right Content -->
    <div class="why-col why-content">
      <h2 style="color: #222; text-align:left; margin-left: 20px; font-family: 'Barlow', sans-serif; color:#222223;">
ZESTAW NA KAŻDY DZIEŃ

      </h2>

      <div style="margin-left: 20px;" class="why-point">
        <p><strong>Zaprojektowane z myślą o całodziennej wygodzie


</strong></p>
        <p class="description">Koszulka i bokserki zostały stworzone do noszenia od rana do wieczora — bez potrzeby poprawiania i bez uczucia dyskomfortu. Wszystko pozostaje na swoim miejscu, nie uciska i zapewnia swobodę ruchów przez cały dzień.


</p>
      </div>

      <div style="margin-left: 20px;" class="why-point">
        <p><strong>Krój, który współpracuje z ciałem


</strong></p>
        <p class="description">Fason koszulki podkreśla górną część sylwetki, a bokserki zapewniają odpowiednią przestrzeń i stabilność bez podwijania się. Efektem jest pewne, swobodne uczucie i schludny wygląd w każdej sytuacji.


</p>
      </div>

      <div style="margin-left: 20px;" class="why-point">
        <p><strong>Jakość, którą czuć od razu


</strong></p>
        <p class="description">Materiały są miękkie, przewiewne i przyjemne dla skóry, bez utraty kształtu po praniu. Już przy pierwszym założeniu widać, dlaczego ten zestaw szybko staje się częścią codziennej garderoby.


</p>
      </div>
    </div>

  </div>
</section>






<section class="why-section">
   <div style="max-width: 1440px;" class="container why-container">

    <!-- Left Video -->
    <div class="why-col">
      <div class="video-wrapper">
          <img style="" src="https://noriks.com/pl/wp-content/uploads/2026/02/starter-3_Pl.png">
      </div>
    </div>

    <!-- Right Content -->
    <div class="why-col why-content">
      <h2 style="color: #222; text-align:left; margin-left: 20px; font-family: 'Barlow', sans-serif; color:#222223;">
NAJŁATWIEJSZY I NAJPEWNIEJSZY START
      </h2>

      <div style="margin-left: 20px;" class="why-point">
        <p><strong>Najniższe możliwe ryzyko

</strong></p>
        <p class="description">Ponieważ pozwala Ci poznać jakość bez dużej inwestycji. Zamiast kupować od razu kilka sztuk, wybierasz jedną koszulkę i jedną parę bokserek — dokładnie tyle, by sprawdzić, jak leżą, jak się noszą i jakie jest odczucie materiału.
</p>
      </div>

      <div style="margin-left: 20px;" class="why-point">
        <p><strong>Stworzone na pierwszy krok



</strong></p>
        <p class="description">Pakiet startowy został zaprojektowany jako pierwsze doświadczenie, a nie zapas. Jest dostępny tylko raz na klienta i w specjalnej cenie, aby decyzja była prosta i bez wahania.


</p>
      </div>

      <div style="margin-left: 20px;" class="why-point">
        <p><strong>Doświadczenie, które się powtarza


</strong></p>
        <p class="description">Większość mężczyzn później zostaje z NORIKS, ponieważ dostrzega różnicę w kroju, komforcie i jakości. Ale pierwszy krok jest właśnie tutaj — najmniejsze ryzyko, najczystsze wrażenie.

</p>
      </div>
    </div>

  </div>
</section>



<?php endif; ?>







<?php 
if (  has_term( array( 'koszulki' , 'orto-majica', 'orto-majica-darila'), 'product_cat', get_the_id() )  ||  has_term( 'komplety', 'product_cat', get_the_id() )) : 
?>
    <?php // Nove sekcije (2026-10-28). Prejsnje why bloke in primerjalno tabelo
    //     zamenja why-majice.php; pogoj ostaja nespremenjen.
    include get_template_directory() . '/template_parts/product-bottom/why-majice.php'; ?>
<?php endif; ?>







<!-- here we include new file BOXERIRICE-->

<?php if ( has_term( array( 'bokserki', 'orto-bokserice' ), 'product_cat', get_the_ID() )  && !has_term( 'black-friday', 'product_cat', get_the_ID() ) ): ?>
    <?php // Nove sekcije (2026-10-28). Prejsnje why bloke in primerjalno tabelo
    //     zamenja why-bokserice.php; pogoj ostaja nespremenjen.
    include get_template_directory() . '/template_parts/product-bottom/why-bokserice.php'; ?>
<?php endif; ?>

<!-- end BOXERICE -->






<style>
    .most-popular {
    
        padding-top: 20px;
    
    }
</style>









  
  <style>
      
      .comparison-section-gray  {
         border-radius: 5px;
        }
              
      .comparison-intro-gray  {
           margin-bottom: 0;
        }
      
  </style>
  <div  style="background: #f9f9f9; padding-top: 30px;" >
<section style="background: #f9f9f9; max-width: 1440px;" class="comparison-section comparison-section-gray">
    <div style="background: #f9f9f9;padding: 0;padding-left: 10px;
    padding-right: 10px;" class="comparison-intro comparison-intro-gray ">
      <!--<h4 style="" class="highlight"><?php echo get_field("singlepp_content_standard_reviews_t1","options"); ?></h4>-->
      <h1 style="color:black;     margin-bottom: 4px;">
          
          <?php if ( function_exists('noriks_is_type') && noriks_is_type('tank') ): ?>Nie tylko ty masz dość ramiączek, które wrzynają się w ramiona.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('utilitypants') ): ?>Nie tylko ty potrzebujesz spodni roboczych, które wytrzymają cały dzień.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('puretitan') ): ?>Nie tylko ty masz dość szorowania przypalonego jedzenia i kupowania nowej patelni co dwa lata.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('gordura') ): ?>Nie tylko ty szukasz body, którego nie widać pod ubraniem.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('grandpa') ): ?>Nie tylko Tobie jest zimno na stoku – i nie tylko Ty lubisz dobry żart.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('straw') ): ?>Nie tylko Ty nie wiesz, co pić, gdy z kranu przestaje płynąć czysta woda.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('leash') ): ?>Nie tylko tobie telefon spadł, został na stole albo zniknął w tłumie.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kneesleeve') ): ?>Nie tylko ty chcesz więcej stabilności w kolanach na treningu.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('shapeshorts') ): ?>Nie tylko Tobie koszula i koszulka źle leżą przez brzuch.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('shiftclog') ): ?>Nie tylko Tobie pieką stopy po długiej zmianie.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('slim') ): ?>Nie tylko Ty szukasz gładkiej linii pod ubraniem.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('tradesman') ): ?>Nie tylko ty po całej zmianie w butach roboczych marzysz, żeby wreszcie dać odpocząć stopom.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('slabproof') ): ?>Nie tylko ciebie palą stopy po całej zmianie na nogach.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('fisiorest') ): ?>

          Nie tylko Ty szukasz ulgi w napięciu karku.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('bunion') ): ?>

          Nie tylko Ty szukasz ulgi w bólu haluksów.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('ortopas') ): ?>

          Nie tylko Ty szukasz odciążenia dla pleców.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-nogavice') ): ?>

          Nie tylko Ty szukasz idealnych skarpet uciskowych.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('bokserice') ): ?>

          Nie tylko Ty szukasz idealnych bokserek.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('norikshers') ): ?>

          Nie jesteś sama w poszukiwaniu gładkiej skóry bez zmarszczek.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('leakboxers') ): ?>

          Nie jesteś sam w poszukiwaniu niezawodnej ochrony przed wyciekaniem moczu.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-majice') ): ?>

          Nie jesteś sam w poszukiwaniu ostrzejszej sylwetki i lepszej postawy.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('controlpro') ): ?>Nie jesteś jedyny, któremu ćwiczenia Kegla nie przyniosły efektu.
          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kneefix') ): ?>

           Nie tylko Ty szukasz stabilniejszego kolana.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('controlpro') ): ?>Tysiące mężczyzn już używa NORIKS ControlPro — prawdziwy opór zamiast ściskania w próżnię.
          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kneefix') ): ?>Tysiące klientów już nosi ortezę NORIKS KneeFix dla stabilniejszego kolana – na schodach, na spacerze i podczas długiego stania.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kidsnest') ): ?>

          Nie jesteście sami w poszukiwaniu spokojnego dziecięcego snu.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('ortopedski-jastuk') ): ?>

          Nie jesteś sam w poszukiwaniu siedzenia bez bólu.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('winecooler') ): ?>

          Nie tylko Tobie wino w kieliszku zbyt szybko się ogrzewa.

          <?php elseif ( !has_term( array( 'bokserice', 'bokserice-sastavi-paket' ), 'product_cat', get_the_ID() ) ): ?>

          <?php echo get_field("singlepp_content_standard_reviews_t2","options"); ?>

          <?php else: ?>

          Nisi sam u potrazi za savršenim boksericama.

          <?php endif; ?>
          
          
          </h1>
    <p class="note" style="color: black; margin-top: 0px; margin-bottom: 5px;"><?php if ( function_exists('noriks_is_type') && noriks_is_type('tank') ): ?>Tysiące kobiet już nosi koszulkę NORIKS Comfort – wbudowany biustonosz bez fiszbin, szerokie miękkie ramiączka i żadnych linii biustonosza.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('utilitypants') ): ?>Tysiące fachowców już nosi NORIKS UtilityPants – rozciągliwe w 4 kierunkach, wodoodporne i z 10 kieszeniami na cały dzień pracy.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('puretitan') ): ?>Tysiące klientów już gotuje na patelni NORIKS PureTitan – 100% czystego tytanu bez powłoki, kuta powierzchnia, do której jedzenie nie przywiera.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('gordura') ): ?>Tysiące klientek już nosi NORIKS ShapeBody pod codziennym ubraniem.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('grandpa') ): ?>Tysiące narciarzy nosi już kominiarkę NORIKS Grandpa – polar od środka, gogle bez parowania i twarz, za którą wszyscy oglądają się dwa razy.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('straw') ): ?>Tysiące rodzin ma już słomkę filtrującą NORIKS w szufladzie, aucie i plecaku – filtruje do 0,01 mikrona, bez prądu i bez terminu ważności.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('leash') ): ?>Tysiące klientów już nosi NORIKS Leash – telefon pozostaje połączony z tobą, w mieście, na koncercie i na wodzie.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kneesleeve') ): ?>Tysiące sportowców już trenuje w opaskach NORIKS KneeSleeve – ukierunkowana kompresja, silikon antypoślizgowy i przewiewna dzianina.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('shapeshorts') ): ?>Tysiące mężczyzn nosi już NORIKS ShapeShorts – spodenki kompresyjne z wysokim stanem dla gładszego brzucha pod ubraniem.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('shiftclog') ): ?>Tysiące klientów już nosi chodaki NORIKS ShiftClog – lekkie, z miękką podeszwą i szerokim przodem.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('slim') ): ?>Tysiące kobiet nosi już NORIKS Slim – bieliznę modelującą, która wygładza sylwetkę i zostaje na miejscu.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('tradesman') ): ?>Tysiące fachowców pracuje już w skarpetach NORIKS Tradesman – miękka amortyzacja, wzmocniona pięta i taśma pod łuk stopy.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('slabproof') ): ?>Tysiące fachowców już pracuje w skarpetach NORIKS SlabProof – strefowa amortyzacja tam, gdzie krok uderza najmocniej, wzmocniona pięta i palce oraz suche stopy przez całą zmianę.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('fisiorest') ): ?>Tysiące osób używa już NORIKS NeckRelax, aby zmniejszyć ból i napięcie karku – trakcja, wibracje i ciepło w jednym urządzeniu.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('bunion') ): ?>Tysiące osób nosi już korektor haluksów NORIKS dla mniejszego bólu i prostszego ustawienia palucha – w domu, przed telewizorem albo podczas snu.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('ortopas') ): ?>Tysiące osób nosi już pas ortopedyczny NORIKS dla mniejszego bólu i stabilniejszych pleców – w pracy, przy dźwiganiu i podczas długiego siedzenia.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-nogavice') ): ?>Tysiące mężczyzn nosi już skarpety uciskowe NORIKS dla lżejszych i mniej zmęczonych nóg – w pracy, w podróży i na treningu.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('norikshers') ): ?>Tysiące kobiet już używa silikonowych pasków kolagenowych HERS dla gładszej, jędrniejszej i młodziej wyglądającej skóry.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('leakboxers') ): ?>Tysiące mężczyzn nosi już bokserki chłonne NORIKS dla suchości i pewności siebie – bez wkładek i pieluch.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-majice') ): ?>Tysiące mężczyzn nosi już koszulkę kompresyjną NORIKS dla wygładzonego brzucha, lepszej postawy i większej pewności siebie.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kidsnest') ): ?>Tysiące rodziców zamieniło już zwykłą poduszkę na NORIKS KidsNest – cichsze noce, oddychanie przez nos i sen, który naprawdę regeneruje.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('ortopedski-jastuk') ): ?>Tysiące klientów korzysta już z poduszki ortopedycznej NORIKS ErgoSit, aby siedzieć bez bólu kości ogonowej, pleców i bioder – w aucie, biurze i w domu.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('winecooler') ): ?>Tysiące osób już chłodzi wino z NORIKS WineCooler – prętem ze stali nierdzewnej z nalewakiem, bez wiaderka z lodem i bez rozwodnionego wina.<?php else: ?><?php echo get_field("singlepp_content_standard_reviews_t3","options"); ?><?php endif; ?></p>
    </div>
  </section>
  </div>
  
  
  <style>
      @media (max-width: 768px) {
          
          .basic-reviews-section  {
               padding-left: 0px;
               padding-right: 0px;
            }
            .review .content {
                font-size: 13px;
            }
            .review .info {
                font-size: 13px;
                line-height: 1.3;
            }
            .review {
  
                padding-bottom: 15px;
                margin-bottom: 16px;

            }
      }
  </style>
  
  
  <style>
.loader {
  border: 4px solid #f3f3f3;
  border-top: 4px solid #f5a623;
  border-radius: 50%;
  width: 30px;
  height: 30px;
  animation: spin 0.8s linear infinite;
  margin: 0 auto;
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

.extra-review-group {
  opacity: 0;
  transition: opacity 0.5s ease;
}

.extra-review-group.show {
  opacity: 1;
}
</style>







<?php 
  // ===== CONFIG: LANGUAGE & DATA =====
  $reviews_language = "HR";
  if (!$reviews_language) { $reviews_language = "EN"; }

  // Detect if current product belongs to bokserice group
  $current_product_id = (function_exists('is_product') && is_product()) ? get_queried_object_id() : get_the_id();
  $is_bokserice_page = ( function_exists('noriks_is_type') && noriks_is_type('bokserice') );

  // Orto products: dedicated (text-only) review pools.
  $is_ortopas_page    = ( function_exists('noriks_is_type') && noriks_is_type('ortopas', $current_product_id) );
  $is_bunion_page     = ( function_exists('noriks_is_type') && noriks_is_type('bunion', $current_product_id) );
  $is_fisiorest_page  = ( function_exists('noriks_is_type') && noriks_is_type('fisiorest', $current_product_id) );
  $is_norikshers_review_page = ( function_exists('noriks_is_type') && noriks_is_type('norikshers', $current_product_id) );
  $is_leakboxers_page = ( function_exists('noriks_is_type') && noriks_is_type('leakboxers', $current_product_id) );
  $is_kompmajice_page = ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-majice', $current_product_id) );
  $is_kidsnest_page   = ( function_exists('noriks_is_type') && noriks_is_type('kidsnest', $current_product_id) );
  $is_kneefix_page    = ( function_exists('noriks_is_type') && noriks_is_type('kneefix', $current_product_id) );
  $is_jastuk_page     = ( function_exists('noriks_is_type') && noriks_is_type('ortopedski-jastuk', $current_product_id) );

  // Fallback product name shown in review cards.
  $rv_fallback_title = ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-nogavice') ) ? 'Skarpety uciskowe NORIKS'
                     : ( $is_ortopas_page ? 'Pas ortopedyczny NORIKS'
                     : ( $is_bunion_page ? 'Korektor haluksów NORIKS'
                     : ( $is_fisiorest_page ? 'NORIKS NeckRelax'
                     : ( $is_kneefix_page ? 'Orteza kolana NORIKS KneeFix'
                     : ( $is_kidsnest_page ? 'Poduszka NORIKS KidsNest'
                     : ( $is_jastuk_page ? 'Poduszka ortopedyczna NORIKS ErgoSit'
                     : ( $is_leakboxers_page ? 'Bokserki chłonne NORIKS'
                     : ( $is_kompmajice_page ? 'Koszulka kompresyjna NORIKS FIT'
                     : ( $is_norikshers_review_page ? 'NORIKS HERS' : 'Jedna szara koszulka' ) ) ) ) ) ) ) ) );
  if ( function_exists('noriks_is_type') && noriks_is_type('controlpro') ) { $rv_fallback_title = 'NORIKS ControlPro trenażer dna miednicy'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('hyd') ) { $rv_fallback_title = 'NORIKS HYD'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('cloud') ) { $rv_fallback_title = 'NORIKS Cloud'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('cloath') ) { $rv_fallback_title = 'NORIKS DuoDry'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('snug') ) { $rv_fallback_title = 'NORIKS Snug poduszka na całe ciało'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('kompwom') ) { $rv_fallback_title = 'NORIKS FIT Woman koszulka modelująca'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('pal') ) { $rv_fallback_title = 'NORIKS Pal laska do chodzenia'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('bowl') ) { $rv_fallback_title = 'NORIKS Bowl ortopedyczna miska dla psa'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('mamabelt') ) { $rv_fallback_title = 'NORIKS MamaBelt | Pas bezpieczeństwa dla kobiet w ciąży'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('winecooler') ) { $rv_fallback_title = 'NORIKS WineCooler schładzacz do wina'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('red') ) { $rv_fallback_title = 'NORIKS RedRelief terapia czerwonym światłem'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('kneeheat') ) { $rv_fallback_title = 'NORIKS KneeHeat ogrzewacz i masażer kolana'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('slabproof') ) { $rv_fallback_title = 'NORIKS SlabProof™ Skarpety Robocze'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('tradesman') ) { $rv_fallback_title = 'Skarpety robocze NORIKS Tradesman'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('shiftclog') ) { $rv_fallback_title = 'NORIKS ShiftClog | Chodaki robocze z miękką podeszwą'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('shapeshorts') ) { $rv_fallback_title = 'NORIKS ShapeShorts | Męskie spodenki kompresyjne z wysokim stanem'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('tank') ) { $rv_fallback_title = 'NORIKS Comfort | Koszulka z wbudowanym biustonoszem'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('utilitypants') ) { $rv_fallback_title = 'NORIKS UtilityPants | Elastyczne wodoodporne spodnie robocze z 10 kieszeniami'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('puretitan') ) { $rv_fallback_title = 'NORIKS PureTitan | Patelnia w 100% z czystego tytanu'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('gordura') ) { $rv_fallback_title = 'NORIKS ShapeBody | Modelujące body'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('leash') ) { $rv_fallback_title = 'NORIKS Leash | Zwijana smycz zabezpieczająca do telefonu ze stalową linką'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('kneesleeve') ) { $rv_fallback_title = 'NORIKS KneeSleeve | Opaski kompresyjne na kolana i nogi (para)'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('grandpa') ) { $rv_fallback_title = 'NORIKS Grandpa | kominiarka narciarska z realistyczną twarzą'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('straw') ) { $rv_fallback_title = 'NORIKS AquaStraw | Słomka filtrująca do wody na sytuacje awaryjne z zestawem do filtracji'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('slim') ) { $rv_fallback_title = 'NORIKS Slim majtki modelujące'; }

  // Include review pools
  if ( function_exists('noriks_is_type') && noriks_is_type('snug') ) {
    include get_stylesheet_directory() . '/auto_reviews/PL_snug.php';
  } elseif ( function_exists('noriks_is_type') && noriks_is_type('kompwom') ) {
    include get_stylesheet_directory() . '/auto_reviews/PL_kompwom.php';
  } elseif ( function_exists('noriks_is_type') && noriks_is_type('bowl') ) {
    include get_stylesheet_directory() . '/auto_reviews/PL_bowl.php';
  } elseif ( function_exists('noriks_is_type') && noriks_is_type('mamabelt') ) {
    include get_stylesheet_directory() . '/auto_reviews/PL_mamabelt.php';
  } elseif ( function_exists('noriks_is_type') && noriks_is_type('winecooler') ) {
    include get_stylesheet_directory() . '/auto_reviews/PL_winecooler.php';
  } elseif ( function_exists('noriks_is_type') && noriks_is_type('pal') ) {
    include get_stylesheet_directory() . '/auto_reviews/PL_pal.php';
  } elseif ( function_exists('noriks_is_type') && noriks_is_type('red') ) {
    include get_stylesheet_directory() . '/auto_reviews/PL_red.php';
  } elseif ( function_exists('noriks_is_type') && noriks_is_type('kneeheat') ) {
    include get_stylesheet_directory() . '/auto_reviews/PL_kneeheat.php';
  } elseif ( function_exists('noriks_is_type') && noriks_is_type('slabproof') ) {
    include get_stylesheet_directory() . '/auto_reviews/PL_slabproof.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('tradesman') ) {
    include get_stylesheet_directory() . '/auto_reviews/PL_tradesman.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('shiftclog') ) {
    include get_stylesheet_directory() . '/auto_reviews/PL_shiftclog.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('shapeshorts') ) {
    include get_stylesheet_directory() . '/auto_reviews/PL_shapeshorts.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('tank') ) {
    include get_stylesheet_directory() . '/auto_reviews/PL_tank.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('utilitypants') ) {
    include get_stylesheet_directory() . '/auto_reviews/PL_utilitypants.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('puretitan') ) {
    include get_stylesheet_directory() . '/auto_reviews/PL_puretitan.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('gordura') ) {
    include get_stylesheet_directory() . '/auto_reviews/PL_gordura.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('leash') ) {
    include get_stylesheet_directory() . '/auto_reviews/PL_leash.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('kneesleeve') ) {
    include get_stylesheet_directory() . '/auto_reviews/PL_kneesleeve.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('grandpa') ) {
    include get_stylesheet_directory() . '/auto_reviews/PL_grandpa.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('straw') ) {
    include get_stylesheet_directory() . '/auto_reviews/PL_straw.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('slim') ) {
  include get_stylesheet_directory() . '/auto_reviews/PL_slim.php';
  } else
  if ( function_exists('noriks_is_type') && noriks_is_type('cloath') ) {
    include get_stylesheet_directory() . '/auto_reviews/PL_cloath.php';
  } else  if ( function_exists('noriks_is_type') && noriks_is_type('cloud') ) {
    include get_stylesheet_directory() . '/auto_reviews/PL_cloud.php';
  } else  if ( function_exists('noriks_is_type') && noriks_is_type('hyd') ) {
    include get_stylesheet_directory() . '/auto_reviews/PL_hyd.php';
  } elseif ( function_exists('noriks_is_type') && noriks_is_type('controlpro') ) {
    include get_stylesheet_directory() . '/auto_reviews/PL_controlpro.php';
  } elseif ( $is_kneefix_page ) {
    include get_stylesheet_directory() . '/auto_reviews/PL_kneefix.php';
  } elseif ( $is_kidsnest_page ) {
    include get_stylesheet_directory() . '/auto_reviews/PL_kidsnest.php';
  } elseif ( $is_jastuk_page ) {
    include get_stylesheet_directory() . '/auto_reviews/PL_ortopedski_jastuk.php';
  } elseif ( $is_leakboxers_page ) {
    include get_stylesheet_directory() . '/auto_reviews/PL_leakboxers.php';
  } elseif ( $is_kompmajice_page ) {
    include get_stylesheet_directory() . '/auto_reviews/PL_kompresijske-majice.php';
  } elseif ( $is_norikshers_review_page ) {
    include get_stylesheet_directory() . '/auto_reviews/PL_norikshers.php';
  } elseif ( $is_fisiorest_page ) {
    include get_stylesheet_directory() . '/auto_reviews/PL_fisiorest.php';
  } elseif ( $is_bunion_page ) {
    include get_stylesheet_directory() . '/auto_reviews/PL_bunion.php';
  } elseif ( $is_ortopas_page ) {
    include get_stylesheet_directory() . '/auto_reviews/PL_ortopas.php';
  } elseif ( ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-nogavice') ) ) {
      include get_stylesheet_directory() . '/auto_reviews/PL_nogavice.php';
  } elseif ( ! $is_bokserice_page )  {
    include get_stylesheet_directory() . '/auto_reviews/'.$reviews_language.'.php';
  } else {
    include get_stylesheet_directory() . '/auto_reviews/HR_bokserice.php';
  }

  include get_stylesheet_directory() . '/auto_reviews/'.$reviews_language.'-2.php';

  // Ensure arrays exist
  $auto_reviews_en   = is_array($auto_reviews_en)   ? $auto_reviews_en   : [];
  $auto_reviews_ship = isset($auto_reviews_ship) && is_array($auto_reviews_ship) ? $auto_reviews_ship : [];

  // ===== HELPERS: STABLE DAILY RANDOMIZATION =====

  /**
   * Get WP/Woo timezone (fallback Europe/Ljubljana).
   */
  function reviews_wp_tz(): DateTimeZone {
    $tz_string = function_exists('wp_timezone_string') ? wp_timezone_string() : (get_option('timezone_string') ?: 'Europe/Ljubljana');
    return new DateTimeZone($tz_string ?: 'Europe/Ljubljana');
  }

  /**
   * Deterministic "random" integer in [0, $mod-1] from a seed string.
   */
  function stable_mod_index(string $seed, int $mod): int {
    if ($mod <= 0) return 0;
    $h = substr(sha1($seed), 0, 8); // 32-bit slice
    $n = hexdec($h);
    return (int) ($n % $mod);
  }

  /**
   * Deterministic shuffle based on a seed string. (Stable for a given seed.)
   */
  function shuffle_with_seed(array $arr, string $seed): array {
    if (empty($arr)) return $arr;
    $keys = array_keys($arr);
    usort($keys, function($a, $b) use ($seed) {
      $ha = sha1($seed . ':' . $a);
      $hb = sha1($seed . ':' . $b);
      return strcmp($ha, $hb);
    });
    $out = [];
    foreach ($keys as $k) { $out[] = $arr[$k]; }
    return $out;
  }

  /**
   * Build/caches a pool of products: [['title'=>..., 'url'=>...], ...]
   */
  function get_wc_product_pool(
      $transient_key = 'reviews_product_pool_cache_v4',
      $ttl = 12 * HOUR_IN_SECONDS
  ) {
      if ( ! function_exists( 'wc_get_products' ) ) {
          return [];
      }

      $product_id = 0;
      if ( function_exists( 'is_product' ) && is_product() ) {
          $product_id = get_queried_object_id();
      }

      $is_bokserice = false;
      $is_ortopas   = false;
      $is_bunion    = false;
      $is_fisiorest = false;
      $is_norikshers = false;
      $is_kidsnest  = false;
      $is_jastuk    = false;
      $is_nogavice    = false;
      if ( $product_id ) {
          $is_bokserice = ( function_exists('noriks_is_type') && noriks_is_type('bokserice', $product_id) );
          $is_ortopas   = ( function_exists('noriks_is_type') && noriks_is_type('ortopas', $product_id) );
          $is_bunion    = ( function_exists('noriks_is_type') && noriks_is_type('bunion', $product_id) );
          $is_fisiorest = ( function_exists('noriks_is_type') && noriks_is_type('fisiorest', $product_id) );
          $is_norikshers = ( function_exists('noriks_is_type') && noriks_is_type('norikshers', $product_id) );
          $is_kidsnest  = ( function_exists('noriks_is_type') && noriks_is_type('kidsnest', $product_id) );
          $is_jastuk    = ( function_exists('noriks_is_type') && noriks_is_type('ortopedski-jastuk', $product_id) );
          $is_nogavice    = ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-nogavice', $product_id) );
      }

      /* Kljuc se izpelje iz tipa izdelka — rocni seznam zastavic je zaostajal
         za vejami in je npr. KneeFixu stregel predpomnjeni bazen majic. */
      $noriks_key_type = 'all';
      if ( function_exists( 'noriks_is_type' ) ) {
          foreach ( array( 'kneefix', 'kidsnest', 'ortopedski-jastuk', 'leakboxers', 'kompresijske-majice', 'norikshers', 'fisiorest', 'bunion', 'ortopas', 'kompresijske-nogavice', 'nosilka', 'controlpro', 'dental', 'hairmagic', 'norikshersbrush', 'noriks-cards', 'cloath', 'bra', 'hyd', 'snore', 'cloud', 'bokserice' ) as $t ) {
              if ( noriks_is_type( $t, $product_id ) ) { $noriks_key_type = $t; break; }
          }
      }
      $cache_key = $transient_key . '_' . $noriks_key_type;

      if ( function_exists( 'get_transient' ) ) {
          $cached = get_transient( $cache_key );
          if ( ! empty( $cached ) && is_array( $cached ) ) {
              return $cached;
          }
      }

      $args = [
          'status'  => 'publish',
          'limit'   => -1,
          'return'  => 'ids',
          'orderby' => 'date',
          'order'   => 'DESC',
      ];

      if ( $is_jastuk ) {
          $args['category'] = [ 'orto-ortopedski-jastuk' ];
      } elseif ( $is_kidsnest ) {
          $args['category'] = [ 'orto-kidsnest' ];
      } elseif ( $is_norikshers ) {
          $args['category'] = [ 'orto-norikshers', 'orto-noriks-hers' ];
      } elseif ( $is_fisiorest ) {
          $args['category'] = [ 'orto-fisiorest' ];
      } elseif ( $is_bunion ) {
          $args['category'] = [ 'orto-bunion' ];
      } elseif ( $is_ortopas ) {
          $args['category'] = [ 'orto-ortopas' ];
      } elseif ( $is_bokserice ) {
          $args['category'] = [ 'bokserice' ];
      } elseif ( $is_nogavice ) {
          $args['category'] = [ 'skarpety', 'orto-kompresijske-carape' ];
      } elseif ( function_exists('noriks_is_type') && noriks_is_type('kneefix', $product_id) ) {
          $args['category'] = [ 'orto-kneefix' ];
        } elseif ( function_exists('noriks_is_type') && noriks_is_type('controlpro', $product_id) ) {
          $args['category'] = [ 'orto-controlpro' ];
      } elseif ( function_exists('noriks_is_type') && noriks_is_type('leakboxers', $product_id) ) {
          $args['category'] = [ 'orto-leak-boxers', 'leak-boxers' ];
      } elseif ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-majice', $product_id) ) {
          $args['category'] = [ 'orto-kompresijske-majice', 'kompresijske-majice' ];
      } else {
          // Stranice majica: bazen SAMO iz kategorije majica (s podkategorijama).
          // Prije je uzimao sve osim bokserica, pa su recenzije o majicama
          // zavrsavale pod orto proizvodima (Cloth XXL, Cool Curl…).
          $args['category'] = [ 'koszulki' ];
      }

      $ids = wc_get_products( $args );

      $pool = [];
      if ( ! empty( $ids ) ) {
          foreach ( $ids as $pid ) {
              $title = get_the_title( $pid );
              $url   = get_permalink( $pid );
              if ( $title && $url ) {
                  $pool[] = [
                      'title' => $title,
                      'url'   => $url,
                  ];
              }
          }
      }

      if ( function_exists( 'set_transient' ) ) {
          set_transient( $cache_key, $pool, $ttl );
      }

      return $pool;
  }

  /**
   * Load avatar images from theme folder and return URLs.
   * Expected folders:
   *  - /auto_reviews/bokserice-slike/
   *  - /auto_reviews/majice-slike/
   */
  function get_review_avatar_pool(string $type = 'majice'): array {
    $type = ($type === 'bokserice') ? 'bokserice' : 'majice';

    $dir_path = trailingslashit(get_stylesheet_directory()) . 'auto_reviews/' . $type . '-slike/';
    $dir_url  = trailingslashit(get_stylesheet_directory_uri()) . 'auto_reviews/' . $type . '-slike/';

    if ( ! is_dir($dir_path) ) return [];

    $files = glob($dir_path . '*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}', GLOB_BRACE);
    if (empty($files)) return [];

    $urls = [];
    foreach ($files as $f) {
      $base = basename($f);
      if ($base && $base[0] !== '.') {
        $urls[] = $dir_url . rawurlencode($base);
      }
    }
    return $urls;
  }

  /**
   * Assign avatars (some real, some placeholder) deterministically per day + review index.
   * If real image is chosen, sets $r['avatar_url'].
   */
  function assign_avatars_stable(array $reviews, array $avatar_pool, string $daily_seed, string $context_seed = 'product', int $real_probability_percent = 60): array {
    $count = count($avatar_pool);
    foreach ($reviews as $i => &$r) {
      $r['avatar_url'] = '';

      if ($count <= 0) continue;

      $roll = stable_mod_index($daily_seed . ':avatar-roll:' . $context_seed . ':' . $i, 100);
      if ($roll < max(0, min(100, $real_probability_percent))) {
        $pick_i = stable_mod_index($daily_seed . ':avatar-pick:' . $context_seed . ':' . $i, $count);
        $r['avatar_url'] = $avatar_pool[$pick_i] ?? '';
      }
    }
    return $reviews;
  }
  
  
  
  /**
 * Avatar images rules:
 * - First $first_n reviews ALWAYS get an image (if available)
 * - Remaining images (unique) are placed randomly within reviews [$range_start .. $range_end]
 * - Each image can appear ONLY once
 * - Deterministic per day (stable daily seed)
 */
function assign_unique_avatars_first3_then_random_until30(
  array $reviews,
  array $avatar_pool,
  string $daily_seed,
  string $context_seed = 'product',
  int $first_n = 3,
  int $range_start = 3,   // 0-based index: review #4
  int $range_end = 30     // 1-based count: up to review #30 -> last index 29
): array {
  $total = count($reviews);
  if ($total <= 0) return $reviews;

  // Ensure key exists and default is placeholder
  foreach ($reviews as &$r) { $r['avatar_url'] = ''; }
  unset($r);

  if (empty($avatar_pool)) return $reviews;

  // Deterministic shuffle of images (stable per day)
  $pool = shuffle_with_seed($avatar_pool, 'avatar-pool:' . $daily_seed . ':' . $context_seed);
  $pool_count = count($pool);

  // 1) First N reviews always get images (as many as available)
  $first_n = max(0, min($first_n, $total, $pool_count));
  for ($i = 0; $i < $first_n; $i++) {
    $reviews[$i]['avatar_url'] = $pool[$i] ?? '';
  }

  // If no more images left, finish
  if ($pool_count <= $first_n) return $reviews;

  // 2) Randomly place remaining images from review #4 to #30 (indexes 3..29)
  $last_index = min($total - 1, $range_end - 1);
  if ($last_index < $range_start) return $reviews;

  $eligible = range($range_start, $last_index);

  // Deterministic shuffle of eligible positions (stable per day)
  $eligible = shuffle_with_seed($eligible, 'avatar-positions:' . $daily_seed . ':' . $context_seed);

  $remaining_images = array_slice($pool, $first_n);
  $take = min(count($remaining_images), count($eligible));

  for ($j = 0; $j < $take; $j++) {
    $pos = $eligible[$j];
    $reviews[$pos]['avatar_url'] = $remaining_images[$j] ?? '';
  }

  return $reviews;
}
  
  
  
  /**
 * Assign avatars for first N reviews:
 * - Use each real image at most once (no repeats).
 * - Only apply to first $use_first_n reviews.
 * - After that (or if pool runs out), use placeholder (avatar_url = '').
 * Deterministic per day.
 */
function assign_unique_avatars_first_n(array $reviews, array $avatar_pool, string $daily_seed, string $context_seed = 'product', int $use_first_n = 10): array {
  $total = count($reviews);
  if ($total <= 0) return $reviews;

  // Ensure every review has the key
  foreach ($reviews as &$r) { $r['avatar_url'] = ''; }
  unset($r);

  if (empty($avatar_pool)) return $reviews;

  // Deterministic shuffled image order for the day + context
  $shuffled_pool = shuffle_with_seed($avatar_pool, 'avatar-pool:' . $daily_seed . ':' . $context_seed);

  // We can only place as many images as we have, and only in first N reviews
  $limit = min($use_first_n, $total, count($shuffled_pool));

  for ($i = 0; $i < $limit; $i++) {
    $reviews[$i]['avatar_url'] = $shuffled_pool[$i] ?? '';
  }

  return $reviews;
}

  /**
   * Assign a deterministic product (title+url) to each review for the day.
   * Stable per day AND per review index.
   */
  function assign_products_stable(array $reviews, array $product_pool, string $daily_seed): array {
    $count = count($product_pool);
    foreach ($reviews as $i => &$r) {
      if ($count > 0) {
        $pick = $product_pool[ stable_mod_index($daily_seed . ':prod:' . $i, $count) ];
        $r['product_title'] = $pick['title'];
        $r['product_url']   = $pick['url'];
      } else {
        $r['product_title'] = $r['product_title'] ?? '';
        $r['product_url']   = $r['product_url']   ?? '';
      }
    }
    return $reviews;
  }

  /**
   * Distribute review dates backward from today to a cutoff date (inclusive),
   * with a deterministic per-day count using the daily seed.
   */
  function assign_dates_stable(array $reviews, string $cutoff_date_string = '20.6.2025', int $min_per_day = 2, int $max_per_day = 9, string $display_format = 'j.n.Y'): array {
    if (empty($reviews)) return $reviews;

    $tz      = reviews_wp_tz();
    $today   = new DateTime('today', $tz);
    $today->modify('-7 days'); // newest review date = today - 7 days
    $cutoff  = DateTime::createFromFormat('j.n.Y', $cutoff_date_string, $tz) ?: new DateTime('20.6.2025', $tz);
    if ($cutoff > $today) $cutoff = clone $today;

    $daily_seed = $today->format('Y-m-d');
    $reviews    = shuffle_with_seed($reviews, 'reviews-order:' . $daily_seed);

    $total    = count($reviews);
    $assigned = 0;
    $day_off  = 0;

    while ($assigned < $total) {
      $date = (clone $today)->modify("-{$day_off} days");
      if ($date < $cutoff) $date = clone $cutoff;

      $span   = max(0, $max_per_day - $min_per_day);
      $add    = ($span > 0) ? (stable_mod_index('perday:'.$daily_seed.':'.$day_off, $span + 1)) : 0;
      $perday = $min_per_day + $add;

      $take = min($perday, $total - $assigned);
      for ($i = 0; $i < $take; $i++) {
        $reviews[$assigned]['assigned_date'] = $date->format($display_format);
        $assigned++;
      }

      $day_off++;
      if ($date == $cutoff && $assigned >= $total) break;
    }

    foreach ($reviews as &$r) {
      if (empty($r['assigned_date'])) $r['assigned_date'] = $cutoff->format($display_format);
    }
    return $reviews;
  }

  // ===== BUILD FOR TODAY =====
  $tz         = reviews_wp_tz();
  $today_obj  = new DateTime('today', $tz);
  $daily_seed = $today_obj->format('Y-m-d');

  // Avatar pools based on page category
  $avatar_type = $is_bokserice_page ? 'bokserice' : 'majice';
  // Belt + bunion + fisiorest + norikshers + leak boxers + kompresijske majice + kidsnest + ortopedski jastuk: text-only reviews (no avatar images).
  $noriks_no_photos = function_exists('noriks_is_type') && (
        noriks_is_type('kompresijske-nogavice') ||
        noriks_is_type('ortopas') ||
        noriks_is_type('bunion') ||
        noriks_is_type('fisiorest') ||
        noriks_is_type('kneefix') ||
        noriks_is_type('kidsnest') ||
        noriks_is_type('ortopedski-jastuk') ||
        noriks_is_type('leakboxers') ||
        noriks_is_type('kompresijske-majice') ||
        noriks_is_type('norikshers') ||
        noriks_is_type('nosilka') ||
        noriks_is_type('controlpro') ||
        noriks_is_type('dental') ||
        noriks_is_type('hairmagic') ||
        noriks_is_type('norikshersbrush') ||
        noriks_is_type('noriks-cards') ||
        noriks_is_type('cloath') ||
        noriks_is_type('bra') ||
        noriks_is_type('hyd') ||
        noriks_is_type('snore') ||
        noriks_is_type('cloud') ||
        noriks_is_type('snug') ||
        noriks_is_type('kompwom') ||
        ( noriks_is_type('bowl') || noriks_is_type('winecooler') || noriks_is_type('mamabelt') ) ||
        noriks_is_type('pal') ||
        noriks_is_type('red') ||
        noriks_is_type('kneeheat') ||
        noriks_is_type('slabproof') ||
        noriks_is_type('tradesman') ||
        noriks_is_type('shiftclog') ||
        noriks_is_type('shapeshorts') ||
        noriks_is_type('tank') ||
        noriks_is_type('utilitypants') ||
        noriks_is_type('puretitan') ||
        noriks_is_type('gordura') ||
        noriks_is_type('leash') ||
        noriks_is_type('grandpa') ||
        noriks_is_type('straw') ||
        noriks_is_type('kneesleeve') ||
        noriks_is_type('slim')
  );
  // fotografije osoba: samo na odjeci (majice, bokserice, kompleti), ne na ortopedskim pomagalima
  // MAJICE i BOKSERICE: recenzije BEZ fotografija - isti uvjet kao nove why sekcije.
  $noriks_no_photos = $noriks_no_photos
    || has_term( array( 'koszulki', 'orto-majica', 'orto-majica-darila' ), 'product_cat', get_the_ID() )
    || has_term( 'komplety', 'product_cat', get_the_ID() )
    || has_term( array( 'bokserki', 'orto-bokserice' ), 'product_cat', get_the_ID() );
  $avatar_pool = $noriks_no_photos ? array() : get_review_avatar_pool($avatar_type);

  // On single-product landing pages (leak boxers / kompresijske majice) the cards should
  // reference THIS product (via $rv_fallback_title), not random pool products.
    // Izdelki z lastnim imenom v karticah mnenj ne smejo dobiti nakljucnega izdelka iz kataloga.
  $rv_own_name = ( function_exists('noriks_is_type') && (
      noriks_is_type('cloud') || noriks_is_type('cloath') || noriks_is_type('hyd') || noriks_is_type('snug')
   || noriks_is_type('kompwom') || ( noriks_is_type('bowl') || noriks_is_type('winecooler') || noriks_is_type('mamabelt') ) || noriks_is_type('pal') || noriks_is_type('red') || noriks_is_type('kneeheat') || noriks_is_type('slabproof') || noriks_is_type('tradesman') || noriks_is_type('shiftclog') || noriks_is_type('shapeshorts') || noriks_is_type('tank') || noriks_is_type('utilitypants') || noriks_is_type('puretitan') || noriks_is_type('gordura') || noriks_is_type('leash') || noriks_is_type('kneesleeve') || noriks_is_type('grandpa') || noriks_is_type('straw') || noriks_is_type('slim')
   || noriks_is_type('controlpro') || noriks_is_type('kidsnest') || noriks_is_type('ortopedski-jastuk')
   || noriks_is_type('bunion') || noriks_is_type('fisiorest') || noriks_is_type('ortopas')
   || noriks_is_type('norikshers') || noriks_is_type('kompresijske-nogavice') ) );
  $product_pool = ( $is_leakboxers_page || $is_kompmajice_page || $is_kneefix_page || $rv_own_name ) ? array() : get_wc_product_pool();

  // 1) Stable daily shuffle of review pools
  $auto_reviews_en   = shuffle_with_seed($auto_reviews_en,   'pool-en:'   . $daily_seed);
  $auto_reviews_ship = shuffle_with_seed($auto_reviews_ship, 'pool-ship:' . $daily_seed);

  // 2) Stable product assignment for the day
  $auto_reviews_en   = assign_products_stable($auto_reviews_en,   $product_pool, $daily_seed);
  $auto_reviews_ship = assign_products_stable($auto_reviews_ship, $product_pool, $daily_seed);

  // 3) Deterministic date distribution back to cutoff 20.06.2025
  $auto_reviews_en   = assign_dates_stable($auto_reviews_en,   '20.6.2025', 2, 9, 'j.n.Y');
  $auto_reviews_ship = assign_dates_stable($auto_reviews_ship, '20.6.2025', 2, 9, 'j.n.Y');


  // 4) Deterministic avatars (some real, some placeholder)
$auto_reviews_en   = assign_unique_avatars_first3_then_random_until30($auto_reviews_en,   $avatar_pool, $daily_seed, 'product', 3, 3, 30);

$auto_reviews_ship = assign_unique_avatars_first_n($auto_reviews_ship, $avatar_pool, $daily_seed, 'shipping', 0);

  
  

  // ===== PAGINATION CHUNKS =====
  $initial_count = 18;   // show on load
  $load_count    = 9;    // per "load more"

  $initial_product   = array_slice($auto_reviews_en, 0, $initial_count);
  $remaining_product = array_slice($auto_reviews_en, $initial_count);
  $chunks_product    = array_chunk($remaining_product, $load_count);

  $initial_ship   = array_slice($auto_reviews_ship, 0, $initial_count);
  $remaining_ship = array_slice($auto_reviews_ship, $initial_count);
  $chunks_ship    = array_chunk($remaining_ship, $load_count);

  // Dynamic counts
  $prod_count = count($auto_reviews_en);
  $ship_count = count($auto_reviews_ship);
?>



<?php if ( $is_ortopas_page || $is_bunion_page || $is_fisiorest_page || $is_norikshers_review_page || $is_leakboxers_page || $is_kompmajice_page || $is_kidsnest_page || $is_jastuk_page || $is_kneefix_page ) : ?>
<style>/* belt + bunion + fisiorest + norikshers + leakboxers + kompresijske majice + kidsnest + ortopedski jastuk: text-only reviews, no avatar */ #reviews-section .avatar { display: none !important; }</style>
<?php endif; ?>
<section id="reviews-section" class="basic-reviews-section" style="margin-bottom:40px!important;padding-bottom:40px!important;">
  <div class="container basic-reviews-section-container" style="width:100%;max-width:1440px;padding-top:20px!important;margin:0 auto;padding-left: 10px; padding-right: 10px;">

    <!-- Tabs -->
    <div class="reviews-tabs" style="display:flex;gap:18px;border-bottom:1px solid #cbc8c8;margin-bottom:18px;">
      <button type="button" class="reviews-tab is-active" data-tab="product"
        style="appearance:none;background:#00000008;border:1px solid #cbc8c8;border-bottom:0;padding:8px 14px;border-radius:0;font-weight:700;">
        <?php echo esc_html__('Opinie o produkcie', 'your-textdomain'); ?> (692)
      </button>
      <button type="button" class="reviews-tab" data-tab="shipping"
        style="appearance:none;background:transparent;border:1px solid transparent;border-bottom:0;padding:8px 14px;border-radius:0;font-weight:700;">
        <?php echo esc_html__('Opinie o dostawie', 'your-textdomain'); ?> (389)
      </button>
    </div>

    <!-- PRODUCT GRID (default visible) -->
    <div class="reviews-grid" id="reviews-grid-product">
      <?php if (!empty($initial_product)) : foreach ($initial_product as $review) :
        $name  = $review['name'] ?? 'Anonymní';
        $text  = $review['text'] ?? '';
        $title = !empty($review['product_title']) ? $review['product_title'] : $rv_fallback_title;
        $url   = !empty($review['product_url'])   ? $review['product_url']   : '#';
        $stars = '★★★★★';
        $date_display = $review['assigned_date'] ?? '';
        $avatar_url   = !empty($review['avatar_url']) ? $review['avatar_url'] : '';
      ?>
        <article class="review-card">
          <div class="card-top">
            <h3 class="product-title"><a href="<?php echo esc_url($url); ?>">
              <?php echo esc_html($title); ?>
            </a></h3>
            <div class="date">
              <?php echo esc_html($date_display); ?>
            </div>
          </div>
          <div class="stars"><?php echo $stars; ?></div>
          <div class="identity">
            <?php if ($avatar_url) : ?>
              <div class="avatar"><img src="<?php echo esc_url($avatar_url); ?>" alt="" loading="lazy" /></div>
            <?php else : ?>
              <div class="avatar">👤</div>
            <?php endif; ?>
            <div class="name"><?php echo esc_html($name); ?></div>
            <span class="verified"><?php _e('Potwierdzony','your-textdomain'); ?></span>
          </div>
          <div class="content"><?php echo esc_html($text); ?></div>
        </article>
      <?php endforeach; endif; ?>
    </div>

    <!-- SHIPPING GRID (hidden initially) -->
    <div class="reviews-grid" id="reviews-grid-shipping" style="display:none;">
      <?php if (!empty($initial_ship)) : foreach ($initial_ship as $review) :
        $name  = $review['name'] ?? 'Anonymní';
        $text  = $review['text'] ?? '';
        $title = !empty($review['product_title']) ? $review['product_title'] : $rv_fallback_title;
        $url   = !empty($review['product_url'])   ? $review['product_url']   : '#';
        $stars = '★★★★★';
        $date_display = $review['assigned_date'] ?? '';
        $avatar_url   = !empty($review['avatar_url']) ? $review['avatar_url'] : '';
      ?>
        <article class="review-card">
          <div class="card-top">
            <h3 class="product-title">
              <a href="<?php echo esc_url($url); ?>">
                <?php echo esc_html($title); ?>
              </a>
            </h3>
            <div class="date">
              <?php echo esc_html($date_display); ?>
            </div>
          </div>
          <div class="stars"><?php echo $stars; ?></div>
          <div class="identity">
            <?php if ($avatar_url) : ?>
              <div class="avatar"><img src="<?php echo esc_url($avatar_url); ?>" alt="" loading="lazy" /></div>
            <?php else : ?>
              <div class="avatar">👤</div>
            <?php endif; ?>
            <div class="name"><?php echo esc_html($name); ?></div>
            <span class="verified"><?php _e('Potwierdzony','your-textdomain'); ?></span>
          </div>
          <?php if (!empty($review['headline'])) : ?>
            <div class="headline"><?php echo esc_html($review['headline']); ?></div>
          <?php endif; ?>
          <div class="content"><?php echo esc_html($text); ?></div>
        </article>
      <?php endforeach; endif; ?>
    </div>

  </div>

  <!-- Controls: one CTA row, reused per tab -->
  <div class="container basic-reviews-section-container" style="width:100%;max-width:1100px;margin-top:30px!important;margin:0 auto;">
    <div class="cta-button" style="background:transparent;padding:0;justify-content:left;">
      <a class="cta-button2 button button--xl"
         style="margin:0 auto;text-align:left;background:black;font-family:'Roboto',sans-serif;color:#fff;text-transform:none;font-size:15px;padding:10px 25px;"
         href="#"><?php echo get_field("singlepp_content_standard_reviews_seemore_button","options"); ?></a>
    </div>
    <div id="reviews-loading" style="display:none;text-align:center;padding:15px;">
      <div class="loader"></div>
    </div>
  </div>
</section>

<script>
  document.addEventListener('DOMContentLoaded', function(){
    // Data from PHP (already include product_title/product_url/assigned_date/avatar_url)
    const chunksProduct = <?php echo json_encode($chunks_product); ?>;
    const chunksShip    = <?php echo json_encode($chunks_ship); ?>;

    let nextProduct = 0;
    let nextShip    = 0;

    const tabs    = document.querySelectorAll('.reviews-tab');
    const gridP   = document.getElementById('reviews-grid-product');
    const gridS   = document.getElementById('reviews-grid-shipping');
    const seeMore = document.querySelector('.cta-button2');
    const loader  = document.getElementById('reviews-loading');

    let activeTab = 'product';

    function setTab(tab){
      activeTab = tab;
      tabs.forEach(t=>{
        if(t.dataset.tab === tab){ t.classList.add('is-active'); t.style.background='#00000008'; t.style.borderColor='#e6e6e6'; }
        else{ t.classList.remove('is-active'); t.style.background='transparent'; t.style.borderColor='transparent'; }
      });
      if(tab === 'product'){ gridP.style.display='grid'; gridS.style.display='none'; }
      else{ gridP.style.display='none'; gridS.style.display='grid'; }

      const moreAvail = tab === 'product'
        ? (nextProduct < (chunksProduct?.length || 0))
        : (nextShip < (chunksShip?.length || 0));
      if (seeMore) seeMore.style.display = moreAvail ? 'inline-block' : 'none';
    }

    setTab('product');
    tabs.forEach(btn => btn.addEventListener('click', ()=> setTab(btn.dataset.tab)));

    // Escape helper
    const esc = (str) => String(str ?? '').replace(/[&<>"']/g, s => ({
      '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'
    }[s]));

    function avatarHtml(avatarUrl){
      if(avatarUrl){
        return `<div class="avatar"><img src="${esc(avatarUrl)}" alt="" loading="lazy" /></div>`;
      }
      return `<div class="avatar">👤</div>`;
    }

    // Append a chunk of cards into a grid
    function appendChunk(grid, chunk){
      chunk.forEach(function(review){
        const article = document.createElement('article');
        article.className = 'review-card is-new';

        const url       = review.product_url   || '#';
        const title     = review.product_title || <?php echo json_encode( $rv_fallback_title ); ?>;
        const name      = review.name          || 'Anonymní';
        const text      = review.text          || '';
        const headline  = review.headline      || '';
        const date      = review.assigned_date || '';
        const avatarUrl = review.avatar_url    || '';

        article.innerHTML = `
          <div class="card-top">
            <h3 class="product-title"><a href="${esc(url)}">${esc(title)}</a></h3>
            <div class="date">${esc(date)}</div>
          </div>
          <div class="stars">★★★★★</div>
          <div class="identity">
            ${avatarHtml(avatarUrl)}
            <div class="name">${esc(name)}</div>
            <span class="verified"><?php _e('Potwierdzony','your-textdomain'); ?></span>
          </div>
          ${headline ? `<div class="headline">${esc(headline)}</div>` : ''}
          <div class="content">${esc(text)}</div>
        `;
        grid.appendChild(article);
      });
    }

    seeMore && seeMore.addEventListener('click', function(e){
      e.preventDefault();
      seeMore.style.display='none';
      loader.style.display='block';

      setTimeout(function(){
        if(activeTab === 'product' && nextProduct < (chunksProduct?.length || 0)){
          appendChunk(gridP, chunksProduct[nextProduct]);
          nextProduct++;
        }else if(activeTab === 'shipping' && nextShip < (chunksShip?.length || 0)){
          appendChunk(gridS, chunksShip[nextShip]);
          nextShip++;
        }
        loader.style.display='none';
        const moreAvail = activeTab === 'product'
          ? (nextProduct < (chunksProduct?.length || 0))
          : (nextShip < (chunksShip?.length || 0));
        if(moreAvail) seeMore.style.display='inline-block';
      }, 400);
    });
  });
</script>

<!-- new review styling -->
<style>
/* ===== Reviews: Full corrected CSS ===== */

/* Section + container */
#reviews-section{
  font-family: "Roboto", system-ui, -apple-system, Segoe UI, Arial, sans-serif;
  background:#f9f9f9;
}
.basic-reviews-section-container{
  max-width:1440px;
  margin:0 auto;
  padding:0 0px;
}

/* Tabs */
.reviews-tabs{ display:flex; gap:18px; border-bottom:1px solid #eee; margin-bottom:18px; }
.reviews-tab{
  appearance:none; background:transparent; border:1px solid transparent; border-bottom:0;
  padding:8px 14px; font-weight:700; cursor:pointer;
}
.reviews-tab.is-active{ background:#00000008; border-color:#e6e6e6; }

/* Grid */
.reviews-grid{
  display:grid;
  grid-template-columns:repeat(3, 1fr);
  gap:10px;
  width:100%;
}
@media (max-width:1100px){
  .reviews-grid{ grid-template-columns:repeat(2, 1fr); }
}
@media (max-width:640px){
  .reviews-grid{ grid-template-columns:1fr; }
}

/* Card */
.review-card{
  width:100%;
  height:100%;
  background:#fff;
  border:1px solid #efefef;
  border-radius:4px;
  box-shadow: 0px 4px 16px rgba(0, 0, 0, 0.1);
  padding:18px 20px;
  display:flex;
  flex-direction:column;
}

/* Card top */
.review-card .card-top{
  display:flex; align-items:flex-start; justify-content:space-between; gap:12px;
  margin:-2px 0 6px;
}
.review-card .product-title{
  margin:0; font-weight:800; font-size:16px; line-height:1.25;
}
.review-card .product-title a{
  color:#0e0e0e; text-decoration:underline; text-underline-offset:2px;
}
.review-card .date{
  color:#8c8c8c; font-size:13px; white-space:nowrap; margin-top:2px;
}

/* Stars */
.review-card .stars{
  letter-spacing:3px; font-size:18px; color:#0f0f0f; margin:2px 0 10px;
}

/* Identity */
.review-card .identity{
    
  display:flex;
  align-items:flex-start;   /* ⬅️ top-align items */
  gap:12px;
  margin:2px 0 12px;
  
  
}
.review-card .avatar{
  width:32px; height:32px;
  border:1px solid #dfdfdf;
  border-radius:0px;
  display:flex; align-items:center; justify-content:center;
  font-size:18px; color:#000; background:#fff;
  overflow:hidden;
}
.review-card .avatar img{
  width:100%;
  height:100%;
  object-fit:cover;
  display:block;
}
.review-card .name{ font-weight:700; color:#111; font-size:15px; }
.review-card .verified{
  display:inline-block; background:#0f0f0f; color:#fff;
  font-size:12px; font-weight:700; line-height:1;
  padding:5px 8px 4px; border-radius:3px; margin-left:6px;
}

/* Headline + body */
.review-card .headline{ font-weight:800; font-size:16px; color:#111; margin:6px 0 6px; }
.review-card .content{ color:#2b2b2b; font-size:15px; line-height:1.7; }

/* Reveal for appended cards */
.review-card.is-new{ animation:rv-fade .28s ease-out both; }
@keyframes rv-fade{ from{opacity:0; transform:translateY(6px);} to{opacity:1; transform:none;} }

/* Loader */
#reviews-loading .loader{
  width:28px; height:28px; border:3px solid #e6e6e6; border-top-color:#111; border-radius:50%;
  margin:0 auto; animation:rv-spin .75s linear infinite;
}
@keyframes rv-spin{ to{ transform:rotate(360deg);} }



/* Default avatar (placeholder) stays 32x32 */
.review-card .avatar{
  width:32px;
  height:32px;
  border:1px solid #dfdfdf;
  border-radius:0px;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:18px;
  color:#000;
  background:#fff;
  overflow:hidden;
}

/* If avatar contains a real image -> make it 80x80 */
.review-card .avatar:has(img){
  width:250px;
  height:250px;
  font-size:0; /* hide any accidental text spacing */
  align-items:stretch;
  justify-content:stretch;
}

.review-card .avatar img{
  width:100%;
  height:100%;
  object-fit:cover;
  display:block;
}

/* ONLY reviews with real image */
.review-card .identity:has(.avatar img){
  display:block;              /* ⬅️ image gets own row */
}

/* Real image wrapper */
.review-card .avatar:has(img){
  width:100%;
  height:auto;
  border:none;
  margin-bottom:10px;
}

/* Real image itself */
.review-card .avatar img{
  width:100%;
  max-width:320px;
  height:auto;
  display:block;
  object-fit:cover;
  border:1px solid #dfdfdf;
  border-radius:4px;
}

/* Name + verified BELOW image */
.review-card .identity:has(.avatar img) .name,
.review-card .identity:has(.avatar img) .verified{
  display:inline-block;
  vertical-align:middle;
}


@media (max-width: 991px){

  /* ONLY reviews with real image */
  .review-card .avatar:has(img){
    max-width:100%;
  }

  .review-card .avatar img{
    width:100%;        /* ✅ full width on mobile */
    max-width:100%;
    height:auto;
  }

}


</style>






<?php
$faq_list = get_field('faq_list', 'option');
$faq_list2 = get_field('faq_list_2', 'option');
$faq_list3 = get_field('faq_list_3', 'option');

$is_ortopas_faq   = ( function_exists('noriks_is_type') && noriks_is_type('ortopas') );
$is_controlpro_faq = ( function_exists('noriks_is_type') && noriks_is_type('controlpro') );
$is_bunion_faq    = ( function_exists('noriks_is_type') && noriks_is_type('bunion') );
$is_fisiorest_faq = ( function_exists('noriks_is_type') && noriks_is_type('fisiorest') );
$is_norikshers_faq = ( function_exists('noriks_is_type') && noriks_is_type('norikshers') );
$is_leakboxers_faq = ( function_exists('noriks_is_type') && noriks_is_type('leakboxers') );
$is_kompmajice_faq = ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-majice') );
$is_kidsnest_faq   = ( function_exists('noriks_is_type') && noriks_is_type('kidsnest') );
$is_kneefix_faq   = ( function_exists('noriks_is_type') && noriks_is_type('kneefix') );
$is_jastuk_faq     = ( function_exists('noriks_is_type') && noriks_is_type('ortopedski-jastuk') );

// NORIKS FIT (koszulka kompresyjna/modelująca) — FAQ o produkcie (NORIKS FIT, polski).
$kompmajice_faq = array(
  array( 'questioon' => 'Dla kogo jest NORIKS FIT?', 'answer' => 'NORIKS FIT powstał dla mężczyzn, którzy chcą wyglądać szczuplej, odzyskać pewność siebie we własnym ciele, poprawić postawę, czuć się bardziej energicznie w ciągu dnia i wyglądać smuklej pod każdym ubraniem.' ),
  array( 'questioon' => 'Jak właściwie działa koszulka NORIKS FIT?', 'answer' => 'NORIKS FIT wykorzystuje zaawansowaną jonową tkaninę kompresyjną, która aktywuje naturalną reakcję organizmu. Mikrotkane włókna wspierają zdrowe krążenie i pomagają utrzymać wyprostowaną postawę od rana do wieczora. Przy regularnym noszeniu daje widocznie wymodelowany tors, lepsze ustawienie kręgosłupa i więcej pewności siebie.' ),
  array( 'questioon' => 'Jak szybko zauważę efekty?', 'answer' => 'Każde ciało jest inne, ale większość klientów zgłasza widoczną zmianę w ciągu pierwszych 30 dni. Dla najlepszego efektu noś NORIKS FIT codziennie i łącz go ze zbilansowaną dietą oraz regularnym ruchem.' ),
  array( 'questioon' => 'Czy widać ją pod koszulą?', 'answer' => 'Nie. NORIKS FIT jest cienka, dyskretna i niewidoczna pod każdą koszulą, a jednocześnie modeluje brzuch i klatkę piersiową oraz wspiera postawę.' ),
  array( 'questioon' => 'Jak ją prać i z czego jest wykonana?', 'answer' => 'Wykonana jest w 80 % z nylonu i 20 % z elastanu. Pierz ją w zimnej wodzie, w delikatnym programie, aby zachować kompresję i przedłużyć żywotność tkaniny.' ),
);

// NORIKS LEAK BOXERS (bokserki na nietrzymanie moczu) — FAQ o produkcie (NORIKS, polski).
$leakboxers_faq = array(
  array( 'questioon' => 'Dlaczego ponad 123 000 mężczyzn wybrało NORIKS?', 'answer' => 'NORIKS to najbardziej chłonne bokserki wielorazowe na męskie wyciekanie moczu: mieszczą do 300 ml, są wolne od szkodliwych substancji, nadają się do prania i wielokrotnego użytku (ekologiczna alternatywa dla jednorazowych wkładek), zaprojektowane z myślą o całodziennym komforcie i pewności siebie. Aż 87 % klientów zamawia ponownie po pierwszym zakupie.' ),
  array( 'questioon' => 'Ile chłoną?', 'answer' => 'Do 300 ml — niemal 3 razy więcej niż większość produktów na rynku. Dzięki 7-warstwowemu rdzeniowi PureDry™ płyn jest natychmiast wchłaniany i zamykany głęboko w środku, więc skóra pozostaje sucha, a warstwa zewnętrzna jest wodoodporna.' ),
  array( 'questioon' => 'Czy widać je pod ubraniem?', 'answer' => 'Nie. Bokserki NORIKS są cienkie, dyskretne i elastyczne — wyglądają i czują się jak zwykła bielizna, bez pogrubienia i bez uczucia „pieluchy”.' ),
  array( 'questioon' => 'Jak je prać?', 'answer' => 'Pierz w 30–40 °C, bez płynu zmiękczającego i wybielacza, susz na powietrzu. Zachowują chłonność przez setki prań.' ),
  array( 'questioon' => 'Czy dostawa jest dyskretna?', 'answer' => 'Tak. Wszystkie zamówienia wysyłamy w neutralnym, dyskretnym opakowaniu bez widocznych oznaczeń zawartości, aby chronić Twoją prywatność.' ),
  array( 'questioon' => 'Z czego są wykonane?', 'answer' => 'Warstwa zewnętrzna z włókna bambusowego z elastanem, 7-warstwowy chłonny rdzeń z technicznych mikrowłókien oraz wodoodporna, oddychająca membrana.' ),
);

// Poduszka dziecięca KidsNest — FAQ o produkcie (NORIKS, złagodzone twierdzenia).
$kneefix_faq = array(
  array(
    'questioon' => 'Czy KneeFix nadaje się do codziennego noszenia?',
    'answer'    => 'Tak. NORIKS KneeFix powstał właśnie z myślą o codziennych ruchach — chodzeniu, pracy, wchodzeniu po schodach czy dłuższym staniu.',
  ),
  array(
    'questioon' => 'Czy mogę sam wyregulować ucisk?',
    'answer'    => 'Tak. Wbudowanym precyzyjnym pokrętłem ustawiasz ucisk samodzielnie — tyle wsparcia, ile jest dla Ciebie wygodne.',
  ),
  array(
    'questioon' => 'Czy orteza zsuwa się podczas chodzenia?',
    'answer'    => 'KneeFix ma antypoślizgowy silikonowy brzeg, który pomaga ograniczyć zsuwanie i zwijanie ortezy podczas noszenia.',
  ),
  array(
    'questioon' => 'Czy mogę nosić ortezę pod ubraniem?',
    'answer'    => 'Tak. Elastyczny i cienki krój pozwala wygodnie nosić ją pod większością codziennych ubrań.',
  ),
  array(
    'questioon' => 'Czy orteza pasuje na oba kolana?',
    'answer'    => 'Przy zamówieniu wybierasz stronę (lewa lub prawa), więc orteza pasuje dokładnie do kolana, które chcesz wesprzeć.',
  ),
  array(
    'questioon' => 'Czy mogę nosić ortezę przez dłuższy czas?',
    'answer'    => 'Orteza powstała do codziennego noszenia. Wielu klientów nosi ją w pracy, na spacerze i przy codziennych czynnościach.',
  ),
  array(
    'questioon' => 'Jak dobrać rozmiar?',
    'answer'    => 'Rozmiary są dobierane według masy ciała: M (50–75 kg), L (76–90 kg), XL (91–110 kg) i 2XL (110 kg+).',
  ),
);

$kidsnest_faq = array(
  array( 'questioon' => 'Jak szybko zobaczę, że oddychanie przez usta ustaje?', 'answer' => 'Większość rodziców zauważa cichsze oddychanie i mniej przebudzeń z otwartymi ustami w ciągu pierwszych 5–7 nocy. Do 14. nocy u większości dzieci chrapanie się uspokaja, a usta pozostają zamknięte. Pełną różnicę — widocznie lepszą pozycję i spokojniejszy sen — rodzice najczęściej opisują około 21.–30. dnia. Używaj jej każdej nocy.' ),
  array( 'questioon' => 'Dla jakiego wieku jest KidsNest?', 'answer' => 'KidsNest występuje w trzech rozmiarach: 1–3, 3–9 i 9–14 lat. Najważniejsze okno to wiek między 3. a 9. rokiem życia, kiedy podniebienie i żuchwa rozwijają się najintensywniej — ale każdy wiek ma swój rozmiar i swoją korzyść.' ),
  array( 'questioon' => 'Czy jest bezpieczna? Co jest w środku?', 'answer' => 'KidsNest wykonana jest z hipoalergicznej pianki memory — bez formaldehydu, metali ciężkich i BPA. Jest odporna na roztocza i przewiewna, a poszewkę można zdjąć i wyprać w pralce.' ),
  array( 'questioon' => 'Czy moje dziecko naprawdę będzie z niej korzystać?', 'answer' => 'Tak. Ergonomiczny kształt odbiera się jako wsparcie, a nie coś dziwnego — większość dzieci przyzwyczaja się w 1–2 noce. Rodzice często piszą, że po pierwszym tygodniu dzieci nie chcą spać bez niej. Struktura 3-strefowa naturalnie przyjmuje głowę — nie ma „prawidłowego sposobu”, nie ma walki przed snem.' ),
  array( 'questioon' => 'Czy działa, jeśli moje dziecko już oddycha przez usta?', 'answer' => 'Tak — właśnie dla takich dzieci została zaprojektowana. Struktura 3-strefowa pomaga zapobiegać odchylaniu głowy do tyłu, przez które usta otwierają się we śnie. U większości dzieci w ciągu 7–14 nocy usta naturalnie się zamykają i wraca oddychanie przez nos.' ),
  array( 'questioon' => 'Co jeśli mojemu dziecku nie pomoże?', 'answer' => 'Pozwól dziecku spać na KidsNest przez 30 nocy. Jeśli nie zobaczysz różnicy — mniej oddychania przez usta, cichsze noce, spokojniejszy sen — napisz do nas, a zwrócimy pieniądze. Bez pytań i bez drobnego druku.' ),
);

// ErgoSit poduszka ortopedyczna — FAQ o produkcie (NORIKS, polski).
$jastuk_faq = array(
  array( 'questioon' => 'Jak NORIKS ErgoSit łagodzi ból przy siedzeniu?', 'answer' => 'ErgoSit ma wycięcie na kość ogonową, które eliminuje bezpośredni nacisk na kość ogonową i nerw kulszowy, a anatomiczny kształt z pianki memory o wysokiej gęstości równomiernie rozkłada ciężar na biodra i uda. W ten sposób odciąża wrażliwe punkty i wspiera zdrową, wyprostowaną postawę.' ),
  array( 'questioon' => 'Gdzie mogę używać poduszki?', 'answer' => 'Wszędzie tam, gdzie siedzisz — w samochodzie, na krześle biurowym, krześle do jadalni, wózku inwalidzkim czy w domu. Stabilna antypoślizgowa podstawa utrzymuje ją na miejscu, więc komfort towarzyszy Ci przez cały dzień.' ),
  array( 'questioon' => 'Czy pianka odkształca się z czasem?', 'answer' => 'Nie. ErgoSit wykorzystuje piankę memory o wysokiej gęstości, która zachowuje kształt i jędrność nawet po długim, codziennym użytkowaniu — w przeciwieństwie do tanich poduszek, które szybko się zapadają.' ),
  array( 'questioon' => 'Czy poszewkę można prać?', 'answer' => 'Tak. Poszewkę można zdjąć i wyprać w pralce, dzięki czemu poduszka pozostaje świeża i czysta. Tkanina jest przewiewna i hipoalergiczna.' ),
  array( 'questioon' => 'Czy będzie pasować do mojego krzesła lub fotela?', 'answer' => 'ErgoSit ma uniwersalny kształt i pasuje do większości foteli samochodowych, krzeseł biurowych i kuchennych oraz wózków inwalidzkich. Nie ma rozmiarów — jeden model pasuje wszystkim.' ),
  array( 'questioon' => 'Po jakim czasie poczuję różnicę?', 'answer' => 'Większość użytkowników czuje mniejszy nacisk na kość ogonową i wygodniejsze siedzenie już od pierwszego dnia. Lepsza postawa i mniejszy ból pleców budują się dodatkowo wraz z regularnym użytkowaniem.' ),
  array( 'questioon' => 'Czy istnieje gwarancja zwrotu pieniędzy?', 'answer' => 'Tak, każda NORIKS ErgoSit objęta jest 30-dniową gwarancją komfortu. Jeśli nie poczujesz mniej bólu i więcej komfortu, skontaktuj się z nami, a wszystko załatwimy.' ),
);

// Korektor haluksa — FAQ o produkcie (NORIKS, polski).
$bunion_faq = array(
  array( 'questioon' => 'Jak szybko poczuję się lepiej?', 'answer' => 'Około 30 minut — tyle czasu potrzeba, aby złagodzić dyskomfort. Przy regularnym stosowaniu przez dwa tygodnie odczujesz znaczną ulgę podczas codziennych czynności, takich jak chodzenie, stanie czy sen.' ),
  array( 'questioon' => 'Jak szybko zauważę różnicę w haluksie?', 'answer' => 'W zależności od nasilenia haluksa większość klientów zauważa widoczną poprawę po 4–8 tygodniach. Lekki haluks: 4 tygodnie. Umiarkowany haluks: 4 tygodnie. Silniejszy haluks: 8 tygodni.' ),
  array( 'questioon' => 'Czy można go nosić w butach? Czy mogę w nim chodzić?', 'answer' => 'Nie, do buta się nie zmieści. Tak, możesz w nim chodzić. Jest jednak przeznaczony do odpoczynku — gdy leżysz na kanapie, oglądasz TV, czytasz lub śpisz.' ),
  array( 'questioon' => 'Co jeśli będzie mi niewygodnie?', 'answer' => 'To zupełnie normalne! Korektor NORIKS jest zaprojektowany wystarczająco mocno, aby ustawić staw palucha, zatrzymać stan zapalny i zmniejszyć dyskomfort. Możesz potrzebować 1–2 sesji, aby się przyzwyczaić, a potem poczujesz się znacznie lepiej!' ),
  array( 'questioon' => 'Jak długo powinienem go stosować?', 'answer' => 'Zalecamy rozpoczęcie od 30 minut dziennie i stopniowe wydłużanie sesji do 1–3 godzin. Gdy poczujesz się komfortowo, możesz nosić go także podczas snu. Noś go podczas odpoczynku — na kanapie, przy TV, czytaniu lub śnie.' ),
  array( 'questioon' => 'Czy pomoże w moim konkretnym przypadku?', 'answer' => 'Korektor NORIKS jest idealny do: łagodzenia dyskomfortu wpływającego na codzienne czynności, takie jak chodzenie czy stanie; łagodzenia dyskomfortu związanego z haluksem podczas odpoczynku lub snu; leczenia haluksa we wczesnym stadium, który może postępować; haluksa, który powrócił po operacji; pomocy przy silniejszym haluksie kwalifikującym się do operacji; oraz jako skuteczna nieoperacyjna opcja.' ),
  array( 'questioon' => 'Czy będzie pasował do mojej stopy? Czy są wersje na lewą i prawą stronę?', 'answer' => 'Niezależnie od rozmiaru stopy — od najmniejszej dziecięcej po dużą stopę osoby dorosłej — korektor NORIKS wygodnie się dopasowuje. Nie ma stron! Dzięki elastycznej konstrukcji równie łatwo dopasowuje się do lewej i prawej stopy.' ),
);

// Ortopedyczny pas na plecy — FAQ o produkcie (NORIKS, polski).
$ortopas_faq = array(
  array( 'questioon' => 'Jak szybko odczuję ulgę w bólu?', 'answer' => 'Wielu użytkowników odczuwa zauważalną ulgę w rwie kulszowej i bólu krzyża natychmiast po założeniu pasa NORIKS. Jego ukierunkowana kompresja zapewnia natychmiastowe podparcie, stabilizuje kręgosłup i zmniejsza nacisk na nerwy. Dla długotrwałego efektu zalecamy regularne noszenie pasa zgodnie z instrukcją przez co najmniej dwa tygodnie. Z czasem, przy prawidłowym stosowaniu i zdrowych nawykach, możesz odczuć trwałą ulgę i większą swobodę ruchów.' ),
  array( 'questioon' => 'Jak prawidłowo założyć pas?', 'answer' => 'Pas NORIKS noś wokół bioder, nieco poniżej linii talii. Powinien znajdować się nad okolicą krzyżową (dolna część pleców, tuż nad pośladkami) i poniżej grzebienia miednicy (górna część bocznych bioder). Więcej informacji znajdziesz w instrukcji obsługi.' ),
  array( 'questioon' => 'Czy pas osłabi moje mięśnie?', 'answer' => 'Nie, pas NORIKS nie osłabia mięśni tak jak gorset na plecy. Pomaga jedynie utrzymać stawy krzyżowo-biodrowe razem i przywraca prawidłowe napięcie więzadeł. Możesz nosić go tygodniami lub miesiącami bez obawy o zanik mięśni.' ),
  array( 'questioon' => 'Czy mogę nosić pas także podczas snu?', 'answer' => 'Tak, pas możesz nosić również w nocy. Czas noszenia nie jest ograniczony, a dłuższe noszenie nie ma negatywnych skutków.' ),
  array( 'questioon' => 'Jak mocno powinienem go zapiąć?', 'answer' => 'Pas powinien przylegać ciasno, ale nie za mocno, aby uniknąć dyskomfortu. Powinieneś swobodnie się poruszać, bez wrzynania się lub zsuwania pasa. Napięcie łatwo regulujesz elastycznymi taśmami.' ),
  array( 'questioon' => 'Komu go polecacie?', 'answer' => 'Wszystkim, którzy zmagają się z bólem krzyża, rwą kulszową, napięciem mięśniowym, przepukliną krążka międzykręgowego, bólem bioder lub miednicy oraz problemami ze stawem krzyżowo-biodrowym. Niezależnie od wieku, płci, wzrostu i wagi.' ),
  array( 'questioon' => 'Czy istnieje gwarancja zwrotu pieniędzy?', 'answer' => 'Oferujemy gwarancję satysfakcji! Jeśli nie jesteś zadowolony z pasa NORIKS, skontaktuj się z nami pod adresem info@noriks.com w celu zwrotu i refundacji w ciągu 30 dni. Termin liczony jest od otrzymania pasa.' ),
);

// NeckRelax — FAQ o produkcie (NORIKS, polski).
$fisiorest_faq = array(
  array( 'questioon' => 'Jak działa NORIKS NeckRelax?', 'answer' => 'NeckRelax łączy trakcję, ciepło i masaż wibracyjny z ergonomiczną konstrukcją z pianki pamięciowej. Ta technologia rozciąga szyję pod dokładnie odpowiednim kątem i odciąża odcinek szyjny kręgosłupa. Następnie kojący ciepły masaż pobudza dopływ bogatej w tlen i składniki odżywcze krwi do mięśni, wspomagając regenerację tkanek.' ),
  array( 'questioon' => 'Czym NeckRelax przewyższa inne urządzenia?', 'answer' => 'NORIKS NeckRelax jest wyjątkowy, ponieważ łączy <strong>trzy terapie w jednym</strong> — ciepło, masaż i delikatną trakcję — które rozluźniają mięśnie i ponownie ustawiają szyję dla długotrwałej ulgi. Ponadto jest <strong>bezprzewodowy, bezpieczny do snu i otulony chłodzącym jedwabiem</strong>, zapewniając komfort, jakiego nie znajdziesz nigdzie indziej.' ),
  array( 'questioon' => 'Jak używać NeckRelax?', 'answer' => '1. Naładuj go dołączonym kablem USB-C i ładowarką przez około 4 do 6 godzin. 2. Przytrzymaj przycisk masażu lub ciepła przez 5 sekund, aż zapali się kontrolka. 3. Ponownym naciśnięciem przycisków zmieniasz prędkość masażu i ustawienia ciepła. 4. Ciesz się relaksującym masażem!' ),
  array( 'questioon' => 'Jak długo powinienem używać NeckRelax?', 'answer' => 'Zalecamy rozpoczęcie od 15 minut, aby szyja się przyzwyczaiła. Z czasem możesz przejść do pełnej sesji. Dla orientacji: cykl delikatnego ciepła, masażu i trakcji trwa 30 minut, co zwykle jest idealnym czasem, aby szyja się rozluźniła i odzyskała naturalną krzywiznę.' ),
  array( 'questioon' => 'Czy NeckRelax jest bezprzewodowy?', 'answer' => 'Tak! NORIKS NeckRelax jest całkowicie bezprzewodowy i ładowany do codziennego użytku.' ),
  array( 'questioon' => 'Jak czyścić NeckRelax?', 'answer' => 'Tkanina jest odporna na oleje i kurz, jednak zalecamy przetarcie NeckRelax po użyciu chusteczką dezynfekującą, ponieważ poszewka poduszki nie nadaje się do prania.' ),
  array( 'questioon' => 'Czy jest bezpieczny dla wszystkich?', 'answer' => 'NORIKS NeckRelax został zaprojektowany tak, aby odpowiadał wszystkim, niezależnie od wieku i płci. Jednak każda sytuacja jest inna. W celu uzyskania szczegółowych wskazówek dopasowanych do Twoich potrzeb zalecamy konsultację z lekarzem.' ),
  array( 'questioon' => 'Czy mogę go zwrócić, jeśli nie widzę efektów?', 'answer' => 'Oczywiście! Oferujemy pełną gwarancję zwrotu pieniędzy w ciągu 30 dni od dostawy, jeśli nie jesteś zadowolony z produktu. Napisz do nas na info@noriks.com, a odpowiemy w ciągu 12 godzin od otrzymania wiadomości!' ),
);

// NORIKS HERS (silikonowe kolagenowe płatki na zmarszczki) — FAQ o produkcie (NORIKS HERS, polski).
$norikshers_faq = array(
  array( 'questioon' => 'Czym różni się od tradycyjnych plastrów na zmarszczki lub kremów na blizny?', 'answer' => 'Większość plastrów na zmarszczki wykonana jest z papieru lub hydrokoloidu, a kremy na blizny często pozostają jedynie na powierzchni skóry. NORIKS HERS wykorzystuje silikon klasy klinicznej, któremu dermatolodzy ufają od lat, aby widocznie poprawiać teksturę blizn i elastyczność skóry — a teraz stosują go również do redukcji zmarszczek.' ),
  array( 'questioon' => 'Czy jeden plaster naprawdę może działać zarówno na zmarszczki, jak i blizny?', 'answer' => 'Tak, ponieważ zarówno zmarszczki, jak i blizny są oznaką rozpadu kolagenu lub słabej regeneracji skóry. Silikon wspiera zatrzymywanie wilgoci, odbudowę kolagenu i wygładzanie tekstury skóry, co służy obu.' ),
  array( 'questioon' => 'Po jakim czasie zobaczę efekty?', 'answer' => 'Większość użytkowników zauważa widoczne wygładzenie drobnych linii już po 1–3 użyciach, a wygląd blizn poprawia się w ciągu 2–3 tygodni regularnego stosowania. Głębsze blizny i zmarszczki mogą wymagać więcej czasu, ale efekty budują się stopniowo.' ),
  array( 'questioon' => 'Czy jest bezpieczny dla skóry wrażliwej lub trądzikowej?', 'answer' => 'Zdecydowanie. NORIKS HERS jest hipoalergiczny, bez lateksu i wystarczająco delikatny do wrażliwych okolic, takich jak okolice oczu czy ust, a nawet do gojących się śladów po trądziku. Jeśli masz bardzo reaktywną skórę, zawsze najpierw przetestuj go na małym obszarze.' ),
  array( 'questioon' => 'Jak długo mogę go nosić?', 'answer' => 'Dla najlepszych efektów zalecamy noszenie NORIKS HERS przez 6–8 godzin, w nocy. Możesz go stosować także w ciągu dnia — po prostu upewnij się, że skóra pod spodem jest czysta i wolna od olejków czy serum.' ),
  array( 'questioon' => 'Na jak długo starcza jedna rolka?', 'answer' => 'W zależności od tego, jak często i gdzie go używasz, jedna rolka może wystarczyć na 3–6 tygodni. Ponieważ jest wielokrotnego użytku, jest znacznie bardziej opłacalny niż jednorazowe plastry czy kremy.' ),
  array( 'questioon' => 'Czy utrzyma się na miejscu, gdy śpię?', 'answer' => 'Tak! NORIKS HERS wykonany jest z przyjaznego dla skóry, trwałego kleju, który podąża za Twoimi ruchami. Jest oddychający i pozostaje na miejscu, nawet u osób śpiących na boku.' ),
  array( 'questioon' => 'Na jakich obszarach mogę go stosować?', 'answer' => 'Wszędzie! Większość klientów stosuje NORIKS HERS na: zmarszczki na czole, zmarszczki między brwiami, zmarszczki mimiczne, zmarszczki na szyi, ślady po trądziku, blizny po cesarskim cięciu, rozstępy, blizny pooperacyjne lub pourazowe.' ),
  array( 'questioon' => 'Czym NORIKS HERS jest lepszy od tanich plastrów z internetu?', 'answer' => 'Wiele plastrów sprzedawanych online jest niskiej jakości, cienkich lub ma słaby klej. NORIKS HERS wykorzystuje premium silikon, przetestowany laboratoryjnie pod kątem bezpieczeństwa i trwałości, i utrzymuje się przez całą noc. Oferujemy też dedykowaną obsługę klienta i szybszą wymianę, jeśli potrzebujesz pomocy.' ),
  array( 'questioon' => 'Czy istnieje gwarancja zwrotu pieniędzy?', 'answer' => 'Tak, oferujemy 30-dniową gwarancję bez ryzyka. Jeśli nie jesteś zadowolona, po prostu skontaktuj się z nami, a wszystko załatwimy.' ),
);

// Swap ONLY the product-info FAQ container ("...produkcie/produkt") for these
// products; delivery/returns/payment containers stay untouched.
$controlpro_faq = array(
  array( 'questioon' => 'Jak się go używa?', 'answer' => 'Usiądź na krześle, umieść urządzenie <strong>między kolanami</strong> i ściskaj z oporem. Zalecamy <strong>3 serie po 10 powtórzeń dziennie</strong>, co zajmuje około pięciu minut.' ),
  array( 'questioon' => 'Czy trzeba coś wprowadzać?', 'answer' => 'Nie. Żadnych sond, żadnego wprowadzania. Urządzenie działa <strong>poza ciałem</strong>.' ),
  array( 'questioon' => 'Kiedy mogę spodziewać się efektów?', 'answer' => 'Większość użytkowników zgłasza pierwsze zmiany po <strong>3 do 6 tygodniach</strong> regularnych ćwiczeń.' ),
  array( 'questioon' => 'Czy potrzebuje baterii lub aplikacji?', 'answer' => 'Nie. Urządzenie jest w pełni mechaniczne — bez baterii, kabli i aplikacji. Ma tylko <strong>licznik powtórzeń</strong>.' ),
  array( 'questioon' => 'Czym różni się od urządzeń EMS?', 'answer' => 'Urządzenia EMS napinają mięsień za ciebie. ControlPro wymaga, byś <strong>wykonał pracę sam</strong> z prawdziwym oporem.' ),
  array( 'questioon' => 'Czy nadaje się po operacji prostaty?', 'answer' => 'Tak, wielu użytkowników stosuje go właśnie po operacji prostaty. Jeśli jesteś w trakcie rekonwalescencji, skonsultuj się najpierw z lekarzem.' ),
  array( 'questioon' => 'Jak go czyścić?', 'answer' => 'Przetrzyj wilgotną ściereczką z łagodnym środkiem. Nie zanurzaj w wodzie.' ),
  array( 'questioon' => 'Jak wygląda dostawa?', 'answer' => 'Dostawa jest <strong>dyskretna</strong>, w neutralnym pudełku bez oznaczenia zawartości.' ),
  array( 'questioon' => 'Czy mogę go zwrócić?', 'answer' => 'Tak, masz <strong>30 dni</strong> na zwrot pieniędzy. Wystarczy e-mail, bez formularzy.' ),
);

$is_cloath_faq = ( function_exists('noriks_is_type') && noriks_is_type('cloath') );
$cloath_faq = array(
  array(
    'questioon' => 'Co jeśli nie będę zadowolony z zakupu?',
    'answer'    => 'Masz 30 dni, żeby wypróbować ściereczkę bez ryzyka. Jeśli efekt Ci nie odpowiada, napisz do naszej obsługi i zwrócimy pieniądze — bez papierologii i bez tłumaczenia się.',
  ),
  array(
    'questioon' => 'Z czego zrobiona jest ściereczka?',
    'answer'    => 'Z gęstej tkaniny z mikrofibry o konstrukcji dwustronnej: puszysta strona zbiera brud i wodę, siateczkowa poleruje do połysku. Brzeg jest wzmocniony miękką lamówką, która nie rysuje.',
  ),
  array(
    'questioon' => 'Dlaczego jest droższa od zwykłych ściereczek?',
    'answer'    => 'Bo jest gęstsza i cięższa od standardowej mikrofibry — wchłania wielokrotnie więcej wody, nie zostawia włókien i wytrzymuje setki prań. Jedna zastępuje cały zestaw tanich, które po kilku praniach zaczynają się strzępić.',
  ),
  array(
    'questioon' => 'Jak długo wytrzyma w porównaniu ze zwykłymi?',
    'answer'    => 'Przy właściwej pielęgnacji wytrzyma setki użyć. Ściereczki ze sklepu zwykle po około 20 praniach tracą gęstość i zaczynają zostawiać smugi.',
  ),
  array(
    'questioon' => 'Czy zostawia smugi lub plamy?',
    'answer'    => 'Nie. Dzięki gęstości i dwustronnej konstrukcji woda jest wchłaniana, a nie rozmazywana, więc szkło i lustra pozostają bez smug — i bez włókien.',
  ),
  array(
    'questioon' => 'Jak najlepiej ją prać?',
    'answer'    => 'W pralce w 40 °C, detergentem bez płynu do płukania (płyn zatyka włókna i zmniejsza chłonność). Nie używaj wybielacza i nie susz w suszarce — susz na powietrzu.',
  ),
  array(
    'questioon' => 'Dlaczego na niektórych zdjęciach ściereczka wygląda ciemniej?',
    'answer'    => 'To kwestia oświetlenia. Ściereczka jest ciemnoszara z czarną lamówką; w mocnym świetle wydaje się jaśniejsza, a w pomieszczeniu ciemniejsza.',
  ),
  array(
    'questioon' => 'Czy nadaje się na prezent?',
    'answer'    => 'Tak — zestawy 4 i 6 ściereczek to częsty prezent na parapetówkę i święta. Ściereczki przychodzą równo złożone i gotowe do wręczenia.',
  ),
);

$is_cloud_faq = ( function_exists('noriks_is_type') && noriks_is_type('cloud') );
$cloud_faq = array(
  array(
    'questioon' => 'Co jeśli poduszka mi nie odpowiada?',
    'answer'    => 'Masz 60 nocy na wypróbowanie. Jeśli nie będziesz zadowolony, napisz do naszej obsługi i zwrócimy całą kwotę — bez warunków i bez papierologii.',
  ),
  array(
    'questioon' => 'Jak prawidłowo używać poduszki?',
    'answer'    => 'Połóż się na boku, umieść poduszkę między kolanami i zapnij pasek wokół górnej nogi. Biodra, miednica i kręgosłup powinny być w jednej linii. Pasek można zdjąć i używać poduszki pod kostki albo pod szyję.',
  ),
  array(
    'questioon' => 'Czy naprawdę zostaje na miejscu, gdy się obrócę?',
    'answer'    => 'Tak. Regulowany pasek z zatrzaskami obejmuje nogę i trzyma poduszkę przy kolanie, więc nie wypada jak zwykła poduszka. Pasek ma dwa położenia, w zależności od obwodu nogi.',
  ),
  array(
    'questioon' => 'Z czego zrobiona jest poduszka?',
    'answer'    => 'Rdzeń to pianka pamięciowa klasy medycznej z perforacjami zapewniającymi przepływ powietrza. Poszewka jest z oddychającej tkaniny, zdejmowana i do prania. Pianka ma certyfikat CertiPUR-EU.',
  ),
  array(
    'questioon' => 'Czy jest za twarda, czy za miękka?',
    'answer'    => 'Ma średnią twardość — wystarczającą, by utrzymać odstęp nóg przez całą noc, ale pod naciskiem dopasowuje się do kształtu kolana. Nie spłaszcza się i wraca do formy po wstaniu.',
  ),
  array(
    'questioon' => 'Jak ją prać?',
    'answer'    => 'Poszewkę zdejmij i pierz w pralce w 40 °C, bez płynu do płukania i bez wybielacza, susz na powietrzu. Pianki nie pierz w pralce — w razie potrzeby przetrzyj wilgotną szmatką i zostaw do wyschnięcia.',
  ),
  array(
    'questioon' => 'Ile trwa przyzwyczajenie się?',
    'answer'    => 'Większość użytkowników czuje różnicę już pierwszej lub drugiej nocy. Jeśli przywykłeś spać ze złączonymi kolanami, pierwsze noce odstęp może być dziwny — ciało zwykle dostosowuje się w ciągu tygodnia.',
  ),
  array(
    'questioon' => 'Czy nadaje się w ciąży?',
    'answer'    => 'Tak. W ciąży zalecana jest pozycja na lewym boku, a poduszka między kolanami odciąża biodra i dolne plecy. W razie powikłań zdrowotnych skonsultuj się przed użyciem z lekarzem.',
  ),
);

$is_hyd_faq = ( function_exists('noriks_is_type') && noriks_is_type('hyd') );
$hyd_faq = array(
  array(
    'questioon' => 'Czym jest woda wodorowa?',
    'answer'    => 'To zwykła woda pitna, w której rozpuszczono wodór cząsteczkowy (H₂). Wodór to najmniejsza cząsteczka, a badania wiążą go z selektywnym działaniem antyoksydacyjnym.',
  ),
  array(
    'questioon' => 'Ile trwa jeden cykl?',
    'answer'    => 'Krótki cykl trwa 3 minuty i daje około 1600 ppb wodoru, długi 10 minut i do 3000 ppb. Cykl wybierasz naciśnięciem przycisku.',
  ),
  array(
    'questioon' => 'Czy woda styka się z plastikiem?',
    'answer'    => 'Nie. Butelka jest ze szkła borokrzemowego z podstawą ze stali nierdzewnej, więc w wodzie nie ma smaku plastiku ani cząstek.',
  ),
  array(
    'questioon' => 'Jakiej wody mogę używać?',
    'answer'    => 'Dowolnej wody pitnej — z kranu, filtrowanej, butelkowanej lub destylowanej. Dzięki membranie PEM/SPE urządzenie nie potrzebuje minerałów do działania.',
  ),
  array(
    'questioon' => 'Czy trzeba wymieniać filtr?',
    'answer'    => 'Nie. Generator ma trwały filtr, więc nie ma materiałów eksploatacyjnych ani dodatkowych kosztów.',
  ),
  array(
    'questioon' => 'Jak się ładuje?',
    'answer'    => 'Kablem USB; pełne ładowanie trwa 30–60 minut i wystarcza na kilka cykli. Nie ładuj butelki, gdy jest w niej woda.',
  ),
  array(
    'questioon' => 'Kiedy wypić wodę?',
    'answer'    => 'Najlepiej zaraz po cyklu, w ciągu około 30 minut, bo stężenie wodoru z czasem spada.',
  ),
  array(
    'questioon' => 'Co jeśli nie będę zadowolony?',
    'answer'    => 'Masz 30 dni na zwrot pieniędzy. Dodatkowo na urządzenie otrzymujesz 1 rok gwarancji.',
  ),
);

$is_snug = ( function_exists('noriks_is_type') && noriks_is_type('snug') );
$snug_faq = array(
  array(
    'questioon' => 'Jakie są wymiary poduszki?',
    'answer'    => 'Jeden rozmiar: <strong>105 cm długości i 30 cm szerokości</strong>. Podpiera od barku po kolana, a nie zajmuje całego łóżka — dlatego łatwo ją trzymać i łatwo się z nią obrócić.',
  ),
  array(
    'questioon' => 'Czy z czasem się zbije?',
    'answer'    => 'Nie. Wypełnienie to tysiące cienkich, sprężystych włókien, które wracają do kształtu. Podparcie, które czujesz pierwszej nocy, jest takie samo po dziewięćdziesięciu nocach.',
  ),
  array(
    'questioon' => 'Czym jest wypełniona?',
    'answer'    => 'Wysokosprężystym wypełnieniem włóknowym — miękkim i przyjemnym na zewnątrz, sprężystym i podpierającym w środku. Bez pianki pamięciowej, która się nagrzewa.',
  ),
  array(
    'questioon' => 'Jak się ją pierze?',
    'answer'    => 'Poszewkę zdejmuje się i pierze w pralce w 40 °C. Samej poduszki nie pierz w pralce — w razie potrzeby przewietrz ją i wysusz na powietrzu.',
  ),
  array(
    'questioon' => 'Czy nadaje się w ciąży?',
    'answer'    => 'Tak. Kształt S podpiera brzuch z przodu i plecy z tyłu, a zalecana pozycja w ciąży to spanie na lewym boku. Przy powikłaniach zdrowotnych skonsultuj się z lekarzem.',
  ),
  array(
    'questioon' => 'Ile trwa przyzwyczajenie?',
    'answer'    => 'Większość osób znajduje swoją pozycję do drugiej nocy. Kształt S różni się od płaskiej poduszki, więc przez pierwsze noce ciało uczy się, gdzie się ułożyć.',
  ),
  array(
    'questioon' => 'Jakie kolory są dostępne?',
    'answer'    => 'Sześć kolorów: niebieski, różowy, szary, zielony, fioletowy i granatowy. Kolor wybierasz na tej stronie przed dodaniem do koszyka.',
  ),
  array(
    'questioon' => 'Czy mogę ją zwrócić?',
    'answer'    => 'Tak, masz <strong>30 dni</strong> na zwrot pieniędzy albo wymianę. Wystarczy e-mail, bez formularzy.',
  ),
);

$is_kompwom = ( function_exists('noriks_is_type') && noriks_is_type('kompwom') );
$kompwom_faq = array(
  array(
    'questioon' => 'Jak dobrać rozmiar?',
    'answer'    => 'Według obwodu biustu — to on decyduje, jak koszulka układa się na piersiach i barkach. Jeśli jesteś między dwoma rozmiarami, weź <strong>większy</strong>. Dostępne rozmiary od S do 3XL.',
  ),
  array(
    'questioon' => 'Czy widać ją pod ubraniem?',
    'answer'    => 'Nie. Dzianina jest bezszwowa, cienka i matowa, więc znika pod koszulą, marynarką albo dopasowaną sukienką. Nie ma brzegu, który by się odznaczał.',
  ),
  array(
    'questioon' => 'Czy roluje się w ciągu dnia?',
    'answer'    => 'Nie. Kompresja rozkłada się na szerokość, zamiast uciskać w jednym punkcie, więc koszulka zostaje na miejscu nawet po całym dniu.',
  ),
  array(
    'questioon' => 'Czy linie 3D są nadrukowane?',
    'answer'    => 'Nie. Splot jest <strong>wpleciony w samą tkaninę</strong>, więc nic nie pęka i nic się nie łuszczy z czasem, niezależnie od liczby prań.',
  ),
  array(
    'questioon' => 'Jak mocno ściska?',
    'answer'    => 'Zdecydowanie, ale nigdy ciasno. Musisz normalnie oddychać i jeść, nie myśląc o koszulce. Jeśli ślad na skórze widać dwadzieścia minut po zdjęciu, rozmiar jest za mały.',
  ),
  array(
    'questioon' => 'Jak się ją pierze?',
    'answer'    => 'W pralce w <strong>30 °C</strong>. Bez wybielaczy, bez prasowania i bez suszarki — susz na powietrzu.',
  ),
  array(
    'questioon' => 'Jakie kolory są dostępne?',
    'answer'    => 'Trzy kolory: czarny, ciemnoszary i różowy. Kolor i rozmiar wybierasz na tej stronie przed dodaniem do koszyka.',
  ),
  array(
    'questioon' => 'Czy mogę ją zwrócić?',
    'answer'    => 'Tak, masz <strong>30 dni</strong> na zwrot pieniędzy albo wymianę rozmiaru. Wystarczy e-mail, bez formularzy.',
  ),
);

$is_slim = ( function_exists('noriks_is_type') && noriks_is_type('slim') );
$slim_faq = array(
  array('questioon' => 'Jak wybrać rozmiar?',
    'answer'    => 'Zmierz <strong>obwód talii</strong> w najwęższym miejscu tułowia, tuż nad pępkiem, i porównaj z tabelą rozmiarów (XS do 5XL). Jeśli jesteś między dwoma rozmiarami, weź <strong>większy</strong>.'),
  array('questioon' => 'Czy rolują się w dół?',
    'answer'    => 'Nie. Szeroki, skrzyżowany pas obejmuje całą talię — z przodu, z boku i z tyłu — więc nacisk się rozkłada, zamiast ściskać w jednej linii. Majtki zostają na miejscu, nawet gdy siedzisz.'),
  array('questioon' => 'Czy widać je pod ubraniem?',
    'answer'    => 'Nie. Dzianina jest cienka i gładka, bez grubych szwów, więc znikają pod obcisłą sukienką, dżinsami i legginsami.'),
  array('questioon' => 'Nosić je zamiast majtek czy na nie?',
    'answer'    => 'Jak Ci wygodniej. Większość nosi je same, jak zwykłą bieliznę, ale możesz je też nosić na cienkie majtki.'),
  array('questioon' => 'Czy mogę je nosić po porodzie?',
    'answer'    => 'Wiele mam nosi je po porodzie, bo są miękkie i przewiewne. Po cesarskim cięciu lub jeśli nie masz pewności, przed noszeniem skonsultuj się z lekarzem.'),
  array('questioon' => 'Jak mocno uciskają?',
    'answer'    => 'Mocno, ale nie ciasno. Powinnaś normalnie oddychać i siedzieć. Jeśli gdzieś obcierają lub zostawiają głęboki ślad, weź większy rozmiar.'),
  array('questioon' => 'Jak je prać?',
    'answer'    => 'Ręcznie lub w pralce w <strong>30 °C</strong> w woreczku do prania. Bez wybielacza, prasowania i suszarki — susz na powietrzu.'),
  array('questioon' => 'Jakie kolory są dostępne?',
    'answer'    => 'Sześć kolorów: czarny, cielisty, granatowy, liliowy, fuksja i śliwkowy. Kolor i rozmiar wybierasz na tej stronie przed dodaniem do koszyka.'),
  array('questioon' => 'Czy mogę je zwrócić?',
    'answer'    => 'Tak, masz <strong>30 dni</strong> na zwrot pieniędzy lub wymianę rozmiaru. Wystarczy e-mail, bez formularzy.'),
);

$is_p6_tank = ( function_exists('noriks_is_type') && noriks_is_type('tank') );
$p6_tank_faq = array(
  array('questioon' => 'Jakie są zalety koszulki z wbudowanym biustonoszem?',
    'answer'    => 'Koszulka ma wbudowany biustonosz, więc nie potrzebujesz już tego z fiszbinami. Jest miękka, przewiewna i wygładza plecy bez widocznych linii biustonosza – tak wygodna, że zapominasz, że ją nosisz.'),
  array('questioon' => 'Czy wbudowany biustonosz naprawdę podtrzyma mój biust?',
    'answer'    => 'Tak. Wbudowany biustonosz powstał po to, by dawać prawdziwe podtrzymanie przez cały dzień – to nie jest tylko cienka gumka. Pozostaje na miejscu, unosi i trzyma bez kłucia i wrzynania się.'),
  array('questioon' => 'Jaki rozmiar wybrać?',
    'answer'    => 'Wybierz rozmiar według obwodu biustu: S 84 – 89 cm, M 89 – 97 cm, L 97 – 104 cm, XL 104 – 112 cm, 2XL 112 – 119 cm, 3XL 119 – 127 cm. Jeśli jesteś między dwoma rozmiarami, weź większy dla luźniejszego kroju albo mniejszy dla mocniejszego podtrzymania.'),
  array('questioon' => 'Czy wkładki są wszyte, czy się przesuwają?',
    'answer'    => 'Wkładki są wszyte i nie przesuwają się – ani w ciągu dnia, ani po praniu.'),
  array('questioon' => 'Jak ją prać?',
    'answer'    => 'Pierz w pralce w zimnej wodzie, na delikatnym programie, i susz na płasko lub na wieszaku. Unikaj suszarki bębnowej, aby tkanina i wbudowany biustonosz służyły dłużej.'),
  array('questioon' => 'Jakie kolory są dostępne?',
    'answer'    => 'Beżowy, czarny i biały, w rozmiarach od S do 3XL.'),
  array('questioon' => 'A jeśli nie będzie mi pasować?',
    'answer'    => 'Masz 30 dni na zwrot pieniędzy lub wymianę rozmiaru. Dostawa jest darmowa przy zamówieniach powyżej 300 zł, a płacisz za pobraniem – dopiero, gdy paczka dotrze.'),
);

$is_p6_utilitypants = ( function_exists('noriks_is_type') && noriks_is_type('utilitypants') );
$p6_utilitypants_faq = array(
  array('questioon' => 'Jaki rozmiar zamówić?',
    'answer'    => 'Krój jest <strong>od normalnego do wąskiego</strong>. Jeśli jesteś między dwoma rozmiarami, <strong>polecamy zamówić większy rozmiar</strong>. Przed zakupem sprawdź tabelę rozmiarów: od S (talia 78–82 cm) do 3XL (talia 102–107 cm).'),
  array('questioon' => 'Czy spodnie są naprawdę wodoodporne?',
    'answer'    => 'Tak. Wzmocniony <strong>softshell</strong> nie chłonie wody jak tradycyjne spodnie robocze z płótna czy dżinsu — woda po prostu spływa z tkaniny, więc przez <strong>cały dzień masz sucho i wygodnie</strong>, i w deszczu, i gdy klęczysz na mokrym podłożu.'),
  array('questioon' => 'Ile mają kieszeni?',
    'answer'    => '<strong>10 funkcjonalnych kieszeni:</strong> 2 głębokie górne z przodu, 2 bezpieczne boczne na udach zapinane na zamek, 2 kieszenie na miarkę z rzepem, 2 tylne i 2 kieszenie na śrubokręt lub nożyczki. Do tego mają <strong>zaczep na narzędzia</strong> przy szlufce.'),
  array('questioon' => 'Czy są wygodne przez cały dzień pracy?',
    'answer'    => 'Tak. Tkanina <strong>rozciąga się w 4 kierunkach</strong> i podąża za twoimi ruchami, a przewiewna warstwa odprowadzająca wilgoć zapobiega gromadzeniu się potu — nawet podczas 12-godzinnego dnia pracy. Są lekkie, a przy tym wygodne także na kolanach.'),
  array('questioon' => 'Czy są wystarczająco wytrzymałe na budowę?',
    'answer'    => 'Tak. Zaprojektowano je specjalnie dla fachowców i osób pracujących na zewnątrz: mają <strong>wzmocnienia w miejscach naprężeń</strong>, <strong>podwójne kolana</strong> i <strong>tkaninę rip-stop odporną na rozdarcia</strong>. Warstwa zewnętrzna Power-shell jest elastyczna i mocna oraz zapobiega widocznym śladom przetarć.'),
  array('questioon' => 'Czy mogę je nosić przez cały rok?',
    'answer'    => 'Tak. NORIKS UtilityPants powstały na <strong>wszystkie 4 pory roku</strong>: w chłodne poranki grzeją, a w ciągu dnia nie przegrzewają dzięki przewiewnej warstwie odprowadzającej wilgoć.'),
  array('questioon' => 'W jakich kolorach i długościach są dostępne?',
    'answer'    => 'Są dostępne w <strong>2 kolorach: szarym i czarnym</strong>. Występują w jednej długości; wewnętrzna długość nogawki rośnie wraz z rozmiarem — od 76,2 cm (S) do 80,2 cm (3XL).'),
  array('questioon' => 'Ile mam czasu na zwrot produktu?',
    'answer'    => 'Masz <strong>prawo do zwrotu w ciągu 30 dni</strong> od otrzymania zamówienia, jeśli produkt jest w oryginalnym opakowaniu i w stanie nowym. Potrzebujesz innego rozmiaru? Napisz do nas, a pomożemy ci w wymianie.'),
  array('questioon' => 'Ile kosztuje dostawa?',
    'answer'    => '<strong>Darmowa dostawa przy zamówieniach powyżej 300 zł.</strong> Możesz też zapłacić za pobraniem.'),
);

$is_p6_puretitan = ( function_exists('noriks_is_type') && noriks_is_type('puretitan') );
$p6_puretitan_faq = array(
  array('questioon' => 'Czy jedzenie przywiera do patelni?',
    'answer'    => 'Nie, i właśnie to wyróżnia czysty tytan. W odróżnieniu od zwykłej patelni ze stali nierdzewnej nie potrzebujesz specjalnych sztuczek ani długiego rozgrzewania – gotujesz normalnie. Jedzenie naturalnie słabo przywiera do kutej powierzchni z czystego tytanu, bez żadnej powłoki chemicznej.'),
  array('questioon' => 'Dlaczego tytan, a nie klasyczna patelnia z powłoką?',
    'answer'    => 'Powłoka klasycznej patelni z czasem się zużywa i łuszczy, więc co kilka lat trzeba ją wymieniać. Patelnia z czystego tytanu nie ma powłoki – nie ma PFAS, PTFE ani PFOA – więc nie ma się co zużyć ani złuszczyć.'),
  array('questioon' => 'Czy pasuje do mojej płyty?',
    'answer'    => 'Tak – do wszystkich: indukcyjnej, gazowej, elektrycznej i ceramicznej. Dno jest z ferrytycznej stali nierdzewnej, więc działa też na indukcji, a patelnię możesz włożyć do piekarnika do 260 °C.'),
  array('questioon' => 'Czy mogę używać metalowych przyborów?',
    'answer'    => 'Tak. Możesz używać metalowych łopatek, trzepaczek i szczypiec – patelnia nie ma powłoki, która mogłaby się porysować albo zedrzeć.'),
  array('questioon' => 'Jak ją czyścić?',
    'answer'    => 'Wystarczy ciepła woda, odrobina płynu i jedno pociągnięcie gąbką. Nic nie przywiera i się nie przypala, więc czyszczenie trwa kilka sekund. Patelnię można też myć w zmywarce.'),
  array('questioon' => 'Jaki rozmiar wybrać?',
    'answer'    => '26 cm – dla 1–2 osób (3 jajka), na jajka, warzywa i ryby. 28 cm – najbardziej uniwersalny wybór dla 2–3 osób (5 jajek). 30 cm – dla rodziny i na większe posiłki (8 jajek), steki i całe dania.'),
  array('questioon' => 'Czy rączka się nagrzewa?',
    'answer'    => 'Nie. Rączka jest wykonana tak, że nie przegrzewa się nawet po dłuższym gotowaniu. Można ją też zdjąć – wtedy patelnie idealnie układają się jedna w drugiej.'),
  array('questioon' => 'Czy mogę ją zwrócić?',
    'answer'    => 'Tak. Masz 30 dni na zwrot pieniędzy. Dostawa jest darmowa przy zamówieniach powyżej 300 zł, a płacisz za pobraniem, gdy paczka dotrze.'),
);

$is_p6_gordura = ( function_exists('noriks_is_type') && noriks_is_type('gordura') );
$p6_gordura_faq = array(
  array('questioon' => 'Czym jest NORIKS ShapeBody?',
    'answer'    => 'NORIKS ShapeBody to jednoczęściowe body modelujące, od ramiączek po krótkie nogawki. Nosi się je jako pierwszą warstwę, bezpośrednio na skórze, pod sukienką, spódnicą lub spodniami.'),
  array('questioon' => 'Czy do body mogę nosić swój biustonosz?',
    'answer'    => 'Tak. Góra body jest otwarta i kończy się tuż pod biustem, więc nosisz do niego biustonosz, który już masz — klasyczny, bez ramiączek lub sportowy. Biustonosz możesz założyć przed body albo po nim.'),
  array('questioon' => 'Jak zakłada się i zapina body?',
    'answer'    => 'Z przodu ma listwę z rzędem haftek od linii pod biustem do dolnej części brzucha. Rozepnij haftki, włóż nogi w nogawki, podciągnij body przez biodra, załóż ramiączka na ramiona i zapnij haftki od dołu do góry. W ten sposób zakładasz i zdejmujesz body samodzielnie, bez niczyjej pomocy.'),
  array('questioon' => 'Jakie są ramiączka i nogawki?',
    'answer'    => 'Ramiączka są szerokie i wykonane z tej samej tkaniny co body, więc nie wrzynają się w ramiona jak cienkie tasiemki. Krótkie nogawki sięgają do połowy uda i są wykończone koronką w kolorze body.'),
  array('questioon' => 'Czy body widać pod ubraniem?',
    'answer'    => 'Body ma gładki krój, górna krawędź jest prosta i biegnie pod biustem, a nogawki kończą się koronką zamiast grubego brzegu. Do jasnych ubrań wybierz beż, a do ciemnych czerń.'),
  array('questioon' => 'W jakich kolorach jest dostępne?',
    'answer'    => 'NORIKS ShapeBody jest dostępne w dwóch kolorach: <strong>beżowym</strong> i <strong>czarnym</strong>. Oba mają ten sam krój, te same haftki z przodu i to samo koronkowe wykończenie nogawek.'),
  array('questioon' => 'Jakie są rozmiary?',
    'answer'    => 'Body jest dostępne w sześciu rozmiarach: <strong>S, M, L, XL, 2XL i 3XL</strong>. Jest skrojone tak, by przylegać do ciała, a haftki z przodu powinny dać się zapiąć bez wysiłku. Jeśli jesteś między dwoma rozmiarami, napisz do nas przed zamówieniem.'),
  array('questioon' => 'A jeśli rozmiar nie będzie pasować?',
    'answer'    => 'Masz <strong>30 dni na zwrot</strong>. Dostawa jest darmowa powyżej 300 zł, a płacisz za pobraniem — dopiero, gdy paczka do ciebie dotrze.'),
);

$is_p6_grandpa = ( function_exists('noriks_is_type') && noriks_is_type('grandpa') );
$p6_grandpa_faq = array(
  array('questioon' => 'Czy kominiarka mieści się pod kaskiem i goglami?',
    'answer'    => 'Tak. Materiał jest cienki i rozciągliwy w 4 kierunkach, więc leży płasko pod każdym kaskiem narciarskim i pod każdymi goglami, bez marszczenia.'),
  array('questioon' => 'Czy naprawdę grzeje, czy to tylko żart?',
    'answer'    => 'Jest bardzo ciepła. Ma podszewkę z polaru i nie przepuszcza wiatru, a do tego zakrywa głowę, twarz i szyję. To przede wszystkim prawdziwa kominiarka narciarska, a dopiero potem żart.'),
  array('questioon' => 'Czy gogle będą mi parować?',
    'answer'    => 'Nie. Materiał jest oddychający i odprowadza wilgoć, więc oddech uchodzi na zewnątrz, zamiast wędrować pod gogle.'),
  array('questioon' => 'Czy mogę ją prać?',
    'answer'    => 'Tak. Twarz jest nadrukowana sublimacyjnie w głąb tkaniny, a nie na jej powierzchni, więc nie pęka i się nie łuszczy. Pierz w pralce w zimnej wodzie.'),
  array('questioon' => 'Jaki rozmiar wybrać?',
    'answer'    => 'Kominiarka ma jeden rozmiar i rozciąga się w 4 kierunkach – pasuje na głowy dorosłych od S do XL i zakrywa także szyję.'),
  array('questioon' => 'Jakie twarze są dostępne?',
    'answer'    => 'Trzy hiperrealistyczne twarze: Dziadek Gordon, Wąsaty Manny i Szczerbaty Gary. Twarz wybierasz z listy nad przyciskiem zamówienia.'),
  array('questioon' => 'A co, jeśli mi nie podpasuje?',
    'answer'    => 'Masz 30 dni na zwrot pieniędzy. Dostawa jest darmowa przy zamówieniach powyżej 300 zł, a płacisz przy odbiorze – dopiero gdy paczka dotrze.'),
);

$is_p6_straw = ( function_exists('noriks_is_type') && noriks_is_type('straw') );
$p6_straw_faq = array(
  array('questioon' => 'Czy mogę jej używać codziennie, czy tylko w sytuacjach awaryjnych?',
    'answer'    => 'Jedno i drugie. Została stworzona tak, by latami leżeć w szufladzie i zadziałać w dniu, w którym będzie potrzebna, ale możesz jej też używać na kempingu, w górach albo jako rezerwy. Usuwa bakterie, pierwotniaki i mikroplastik, ale na co dzień nie zastępuje uzdatnionej wody z kranu.'),
  array('questioon' => 'Czy usuwa wirusy, chemikalia lub metale ciężkie?',
    'answer'    => 'Nie. Żadna słomka z włóknami kapilarnymi tego nie usuwa. W przypadku wirusów połącz ją z tabletkami do uzdatniania wody lub lampą UV, a w przypadku chemikaliów – z filtrem węglowym lub odwróconą osmozą.'),
  array('questioon' => 'Ile wody może przefiltrować?',
    'answer'    => 'Jedna słomka filtruje do 6800 litrów – to około 3,8 litra dziennie przez pięć lat.'),
  array('questioon' => 'Co jest w zestawie?',
    'answer'    => 'Słomka filtrująca i zestaw do filtracji: woreczek na wodę, wężyk i strzykawka do płukania.'),
  array('questioon' => 'Jak korzystać z zestawu?',
    'answer'    => 'Napełnij woreczek wodą, nakręć słomkę i powieś go. Podłącz wężyk do ustnika i skieruj do garnka lub butelki – czysta woda spływa sama. Gdy przepływ zwolni, przepłucz filtr przez ustnik strzykawką z czystą wodą.'),
  array('questioon' => 'Czy ma termin ważności?',
    'answer'    => 'Nie, jeśli jest przechowywana sucha i chroniona przed mrozem. Działa bez baterii i chemii, w pełni mechanicznie.'),
  array('questioon' => 'Czy pasuje do butelki?',
    'answer'    => 'Tak, gwintowana końcówka pasuje do większości standardowych plastikowych butelek.'),
  array('questioon' => 'A co, jeśli produkt mi nie odpowiada?',
    'answer'    => 'Masz 30 dni na zwrot pieniędzy. Dostawa jest darmowa powyżej 300 zł, a płacisz przy odbiorze.'),
);

$is_p6_leash = ( function_exists('noriks_is_type') && noriks_is_type('leash') );
$p6_leash_faq = array(
  array('questioon' => 'Czy złodziej może po prostu przeciąć linkę?',
    'answer'    => 'Linka ma stalowy rdzeń, a nie tkaninę czy plastik. Szybki ruch lub cięcie nic nie daje – złodzieje zwykle rezygnują, gdy tylko poczują opór.'),
  array('questioon' => 'Czy nadal mogę ładować telefon?',
    'answer'    => 'Ładowanie bezprzewodowe i MagSafe działają z włożoną płytką. Do ładowania kablem wyjmujesz płytkę w kilka sekund – bez kleju i bez śladów.'),
  array('questioon' => 'Czy pasuje do mojego telefonu i etui?',
    'answer'    => 'Tak. Cienka płytka mieści się między dowolnym telefonem a etui, w iPhonie i na Androidzie, także przy grubych etui ochronnych. Jeśli twoje etui zapina się na telefonie, smycz działa.'),
  array('questioon' => 'Czy karabinek może się przypadkowo otworzyć?',
    'answer'    => 'Nie. Karabinek zakręca się na gwint, więc nie otworzy się w tłumie, na szlaku ani na koncercie. Otwiera się tylko wtedy, gdy go odkręcisz.'),
  array('questioon' => 'Jak długa jest linka?',
    'answer'    => 'Stalowa linka wysuwa się do 60 cm, mniej więcej na pełną długość ręki, i sama się zwija.'),
  array('questioon' => 'Czy mogę odpiąć telefon, kiedy chcę?',
    'answer'    => 'Tak. Jednym ruchem odpinasz haczyk od płytki, a gdy wychodzisz, znów go przypinasz.'),
  array('questioon' => 'Ile trwa dostawa?',
    'answer'    => 'Zamówienia wysyłamy szybko, a dostawa jest darmowa przy zamówieniach powyżej 300 zł. Płacisz za pobraniem, gdy paczka dotrze.'),
  array('questioon' => 'A jeśli nie będzie mi odpowiadać?',
    'answer'    => 'Masz 30 dni na zwrot pieniędzy – bez komplikacji i bez pytań.'),
);

$is_p6_kneesleeve = ( function_exists('noriks_is_type') && noriks_is_type('kneesleeve') );
$p6_kneesleeve_faq = array(
  array('questioon' => 'Do czego służą opaski kompresyjne?',
    'answer'    => 'Opaski powstały po to, by poruszać się z większą pewnością. Dają dodatkowe wsparcie stawu podczas aktywności sportowej lub po intensywnym wysiłku, podążają za twoimi ruchami i zapewniają poczucie większej stabilności i wygody.'),
  array('questioon' => 'Jak ich używać?',
    'answer'    => 'Noś je jako dodatek podczas aktywności sportowej – dla większego wsparcia na treningu lub przy dłuższym wysiłku. Nie musisz nosić ich cały czas: zakładaj je, gdy chcesz więcej wsparcia i wygody.'),
  array('questioon' => 'Moje wymiary są między dwoma rozmiarami. Który wybrać?',
    'answer'    => 'Polecamy mniejszy rozmiar – wtedy opaski będą najlepiej przylegać. Rozmiar wybierz według obwodu uda w najszerszym miejscu (S 35–45 cm, M 46–50 cm, L 51–57 cm, XL 58–63 cm, 2XL 64–69 cm, 3XL 70–75 cm).'),
  array('questioon' => 'Czy mogę je nosić pod spodniami lub dżinsami?',
    'answer'    => 'Tak, pod szerszymi, wygodnymi spodniami lub dżinsami. Każda opaska ma tylko 2 mm grubości.'),
  array('questioon' => 'Co dostanę w opakowaniu?',
    'answer'    => 'Jedną parę opasek – na lewą i prawą nogę. Dla równomiernego wsparcia zalecamy noszenie ich w parze.'),
  array('questioon' => 'Jak o nie dbać?',
    'answer'    => 'Zalecamy pranie ręczne w zimnej wodzie, ale możesz je też prać w pralce. Susz na płasko, na powietrzu, aby zachowały elastyczność. Nie prasować, nie wybielać, nie czyścić chemicznie.'),
  array('questioon' => 'Jakie kolory są dostępne?',
    'answer'    => 'Czarny w rozmiarach od S do 3XL i biały od S do XL.'),
  array('questioon' => 'Czy mogę je zwrócić?',
    'answer'    => 'Tak. Masz 30 dni na zwrot pieniędzy. Dostawa jest darmowa przy zamówieniach powyżej 300 zł, a płacisz za pobraniem, gdy paczka dotrze.'),
);

$is_shapeshorts = ( function_exists('noriks_is_type') && noriks_is_type('shapeshorts') );
$shapeshorts_faq = array(
  array('questioon' => 'Czym różnią się od zwykłej bielizny modelującej?',
    'answer'    => 'Są skrojone na męską sylwetkę: kompresja skupia się na talii i brzuchu, krój unosi pośladki i podtrzymuje uda, a wysoki stan z usztywnieniami nie zagina się i nie roluje.'),
  array('questioon' => 'Czy są wygodne przez cały dzień?',
    'answer'    => 'Tak. Tkanina jest przewiewna, więc nie jest gorąco nawet w ciepłe dni, a kompresja jest mocna, ale delikatna – możesz je nosić cały dzień bez obcierania.'),
  array('questioon' => 'Czy widać je pod ubraniem?',
    'answer'    => 'Nie. Spodenki są bezszwowe i zostają na miejscu – noś je pod dżinsami, spodniami biurowymi lub garniturem.'),
  array('questioon' => 'Jak wybrać rozmiar?',
    'answer'    => 'Zmierz obwód talii i wybierz rozmiar według tabeli: S 64–76 cm, M 77–83 cm, L 84–90 cm, XL 91–101 cm, 2XL 102–112 cm, 3XL 113–127 cm, 4XL 128–140 cm. Jeśli jesteś między dwoma rozmiarami, wybierz większy.'),
  array('questioon' => 'Czy mają otwór z przodu?',
    'answer'    => 'Tak, spodenki mają otwór z przodu, więc idąc do toalety, nie musisz ich zdejmować.'),
  array('questioon' => 'Jak o nie dbać?',
    'answer'    => 'Pierz w pralce na zimno i susz na powietrzu. Nie używaj wybielacza ani płynu do płukania, aby spodenki zachowały elastyczność i kompresję.'),
  array('questioon' => 'Jakie są kolory?',
    'answer'    => 'Spodenki są dostępne w kolorze czarnym.'),
  array('questioon' => 'Czy mogę je zwrócić, jeśli nie pasują?',
    'answer'    => 'Tak. Masz 30 dni na zwrot pieniędzy. Dostawa jest darmowa od 300 zł, a płacisz przy odbiorze, gdy paczka dotrze.'),
);

$is_shiftclog = ( function_exists('noriks_is_type') && noriks_is_type('shiftclog') );
$shiftclog_faq = array(
  array('questioon' => 'Dla kogo są chodaki NORIKS ShiftClog?',
    'answer'    => 'Dla wszystkich, którzy cały dzień są na nogach – pielęgniarek, opiekunów, kucharzy, kelnerów, sprzedawców – ale też do noszenia w domu, w ogrodzie i na spacerze. Chodaki są unisex.'),
  array('questioon' => 'Jaki rozmiar wybrać?',
    'answer'    => 'Według swojego rozmiaru buta (EU): numery od 36 do 46. Jesteś pomiędzy dwoma rozmiarami? Wybierz większy.'),
  array('questioon' => 'Czy są wygodne na długie zmiany?',
    'answer'    => 'Tak. Gruba, miękka podeszwa i amortyzacja pięty łagodzą każdy krok, a do tego są lekkie, więc nie czujesz ich nawet po całym dniu na nogach.'),
  array('questioon' => 'Czy palce mają wystarczająco miejsca?',
    'answer'    => 'Tak. Przednia część jest szeroka, więc palce mogą się naturalnie rozłożyć – chodaki nie cisną i nie uciskają stopy.'),
  array('questioon' => 'Czy się ślizgają?',
    'answer'    => 'Nie. Podeszwa ma antypoślizgowy bieżnik – na płytki w szpitalu i w kuchni, ale też na mokre ścieżki na zewnątrz.'),
  array('questioon' => 'Jak je czyścić?',
    'answer'    => 'Po prostu przetrzyj je wilgotną ściereczką lub opłucz wodą. Szybko schną i łatwo utrzymać je w czystości.'),
  array('questioon' => 'Jakie kolory są dostępne?',
    'answer'    => 'Czarny i beżowy. Możesz też zamówić kilka par w różnych kolorach.'),
  array('questioon' => 'Czy mogę je zwrócić lub wymienić?',
    'answer'    => 'Tak. Masz 30 dni na zwrot pieniędzy. Dostawa jest darmowa przy zamówieniach powyżej 300 zł, a płacisz za pobraniem, gdy paczka dotrze.'),
);

$is_tradesman = ( function_exists('noriks_is_type') && noriks_is_type('tradesman') );
$tradesman_faq = array(
  array('questioon' => 'Z czego są zrobione?',
    'answer'    => '56 % liocelu z bambusa, 38 % nylonu i 6 % elastanu. Bez bawełny – nylon jest wzmocniony na pięcie i palcach, gdzie skarpety ścierają się najbardziej. Są naturalnie odporne na przykre zapachy, odprowadzają wilgoć i są bardzo miękkie dla skóry.'),
  array('questioon' => 'Jaki rozmiar wybrać?',
    'answer'    => 'Według rozmiaru buta (EU): 39–42, 43–45, 46–49. Jesteś między rozmiarami? Weź większy.'),
  array('questioon' => 'Czy stopy zostaną suche?',
    'answer'    => 'Bambus przez całą zmianę odprowadza wilgoć ze skóry, a wentylacja z siateczki wypuszcza pot na zewnątrz. Nie zatrzymują pocenia, ale trzymają je pod kontrolą – także w ciężkich butach roboczych.'),
  array('questioon' => 'Czy nie zsuną się w butach?',
    'answer'    => 'Nie. Podwójny ściągacz z uszkiem do podciągania i taśma pod łuk stopy trzymają skarpetę na miejscu – bez marszczenia i zsuwania przez całą zmianę.'),
  array('questioon' => 'Czy wytrzymają długie zmiany?',
    'answer'    => 'Tak. Miękka amortyzacja i wzmocniona pięta łagodzą każdy krok – dla tych, którzy są 8–12 godzin na nogach na betonie, żwirze albo nierównym terenie.'),
  array('questioon' => 'Jaka jest wysokość?',
    'answer'    => 'Klasyczna wysokość – ok. 18 cm od pięty do brzegu ściągacza.'),
  array('questioon' => 'Jak je prać?',
    'answer'    => 'Pierz na zimno i susz na powietrzu. Tkanina z bambusa zachowuje miękkość i kształt nawet po wielu praniach.'),
  array('questioon' => 'Czy mogę je zwrócić?',
    'answer'    => 'Tak. Masz 30 dni na zwrot pieniędzy. Dostawa jest darmowa przy zamówieniach powyżej 300 zł, a płacisz przy odbiorze, gdy paczka dotrze.'),
);

$is_slabproof = ( function_exists('noriks_is_type') && noriks_is_type('slabproof') );
$slabproof_faq = array(
  array('questioon' => 'Jaki rozmiar zamówić? Mam dużą stopę.',
    'answer'    => 'Trzy rozmiary według rozmiaru buta (EU): <strong>39–42</strong>, <strong>43–45</strong> i <strong>46–49</strong>. Zamów swój zwykły rozmiar buta.'),
  array('questioon' => 'Są z wełny? Nie znoszę, jak drapie.',
    'answer'    => 'Zero wełny, ani jednej nitki. Nic nie drapie, nie ma wysypki i stopa się nie gotuje, kiedy jest gorąco. Dzianina odprowadza pot ze skóry, zamiast go zatrzymywać.'),
  array('questioon' => 'Czy stopy nie będą mi pływać w pocie?',
    'answer'    => 'Właśnie dlatego są tak zrobione. Przewiewna siateczka na grzbiecie stopy i dzianina odprowadzająca wilgoć zbierają pot ze skóry.'),
  array('questioon' => 'Jak je prać? Muszę uważać?',
    'answer'    => 'W pralce na zimno, w suszarce w niskiej temperaturze, razem z odzieżą roboczą. Bez prania ręcznego, suszenia na sznurku i specjalnego detergentu.'),
  array('questioon' => 'Czy naprawdę wytrzymają, czy przetrą się jak wszystkie inne?',
    'answer'    => 'Pięta i palce są wzmocnione podwójnie dzianym nylonem, dokładnie tam, gdzie skarpety najszybciej puszczają. Jeśli jednak ci nie pasują, masz <strong>30 dni na zwrot pieniędzy</strong>.'),
  array('questioon' => 'Kiedy poczuję różnicę?',
    'answer'    => 'Amortyzację już wtedy, gdy pierwszy raz w nich staniesz. To, że się nie zsuwają i są suche — w trakcie zmiany. Większość zauważa to już w drodze do domu pierwszego dnia, a prawdziwy znak jest wtedy, gdy następnego ranka znowu po nie sięgasz.'),
  array('questioon' => 'Ile kosztuje dostawa i jak się płaci?',
    'answer'    => 'Dostawa jest <strong>darmowa przy zamówieniach powyżej 300 zł</strong>, a płacisz za pobraniem przy odbiorze paczki.'),
  array('questioon' => 'A co, jeśli po prostu mi nie pasują?',
    'answer'    => 'Masz <strong>30 dni na zwrot pieniędzy</strong>. Jeśli nie jesteś zadowolony, odezwij się, a oddamy ci pieniądze.'),
);

$is_bowl = ( function_exists('noriks_is_type') && noriks_is_type('bowl') );
$bowl_faq = array(
  array('questioon' => 'Dla jakich psów jest ta miska?',
    'answer'    => 'Dla <strong>małych ras</strong> — jamnik, buldog francuski, sznaucer, mops, maltańczyk i podobne. Miska ma średnicę 15 cm i pojemność około 430 ml.'),
  array('questioon' => 'Do czego służy nachylenie 15°?',
    'answer'    => 'Miska jest pochylona w stronę psa, więc karma zsuwa się do niego, a głowa i szyja są w naturalniejszej pozycji. Pies nie musi wpychać nosa w róg miski ani zginać szyi do podłogi.'),
  array('questioon' => 'Dlaczego jest podniesiona?',
    'answer'    => 'Stojak o wysokości 11 cm podnosi miskę bliżej wzrostu psa, więc je on na stojąco, mniej zginając szyję i grzbiet. Jest to szczególnie wygodne dla starszych psów.'),
  array('questioon' => 'Czy mogę używać jej na wodę?',
    'answer'    => 'Tak. Miska jest ze stali nierdzewnej i nadaje się zarówno na karmę, jak i na wodę. Wielu właścicieli bierze dwie — jedną na karmę, drugą na wodę.'),
  array('questioon' => 'Jak się ją czyści?',
    'answer'    => 'Opłucz miskę ciepłą wodą z płynem do naczyń. Gładka stal nie wchłania zapachów i nie zatrzymuje resztek karmy jak plastik.'),
  array('questioon' => 'Czy ślizga się po podłodze?',
    'answer'    => 'Stojak jest stabilny i nie przewraca się, gdy pies je. Na bardzo gładkich podłogach polecamy podkładkę pod stojak.'),
  array('questioon' => 'Czy mogę ją zwrócić?',
    'answer'    => 'Tak, masz <strong>30 dni</strong> na zwrot pieniędzy. Wystarczy e-mail, bez formularzy.'),
);

$is_pal = ( function_exists('noriks_is_type') && noriks_is_type('pal') );
$pal_faq = array(
  array(
    'questioon' => 'Do czego służy drugi uchwyt?',
    'answer'    => 'Do <strong>wstawania</strong>. Dolny uchwyt chwytasz, gdy wstajesz z fotela, z łóżka albo z niskiego krzesła — nacisk idzie pionowo w dół, więc nie musisz się pochylać do przodu ani prosić kogoś o pomoc.',
  ),
  array(
    'questioon' => 'Czy naprawdę stoi sama?',
    'answer'    => 'Tak. Podstawa ma <strong>cztery gumowe stopki</strong>, które trzymają laskę pionowo, gdy ją puścisz. Nie upada na podłogę, więc nie musisz się po nią schylać.',
  ),
  array(
    'questioon' => 'Czy ślizga się na gładkich podłogach?',
    'answer'    => 'Nie. Stopki są z antypoślizgowej gumy i trzymają na płytkach, parkiecie i panelach. Podstawa dopasowuje się też do nierównego terenu na zewnątrz.',
  ),
  array(
    'questioon' => 'Jak działa latarka?',
    'answer'    => 'Latarka jest wbudowana w uchwyt i włącza się przyciskiem. Oświetla drogę przed tobą — na nocne wyjście do łazienki albo spacer o zmierzchu.',
  ),
  array(
    'questioon' => 'Co robi alarm?',
    'answer'    => 'Naciśnięcie przycisku uruchamia <strong>głośny sygnał dźwiękowy</strong>, który ostrzega domowników, jeśli upadniesz albo będziesz potrzebować pomocy.',
  ),
  array(
    'questioon' => 'Czy wysokość jest regulowana?',
    'answer'    => 'Tak. Wysokość ustawia się w kilka sekund, bez narzędzi, więc laska pasuje do każdego wzrostu.',
  ),
  array(
    'questioon' => 'Czy jest składana?',
    'answer'    => 'Tak. Składa się na kilka części i mieści w torbie albo w schowku w aucie — praktyczne w podróży i przy wizytach u lekarza.',
  ),
  array(
    'questioon' => 'Czy mogę ją zwrócić?',
    'answer'    => 'Tak, masz <strong>30 dni</strong> na zwrot pieniędzy albo wymianę. Wystarczy e-mail, bez formularzy.',
  ),
);

$is_red = ( function_exists('noriks_is_type') && noriks_is_type('red') );
$red_faq = array(
  array(
    'questioon' => 'Jak terapia czerwonym światłem pomaga przy zespole cieśni nadgarstka?',
    'answer'    => 'Czerwone i podczerwone światło wnika w tkankę i pobudza <strong>produkcję energii komórkowej (ATP)</strong>, co pomaga wyciszyć stan zapalny wokół nerwu pośrodkowego, poprawić krążenie i wesprzeć naturalną regenerację.',
  ),
  array(
    'questioon' => 'Ile czasu do pierwszych efektów?',
    'answer'    => 'Większość użytkowników odczuwa mniej nocnego mrowienia w ciągu <strong>1 – 2 tygodni</strong>. Wyraźniejsza zmiana w sile chwytu zwykle przychodzi około czwartego tygodnia. Zalecamy regularne, codzienne używanie przez co najmniej osiem tygodni.',
  ),
  array(
    'questioon' => 'Czy można używać codziennie?',
    'answer'    => 'Tak. Urządzenie jest przeznaczone do <strong>codziennych sesji po 15 minut</strong>. Światło przy tych dawkach nie nagrzewa tkanki. Urządzenie samo wyłącza się na koniec sesji.',
  ),
  array(
    'questioon' => 'Czy działa na obie ręce?',
    'answer'    => 'Tak, opaska pasuje <strong>i na lewą, i na prawą rękę</strong>. Jeśli obie ręce są zajęte, zrób dwie kolejne sesje po 15 minut albo wybierz zestaw z dwoma urządzeniami.',
  ),
  array(
    'questioon' => 'Na jakie rozmiary dłoni pasuje?',
    'answer'    => 'Elastyczna opaska z regulowanym paskiem pasuje na <strong>większość rozmiarów dłoni dorosłego</strong>, także te większe. Otwór na kciuk trzyma urządzenie na miejscu przez całą sesję.',
  ),
  array(
    'questioon' => 'Co jest w zestawie?',
    'answer'    => '1× opaska NORIKS RED, <strong>1× kabel USB-C do ładowania</strong> i instrukcja z zalecanym protokołem terapii.',
  ),
  array(
    'questioon' => 'Jak długo trzyma bateria?',
    'answer'    => 'Jedno ładowanie wystarcza na <strong>do 4 zabiegów</strong>. Urządzenie ładuje się przez kabel USB-C, więc naładujesz je z ładowarki do telefonu albo z laptopa.',
  ),
  array(
    'questioon' => 'Czy zastępuje lekarza?',
    'answer'    => 'Nie. NORIKS RED to urządzenie do użytku domowego i <strong>nie zastępuje badania lekarskiego</strong> ani zaleconej terapii. Przy utrzymujących się lub silnych dolegliwościach zgłoś się do lekarza.',
  ),
  array(
    'questioon' => 'Czy mogę je zwrócić?',
    'answer'    => 'Tak, masz <strong>30 dni</strong> na zwrot pieniędzy albo wymianę. Wystarczy e-mail, bez formularzy.',
  ),
);

$is_kneeheat = ( function_exists('noriks_is_type') && noriks_is_type('kneeheat') );
$kneeheat_faq = array(
  array(
    'questioon' => 'Jak właściwie działa urządzenie?',
    'answer'    => 'Ciepło do <strong>42 °C</strong> rozszerza naczynia krwionośne i ułatwia dopływ krwi do głębszych tkanek. Rytmiczna kompresja powietrzna wypycha nagromadzony płyn i przywraca świeżą krew, a wibracje <strong>60 Hz</strong> rozluźniają sztywność wokół stawu. Wszystkie trzy terapie działają jednocześnie.',
  ),
  array(
    'questioon' => 'Na jakie dolegliwości jest przeznaczony?',
    'answer'    => 'Na przewlekłe, stopniowo narastające dolegliwości — sztywne, bolące lub obrzęknięte kolano, które pojawia się z wiekiem i obciążeniem. Przy świeżym urazie, niedawnej operacji lub zaburzeniach krążenia najpierw skonsultuj się z lekarzem.',
  ),
  array(
    'questioon' => 'Ile trwa jedna sesja?',
    'answer'    => '<strong>12 minut.</strong> Urządzenie uruchamia się jednym przyciskiem i samo wyłącza się na koniec sesji.',
  ),
  array(
    'questioon' => 'Kiedy poczuję różnicę?',
    'answer'    => 'Wiele osób czuje, że kolano jest luźniejsze już po pierwszej sesji. Wyraźniejsza zmiana przychodzi zwykle po <strong>7–14 dniach</strong> codziennego stosowania.',
  ),
  array(
    'questioon' => 'Czy mogę go używać na oba kolana?',
    'answer'    => 'Tak. Opaska pasuje na lewą i prawą nogę — jeśli dokuczają obie, uruchom sesję na każdej.',
  ),
  array(
    'questioon' => 'Czym różni się od urządzenia TENS lub termoforu?',
    'answer'    => 'TENS maskuje sygnał bólu, a termofor ogrzewa tylko powierzchnię i stygnie po kilku minutach. KneeHeat łączy długotrwałe ciepło, kompresję i wibracje, aby działać na głębsze tkanki.',
  ),
  array(
    'questioon' => 'Czy trzeba go ładować?',
    'answer'    => 'Tak, urządzenie jest bezprzewodowe i ładuje się dołączonym kablem USB-C. Jedno ładowanie wystarcza na kilka sesji.',
  ),
  array(
    'questioon' => 'Czy pasuje na każdy rozmiar nogi?',
    'answer'    => 'Paski są regulowane, a w zestawie jest też pasek przedłużający dla większych obwodów nogi.',
  ),
);

$is_winecooler = ( function_exists('noriks_is_type') && noriks_is_type('winecooler') );
$winecooler_faq = array(
  array('questioon' => 'Jak działa oferta na kilka sztuk?',
    'answer'    => 'Po prostu wybierz ofertę <strong>1x szt.</strong>, <strong>2x szt.</strong> lub <strong>3x szt.</strong> — do koszyka trafi wybrana liczba schładzaczy do wina, a rabat naliczy się automatycznie.'),
  array('questioon' => 'Jakie metody płatności mogę wybrać?',
    'answer'    => 'U nas zapłacisz przez Apple Pay, Google Pay, Mastercard i Visa.'),
  array('questioon' => 'Jak to działa?',
    'answer'    => 'Włóż pręt chłodzący do zamrażarki na co najmniej 1 godzinę. Schłodzony pręt wsuń do butelki wina. Upij łyk, żeby zrobić trochę miejsca, i ciesz się idealnie schłodzonym winem przy każdym nalaniu.'),
  array('questioon' => 'Informacje o dostawie',
    'answer'    => 'Darmowa dostawa przy zamówieniach powyżej 300 zł. Czas dostawy wynosi 5–12 dni roboczych od daty wysyłki.'),
  array('questioon' => 'Zasady zwrotu',
    'answer'    => 'Prawo do zwrotu w ciągu 30 dni. Jeśli nie jesteś w pełni zadowolony z zakupu, skontaktuj się z nami w ciągu 30 dni od otrzymania zamówienia, a chętnie pomożemy w zwrocie towaru lub pieniędzy.'),
);

// NORIKS MamaBelt: pogosta vprasanja (kot HR auto_reviews/FAQ_HR_mamabelt.php).
$is_mamabelt = ( function_exists('noriks_is_type') && noriks_is_type('mamabelt') );
$mamabelt_faq = array(
  array('questioon' => 'Jak zamontować adapter?',
    'answer'    => 'W czterech krokach: przeciągnij pasek adaptera między siedziskiem a oparciem, poprowadź go pod siedziskiem (tak, aby nie był skręcony), koniec przełóż przez górny i dolny otwór klamry i pociągnij w dół, aby adapter mocno się trzymał.'),
  array('questioon' => 'Jak potem zapinać pas?',
    'answer'    => 'Tak jak zwykle – tylko dolną część pasa bezpieczeństwa przed zapięciem przełóż przez haczyk adaptera. Dzięki temu dolna część pasa pozostaje nisko, na udach.'),
  array('questioon' => 'Czy poluzuje się na siedzeniu?',
    'answer'    => 'Pasek adaptera ma regulowaną długość i po naciągnięciu mocno trzyma. Wewnętrzna warstwa adaptera jest wykonana ze stali, a zewnętrzna z gumy termoplastycznej.'),
  array('questioon' => 'Czy będzie pasować do mojego samochodu?',
    'answer'    => 'Adapter zakłada się na siedzenie, a długość paska można regulować, dlatego pasuje do większości standardowych foteli samochodowych.'),
  array('questioon' => 'Czy mogę go używać także po ciąży?',
    'answer'    => 'Tak. Choć został zaprojektowany z myślą o ciąży, sprawdzi się u każdego, komu przeszkadza dolna część pasa na brzuchu.'),
  array('questioon' => 'Jakie kolory są dostępne?',
    'answer'    => 'Czarny i różowy.'),
  array('questioon' => 'Czy jest rabat przy zakupie kilku sztuk?',
    'answer'    => 'Tak – przy zakupie 2 lub 3 sztuk cena za sztukę jest niższa. Oferty znajdziesz nad przyciskiem zamówienia.'),
  array('questioon' => 'Co, jeśli nie będzie mi odpowiadać?',
    'answer'    => 'Masz 30 dni na zwrot pieniędzy. Dostawa jest darmowa przy zamówieniach powyżej 300 zł, a płacisz za pobraniem przy odbiorze paczki.'),
);

$faq_pick = function( $title, $list ) use ( $is_p6_tank, $p6_tank_faq, $is_p6_utilitypants, $p6_utilitypants_faq, $is_p6_puretitan, $p6_puretitan_faq, $is_p6_gordura, $p6_gordura_faq, $is_p6_leash, $p6_leash_faq, $is_p6_grandpa, $p6_grandpa_faq, $is_p6_straw, $p6_straw_faq, $is_p6_kneesleeve, $p6_kneesleeve_faq, $is_shapeshorts, $shapeshorts_faq, $is_shiftclog, $shiftclog_faq, $is_mamabelt, $mamabelt_faq, $is_winecooler, $winecooler_faq, $is_slim, $slim_faq, $is_tradesman, $tradesman_faq, $is_slabproof, $slabproof_faq, $is_bowl, $bowl_faq, $is_snug, $snug_faq, $is_kompwom, $kompwom_faq, $is_pal, $pal_faq, $is_red, $red_faq, $is_kneeheat, $kneeheat_faq, $is_hyd_faq, $hyd_faq, $is_cloud_faq, $cloud_faq, $is_cloath_faq, $cloath_faq, $is_controlpro_faq, $controlpro_faq, $is_ortopas_faq, $ortopas_faq, $is_bunion_faq, $bunion_faq, $is_fisiorest_faq, $fisiorest_faq, $is_norikshers_faq, $norikshers_faq, $is_leakboxers_faq, $leakboxers_faq, $is_kompmajice_faq, $kompmajice_faq, $is_kidsnest_faq, $kidsnest_faq, $is_jastuk_faq, $jastuk_faq, $is_kneefix_faq, $kneefix_faq ) {
  $is_info = ( stripos( (string) $title, 'produk' ) !== false );
  if ( $is_snug && $is_info ) { return $snug_faq; }
  if ( $is_kompwom && $is_info ) { return $kompwom_faq; }
  if ( $is_p6_tank && $is_info ) { return $p6_tank_faq; }
  if ( $is_p6_utilitypants && $is_info ) { return $p6_utilitypants_faq; }
  if ( $is_p6_puretitan && $is_info ) { return $p6_puretitan_faq; }
  if ( $is_p6_gordura && $is_info ) { return $p6_gordura_faq; }
  if ( $is_p6_leash && $is_info ) { return $p6_leash_faq; }
  if ( $is_p6_grandpa && $is_info ) { return $p6_grandpa_faq; }
  if ( $is_p6_straw && $is_info ) { return $p6_straw_faq; }
  if ( $is_p6_kneesleeve && $is_info ) { return $p6_kneesleeve_faq; }
  if ( $is_shapeshorts && $is_info ) { return $shapeshorts_faq; }
  if ( $is_shiftclog && $is_info ) { return $shiftclog_faq; }
  if ( $is_tradesman && $is_info ) { return $tradesman_faq; }
  if ( $is_slim && $is_info ) { return $slim_faq; }
  if ( $is_slabproof && $is_info ) { return $slabproof_faq; }
  if ( $is_bowl && $is_info ) { return $bowl_faq; }
  if ( $is_mamabelt && $is_info ) { return $mamabelt_faq; }
  if ( $is_winecooler && $is_info ) { return $winecooler_faq; }
  if ( $is_pal && $is_info ) { return $pal_faq; }
  if ( $is_red && $is_info ) { return $red_faq; }
  if ( $is_kneeheat && $is_info ) { return $kneeheat_faq; }
  if ( $is_hyd_faq && $is_info ) { return $hyd_faq; }
  if ( $is_cloud_faq && $is_info ) { return $cloud_faq; }
  if ( $is_cloath_faq && $is_info ) { return $cloath_faq; }
  if ( $is_kneefix_faq && $is_info )    { return $kneefix_faq; }
  if ( $is_controlpro_faq && $is_info ) { return $controlpro_faq; }
  if ( $is_kidsnest_faq && $is_info ) { return $kidsnest_faq; }
  if ( $is_jastuk_faq && $is_info ) { return $jastuk_faq; }
  if ( $is_leakboxers_faq && $is_info ) { return $leakboxers_faq; }
  if ( $is_kompmajice_faq && $is_info ) { return $kompmajice_faq; }
  if ( $is_norikshers_faq && $is_info ) { return $norikshers_faq; }
  if ( $is_fisiorest_faq && $is_info ) { return $fisiorest_faq; }
  if ( $is_bunion_faq && $is_info )    { return $bunion_faq; }
  if ( $is_ortopas_faq && $is_info )   { return $ortopas_faq; }
  return $list;
};
?>





<section class="faq-section">
  <h2>Często zadawane pytania</h2>
  

   <!-- first faq container --> 
      <div class="faq-container">
         <h4 style="text-align:left; font-size: 1rem;
            font-weight: 700;
            color: #222223;
            margin-bottom: 10px; "><?php echo get_field('faq_title_1', 'option'); ?></h4>
            <?php
              $faq_list = $faq_pick( get_field('faq_title_1', 'option'), $faq_list );
              if( $faq_list && is_array($faq_list) ):
                      foreach( $faq_list as $faq_item ):
              ?>
                    <div class="faq-item">
                      <button class="faq-question">
                         <?php echo function_exists('noriks_no_free_exchange') ? noriks_no_free_exchange( $faq_item["questioon"] ) : $faq_item["questioon"]; ?>
                        <span class="arrow">&#9660;</span>
                      </button>
                      <div class="faq-answer">
                        <p>  <?php echo $faq_item["answer"]; ?></p>
                      </div>
                    </div>
          <?php endforeach;
            endif;
            ?>
      </div>
    <!-- first faq container --> 
  
     <!-- 2 faq container --> 
      <div class="faq-container">
          <br/>
         <h4 style="text-align:left; font-size: 1rem;
            font-weight: 700;
            color: #001e36;
            margin-bottom: 10px; "><?php echo get_field('faq_title_2', 'option'); ?></h4>
            <?php
              $faq_list2 = $faq_pick( get_field('faq_title_2', 'option'), $faq_list2 );
              if( $faq_list2 && is_array($faq_list2) ):
                      foreach( $faq_list2 as $faq_item ):
              ?>
                    <div class="faq-item">
                      <button class="faq-question">
                         <?php echo function_exists('noriks_no_free_exchange') ? noriks_no_free_exchange( $faq_item["questioon"] ) : $faq_item["questioon"]; ?>
                        <span class="arrow">&#9660;</span>
                      </button>
                      <div class="faq-answer">
                        <p>  <?php echo $faq_item["answer"]; ?></p>
                      </div>
                    </div>
          <?php endforeach;
            endif;
            ?>
      </div>
        <!-- 2 faq container --> 
  
     <!-- 3 faq container --> 
      <div class="faq-container">
          <br/>
         <h4 style="text-align:left; font-size: 1rem;
            font-weight: 700;
            color: #001e36;
            margin-bottom: 10px; "><?php echo get_field('faq_title_3', 'option'); ?></h4>
            <?php
              $faq_list3 = $faq_pick( get_field('faq_title_3', 'option'), $faq_list3 );
              if( $faq_list3 && is_array($faq_list3) ):
                      foreach( $faq_list3 as $faq_item ):
              ?>
                    <div class="faq-item">
                      <button class="faq-question">
                         <?php echo function_exists('noriks_no_free_exchange') ? noriks_no_free_exchange( $faq_item["questioon"] ) : $faq_item["questioon"]; ?>
                        <span class="arrow">&#9660;</span>
                      </button>
                      <div class="faq-answer">
                        <p>  <?php echo $faq_item["answer"]; ?></p>
                      </div>
                    </div>
          <?php endforeach;
            endif;
            ?>
      </div>
  <!-- 3 faq container --> 
  
</section>

<script>
  document.querySelectorAll('.faq-question').forEach(button => {
    button.addEventListener('click', () => {
      const faqAnswer = button.nextElementSibling;
      const arrow = button.querySelector('.arrow');

      if (faqAnswer.style.maxHeight) {
        faqAnswer.style.maxHeight = null;
        arrow.style.transform = 'rotate(0deg)';
      } else {
        document.querySelectorAll('.faq-answer').forEach(item => {
          item.style.maxHeight = null;
        });
        document.querySelectorAll('.arrow').forEach(item => {
          item.style.transform = 'rotate(0deg)';
        });
        faqAnswer.style.maxHeight = faqAnswer.scrollHeight + 'px';
        arrow.style.transform = 'rotate(180deg)';
      }
    });
  });
</script>
		


