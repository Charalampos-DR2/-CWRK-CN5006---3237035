<?php

// ΕΙΣΑΓΩΓΗ ΤΟΥ ΕΞΩΤ. ΑΡΧΕΙΟΥ config.php //
require_once __DIR__ . '/config.php';

// ΔΗΜΙΟΥΡΓΙΑ ΣΥΝΑΡΤΗΣΗΣ ΜΕ ΕΠΙΣΤΡΟΦΗ ΤΥΠΟΥ PDO (ΣΥΝΔΕΣΗ ΜΙΑ ΦΟΡΑ ΑΝΑ ΑΙΤΗΜΑ) //
// ΕΞΗΓΗΣΗ: PDO ΜΕΤΑΦΡΑΖΕΑΙ ΩΣ (PHP DATA OBJECTS) ΚΑΙ ΧΡΗΣΙΜΟΠΟΙΕΙΤΑΙ ΓΙΑ ΕΠΙΚΟΙΝΩΝΙΑ ΤΗΣ PHP ΚΑΙ ΤΗΣ ΒΔ ΤΗΣ ΒΙΒΛΙΟΘΗΚΗΣ //
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        // ΑΝΤΙΚΕΙΜΕΝΟ ΣΥΝΔΕΣΗΣ ΜΕ ΤΗΝ ΒΑΣΗ ΔΕΔΟΜΕΝΩΝ ΠΟΥ ΔΗΜΙΟΥΡΓΗΘΗΚΕ //
        $dsn = 'mysql:host='. DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;


        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // EXCEPTION ΓΙΑ ΤΥΧΟΝ ΣΦΑΛΜΑΤΑ ΠΟΥ ΠΡΟΚΥΠΤΟΥΝ //
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // ΤΡΟΠΟΣ ΕΠΙΣΤΡΟΦΗΣ ΑΠΟΤΕΛΕΣΜΑΤΩΝ ΜΕΣΩ ΣΥΣΧΕΤΙΣΜΕΝΩΝ ΠΙΝΑΚΩΝ //
            PDO::ATTR_EMULATE_PREPARES => false,]); // ΑΠΕΝΕΡΓΟΠΟΙΗΣΗ ΤΩΝ EMULATED PREPARED STATEMENTS (ΥΠΟΣΤΗΡΙΞΗ ΚΑΙ ΠΡΟΣΤΑΣΙΑ ΓΙΑ ΦΟΡΤΩΣΗ ΔΕΔΟΜΕΝΩΝ ΜΕΣΩ SQL) //
    }
    // ΕΠΙΣΤΡΟΦΗ ΑΝΤΙΚΕΙΜΕΝΟΥ ΣΥΝΔΕΣΗΣ ΜΕ ΤΗΝ ΒΔ //
    return $pdo;
}
