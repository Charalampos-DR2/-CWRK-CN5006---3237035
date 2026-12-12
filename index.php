<?php
require_once __DIR__ . '/includes/layout.php';

// ΣΥΝΤΕΤΑΓΜΕΝΕΣ ΓΙΑ ΤΗΝ ΑΚΡΙΒΗ ΤΟΠΟΘΕΣΙΑ ΤΗΣ ΔΗΜΟΤΙΚΗΣ ΒΙΒΛΙΟΘΗΚΗΣ //
$lat = 37.97055547093248;
$lng = 23.61997350020109;

$img = e(base_url()) . 'assets/img/';

// ΕΙΣΑΓΩΓΗ ΧΑΡΤΗ LEAFLET ΣΤΗΝ ΚΥΡΙΑ ΣΕΛΙΔΑ //
public_header('Αρχική', ['https://unpkg.com/leaflet@1.9.4/dist/leaflet.css']); 
?>

<!-- ΑΡΧΗ ΤΗΣ HTML5 ΜΑΖΙ ΜΕ CSS ΓΙΑ ΤΟ ΟΠΤΙΚΟ ΚΟΜΜΑΤΙ ΤΗΣ ΚΥΡΙΑΣ ΕΙΣΑΓΩΓΙΚΗΣ ΣΕΛΙΔΑΣ -->
<section class="hero">
    <div class="hero-text">

        <h1>Η βιβλιοθήκη της γειτονιάς σας</h1>

        <p class="lead">Δανειστείτε βιβλία, κρατήστε τον επόμενο τίτλο που θέλετε να διαβάσετε και ανακαλύψτε τον χώρο ανάγνωσης της πόλης.</p>
        
        <p class="hero-actions">
            <a class="btn" href="register.php">Εγγραφή</a>
            <a class="btn btn-outline" href="login.php">Σύνδεση</a>
        </p>

    </div>

     <!-- ΑΡΧΗ ΚΑΡΤΑΣ (card) ΜΕ ΤΙΣ ΒΑΣΙΚΕΣ ΠΛΗΟΡΟΦΟΡΙΕΣ ΤΗΣ ΒΙΒΛΙΟΘΗΚΗΣ -->
    <aside class="catalog-card" aria-label="Ώρες λειτουργίας">
        <h2>Ώρες λειτουργίας</h2> <br>
        <dl>
            <dt>=> Δευτέρα – Παρασκευή</dt><dd>08:45 – 20:45</dd><br>
            <dt>=> Σάββατο + Κυριακή </dt><dd>10:00 – 14:00</dd>
        </dl>
        <p>Διευ: Μαρασλή 18, Κερατσίνι 187 58<br>Tηλ: 210 222 2222<br>E-mail: info@dimotiki-vivliothiki.com</p>
    </aside>
    <!-- ΤΕΛΟΣ ΚΑΡΤΑΣ -->
</section>

<img class="shelf-band" src="<?= $img ?>hero-shelves.webp"alt="Ράφια γεμάτα βιβλία" width="1200" height="200">

<section id="about" class="section">
    <h2>Για τη βιβλιοθήκη</h2>
    <div class="prose">
        <p>Η Δημοτική Βιβλιοθήκη λειτουργεί ως ανοιχτός χώρος μάθησης και συνάντησης για όλους τους κατοίκους της περιοχής μας. Ο κατάλογός της περιλαμβάνει λογοτεχνία, επιστημονικά βιβλία, παιδικά αναγνώσματα και εγχειρίδια, με κάθε τίτλο να καταγράφεται ανά αντίτυπο.</p>
        <p>Τα μέλη μπορούν να δανείζονται βιβλία και να κρατούν όσα είναι διαθέσιμα, ενώ οι βιβλιοθηκονόμοι διαχειρίζονται τον κατάλογο, τις κρατήσεις και τους δανεισμούς μέσα από τον πίνακα ελέγχου της εφαρμογής διαδικτυακά ή δια-ζώσης.</p>
    </div>
</section>

<!-- ΕΜΦΑΝΙΣΗ ΒΑΣΙΚΩΝ ΠΛΗΡΟΦΟΡΙΩΝ ΜΕ ΕΙΚΟΝΕΣ .WEBP ΓΙΑ ΚΑΛΑΙΣΘΗΤΗ ΕΜΦΑΝΙΣΗ -->
<section class="section">
    <h2>Οι χώροι μας</h2>
    <div class="gallery">
        
        <!-- ΕΤΙΚΕΤΑ <figure> ΚΑΙ <figcaption> ΟΜΑΔΟΠΟΙΕΙ ΤΙΣ ΕΙΚΟΝΕΣ ΚΑΙ ΤΟ ΠΕΡΙΕΧΟΜΕΝΟ ΚΑΙ ΠΡΟΣΘΕΤΕΙ ΤΙΣ ΛΕΖΑΝΤΕΣ ΠΟΥ ΠΕΡΙΓΡΑΦΟΥΝ ΤΙΣ ΕΙΚΟΝΕΣ -->
        <figure>

            <img src="<?= $img ?>reading-room.webp" alt="Το αναγνωστήριο με ράφια και βιβλία" width="800" height="500">
            <figcaption><strong class="str">Αναγνωστήριο</strong><p style="margin: 0 auto; max-width: fit-content; text-align: center;">Ήσυχος χώρος μελέτης με πρόσβαση σε όλο τον κατάλογο.</p></figcaption>

        </figure>
        <figure>

            <img src="<?= $img ?>children.webp" alt="Το παιδικό τμήμα με χαμηλά ράφια" width="800" height="500">
            <figcaption><strong class="str">Παιδικό τμήμα</strong><p style="margin: 0 auto; max-width: fit-content; text-align: center;">Χαμηλά ράφια και εικονογραφημένα βιβλία για μικρούς αναγνώστες.</p></figcaption>

        </figure>
        <figure>

            <img src="<?= $img ?>archive.webp" alt="Το αρχείο με παλαιότερες εκδόσεις" width="800" height="500">
            <figcaption><strong class="str">Αρχείο</strong><p style="margin: 0 auto; max-width: fit-content; text-align: center;">Παλαιότερες και σπάνιες εκδόσεις, διαθέσιμες κατόπιν συνεννόησης.</p></figcaption>

        </figure>

    </div>
</section>

<!-- ΠΕΔΙΟ ΓΙΑ ΤΗΝ ΕΚΤΥΠΩΣΗ ΤΟΥ ΧΑΡΤΗ ΣΤΗ ΣΕΛΙΔΑ -->
<section id="map" class="section">

    <h2>Πώς θα μας βρείτε</h2>

    <p class="muted">Μαρασλή 18, Κερατσίνι 187 58</p>

    <div id="library-map" data-lat="<?= $lat?>" data-lng="<?= $lng?>" data-title="Δημοτική Βιβλιοθήκη" role="region" aria-label="Χάρτης με τη τοποθεσίατης βιβλιοθήκης"></div>
</section>

<!-- ΤΟ FOOTER ΤΗΣ ΣΕΛΙΔΑΣ ΜΑΖΙ ΜΕ ΤΟΝ ΧΑΡΤΗ LEAFLET -->
<?php
public_footer([
    'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js',
    base_url().'assets/js/map.js',
]);