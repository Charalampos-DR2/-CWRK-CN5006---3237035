# Δημοτική Βιβλιοθήκη - Α Μέρος - ΧΑΡΆΛΑΜΠΟΣ ΔΡΌΣΟΣ - 3237035

Δομή του παραδοτέου:

code/ - ο κώδικας της εφαρμογής (χρήση HTML/CSS/JS + PHP)
database/municipal_library.sql - export της βάσης (σχήμα + αρχικά δεδομένα)
report/Documentarion_PART_A.docx - η έκθεση του Α Μέρους (μαζί με το διάγραμμα ER)

# Εγκατάσταση (XAMPP)

1. Ανοίξτε το XAMPP και ενεργοποιήστε (μέσω των Actions) τα Modules Apache και MySQL.
2. Αντιγράψτε τον φάκελο code/ στο htdocs/library/ (δημιουργήστε τον φάκελο /library μέσα στο htdocs).
3. Στο PhpMyAdmin (http://localhost/phpmyadmin/) κάντε Import το database/municipal_library.sql (δημιουργεί τη βάση municipal_library).
4. (Αν χρειάζεται, αλλάξτε τα στοιχεία σύνδεσης στο code/includes/config.php).
5. Ανοίξτε http://localhost/library/code/.

Απαιτήσεις: PHP 7.4+ και MySQL 5.7+. Για τον χάρτη και τις γραμματοσειρές απαιτείται σύνδεση στο WIFI.


# Κωδικοί εγγραφής

> Μέλος: MEMB2026
> Βιβλιοθηκονόμος: LIBR2026

Στη βάση αποθηκεύονται μόνο τα hashes τους (πίνακας roles).


# Έλεγχος λειτουργιών (Αν χρειάζεται)

1. Εγγραφή ενός μέλους και ενός βιβλιοθηκονόμου register.php και σύνδεση login.php.
2. Το dashboard δείχνει διαφορετικό μενού ανά ρόλο.
3. Ως μέλος, ανοίξτε χειροκίνητα librarian/books.php το οποίο εμφανίζει το "Forbidden Action" (και αντίστροφα).
4. Χωρίς σύνδεση το dashboard.php ανακατευθύνει στη σύνδεση.
5. Η αποσύνδεση καταστρέφει το session και επιστρέφει στην αρχική (ανακατεύθυνση).
