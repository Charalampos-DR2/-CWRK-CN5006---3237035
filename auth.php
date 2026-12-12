<?php
// ΕΙΣΑΓΩΓΗ ΕΞΩΤ. ΑΡΧΕΙΩΝ ΓΙΑ ΤΗΝ ΟΜΑΛΗ ΥΛΟΠΟΙΗΣΗ //
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

// ΣΗΜΑΝΤΙΚΟ <!> ΧΡΗΣΗ ΤΩΝ COOKIES ΓΙΑ ΑΠΟΘΗΚΕΥΣΗ ΣΤΟΙΧΕΙΩΝ ΤΟΥ ΧΡΗΣΤΗ ΣΤΟ ΣΥΣΤΗΜΑ ΜΕ ΑΣΦΑΛΕΙΑ ΜΕΣΩ HTTPS (ΞΕΚΙΝΑΕΙ ΚΑΙΝΟΥΡΓΙΟ SESSION ΕΑΝ ΔΕΝ ΥΠΑΡΧΕΙ ΗΔΗ) //
if (session_status() ===PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

// ΣΥΝΑΡΤΗΣΗ ΓΙΑ ΑΣΦΑΛΗΣ ΕΚΤΥΠΩΣΗ ΚΕΙΜΕΝΟΥ ΜΕ ΧΡΗΣΗ HTML (XSS) //

function e($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES,'UTF-8');
}

// ΒΑΣΙΚΗ ΔΙΑΔΡΟΜΗ (URL) ΤΗΣ ΣΥΝΟΛΙΚΗΣ ΕΦΑΡΜΟΓΗΣ (λειτουργει και μεσα στους φακελους member και librarian) //
function base_url(): string {
    $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    $dir = preg_replace('#/(member|librarian)$#', '', $dir);

    return rtrim($dir, '/') .'/';
}

// ΣΥΝΑΡΤΗΣΗ ΓΙΑ ΑΝΑΚΑΤΕΥΘΥΝΣΗ ΜΕΣΩ ΤΟΥ URL //
function redirect(string $url): void {
    header('Location: ' .$url);
    exit;
}

// ΣΥΝΑΡΤΗΣΗ ΓΙΑ ΕΛΕΓΧΟ ΓΙΑ ΤΟ ΕΑΝ Ο ΧΡΗΣΤΗΣ ΕΙΝΑΙ ΣΩΣΤΑ ΣΥΝΔΕΔΕΜΕΝΟΣ //
function is_logged_in(): bool {
    return isset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['role_id']);
}

// ΣΥΝΑΡΤΗΣΗ ΓΙΑ ΕΠΙΣΤΡΟΦΗ ΡΟΛΟΥ ΧΡΗΣΤΗ //
function role_label(int $roleId): string {
    return $roleId === ROLE_LIBRARIAN ? 'Βιβλιοθηκονόμος' : 'Μέλος';
}



// ------ ΕΛΕΓΧΟΣ ΠΡΟΣΒΑΣΗΣ (RBAC) + ΑΣΦΑΛΕΙΑΣ ------ //

// ΣΥΝΑΡΤΗΣΗ ΠΟΥ ΕΛΕΓΧΕΙ: ΕΑΝ ΔΕΝ ΥΠΑΡΧΕΙ ΕΝΕΡΓΟ SESSION, ΤΟΤΕ ΓΙΝΕΤΑΙ ΑΝΑΚΑΤΕΥΘΥΝΣΗ ΣΤΗ ΣΕΛΙΔΑ ΣΥΝΔΕΣΗΣ //
function require_login(): void {
    if (!is_logged_in()) {
        redirect(base_url() . 'login.php');
    }
}

// ΥΛΟΠΟΙΗΣΗ ΣΥΝΑΡΤΗΣΗΣ ΓΙΑ ΕΙΣΟΔΟ ΜΟΝΟ ΓΙΑ ΤΟΝ ΣΥΓΚΕΚΡΙΜΕΝΟ ΡΟΛΟ ΠΟΥ ΤΑΙΡΙΑΖΕΙ, ΑΛΛΙΩΣ ΕΜΦΑΝΙΖΕΤΑΙ ΤΟ ΜΗΝΥΜΑ "Forbidden Action" //
function require_role(int$roleId):void {
    require_login();

    if ((int) $_SESSION['role_id'] !== $roleId) {
        forbidden();
    }

}

// ΣΥΝΑΡΤΗΣΗ ΓΙΑ ΕΜΦΆΝΙΣΗ ΜΗΝΥΜΑΤΟΣ ΣΦΑΛΜΑΤΟΣ ΓΙΑ ΠΑΡΑΒΙΑΣΗ ΔΙΚΑΙΩΜΑΤΩΝ ΤΟΥ ΡΟΛΟΥ (ΙΣΧΥΕΙ ΚΑΙ ΓΙΑ ΤΟΥΣ ΔΥΟ ΡΟΛΟΥΣ) //
function forbidden(): void {
    require_once __DIR__ . '/layout.php';
    // RESPONSE_CODE (4__) ΔΗΛΑΔΗ ΟΤΙ ΑΠΟΡΡΙΦΘΗΚΕ ΤΟ ΑΙΤΗΜΑ ΤΟΥ ΧΡΗΣΤΗ ΝΑ ΕΙΣΕΛΘΕΙ ΣΤΗΝ ΣΕΛΙΔΑ (με εμφανιση καταλληλου μηνυματος) //
    http_response_code(403);
    dashboard_header('Forbidden Action');

    echo '<h1>[!!!] Forbidden Action [!!!]</h1>';
    echo '<p>Δεν έχετε δικαίωμα πρόσβασης σε αυτή τη σελίδα (Ο ρόλος σας δεν ταιριάζει με την σελίδα που θέλετε να εισέλθετε).</p>';
    echo '<p><a class="btn"href="' . e(base_url()) . 'dashboard.php">Επιστροφή στον πίνακα ελέγχου</a></p>';

    dashboard_footer(); 
    exit;
}