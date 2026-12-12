<!--ΑΡΧΗ ΤΟΥ ΑΡΧΕΙΟΥ ΕΓΓΡΑΦΗ ΓΙΑ ΤΗΝ ΦΟΡΜΑ ΕΓΓΡΑΦΗΣ ΓΙΑ ΤΟΥΣ ΝΕΟΥΣ ΜΑΣ ΧΡΗΣΤΕΣ ΚΑΙ ΤΟ BACKEND ΚΟΜΜΑΤΙ ΤΟΥ -->

<?php
require_once __DIR__ . '/includes/layout.php';

// ΕΝΑ IF ΣΤΟ ΟΠΟΙΟ ΕΛΕΓΧΕΙ ΓΙΑ ΤΟ ΕΑΝ Ο ΧΡΗΣΤΗΣ ΕΙΝΑΙ ΗΔΗ ΣΥΝΔΕΔΕΜΕΝΟΣ ΓΙΝΕΤΑΙ ΑΝΑΚΑΤΕΥΘΥΝΣΗ ΣΤΗΝ ΣΕΛΙΔΑ ΤΟΥ ΡΟΛΟΥ ΤΟΥ //

if (is_logged_in()) {
redirect(base_url() . 'dashboard.php');
}

// ΔΗΛΩΣΗ ΜΕΤΑΒΛΗΤΩΝ ΓΙΑ ΤΙΣ ΕΠΙΠΛΟΚΕΣ ΚΑΙ ΓΙΑ ΠΑΛΙΕΣ ΠΛΗΡ. //
$errors    = [];
$formError = '';
$old       = ['username' => '', 'email' => '', 'role_id' => ''];

// ΕΝΑ ΜΕΓΑΛΟ IF ΠΟΥΣΤΟ ΕΣΩΤΕΡΙΚΟ ΤΟΥ ΠΕΡΙΕΧΕΙ ΟΛΟΥΣ ΤΟΥΣ ΑΠΑΡΑΙΤΗΤΟΥΣ ΕΛΕΓΧΟΥΣ ΕΓΚ. ΓΙΑ ΜΙΑ ΕΠΙΤΥΧΗΣ ΕΓΓΡΑΦΗ //
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

// ΔΗΛΩΣΗ ΑΠΑΡΑΙΤΗΤΩΝ ΜΕΤΑΒΛΗΤΩΝ ΚΑΙ Η ΕΠΕΞΕΡΓΑΣΙΑ ΤΟΥΣ ΣΤΗΝ ΑΡΧΙΚΗ ΚΑΤΑΣΤΑΣΗ ΓΙΑ ΝΑ ΕΙΝΑΙ ΕΤΟΙΜΟΙ ΓΙΑ ΕΛΕΓΧΟ //
        $username = trim((string) ($_POST['username'] ?? ''));
        $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');
        $roleId = (int) ($_POST['role_id'] ?? 0);
        $code = trim((string) ($_POST['reg_code'] ?? ''));
        $old = ['username' => $username,'email' => $email, 'role_id' => (string) $roleId];

        // ΕΛΕΓΧΟΙ ΕΓΚ. ΓΙΑ ΤΟ BACKEND ΚΟΜΜΑΤΙ //
        if (!preg_match('/^[\p{L}\p{N}_.-]{3,30}$/u', $username)) {
        $errors['username'] = 'Το username πρέπει να έχει 3–30 χαρακτήρες και να περιέχει μόνο γράμματα, αριθμούς, τελεία, παύλα ή κάτω παύλα.';
        }

        if (mb_strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] ='Εισάγετε έγκυρο email.';
        }

        if (strlen($password) < 8) {
        $errors['password'] = 'Ο κωδικός πρέπει να έχει τουλάχιστον 8 χαρακτήρες.';

        } elseif (strlen($password) > 72) {
        $errors['password'] = 'Ο κωδικός είναι πολύ μεγάλος (έως 72 byte).';

        } elseif (!preg_match('/\p{L}/u', $password) || !preg_match('/\d/', $password)) {
        $errors['password'] = 'Ο κωδικός πρέπει να περιέχει τουλάχιστον ένα γράμμα και έναν αριθμό.';
        }


        // ΥΠΟΧΡΕΩΤΙΚΗ ΔΗΛΩΣΗ ΕΠΙΛΟΓΗΣ ΑΠΟ ΤΟΝ ΧΡΗΣΤΗ ΤΟΥΣ ΣΥΓΚΕΚΡΙΜΕΝΟΥΣ ΡΟΛΟΥΣ ΠΟΥ ΥΠΑΡΧΟΥΝ ΣΤΗΝ ΒΙΛΒΙΟΘΗΚΗ //
        if (!in_array($roleId, [ROLE_MEMBER, ROLE_LIBRARIAN], true)) {
        $errors['role_id'] = 'Επιλέξτε ρόλο.';
        }


        // ΥΠΟΧΡΕΩΤΙΚΗ ΔΗΛΩΣΗ ΚΩΔΙΚΟΥ ΕΓΓΡΑΦΗΣ ΠΟΥ ΠΑΡΕΧΕΤΑΙ ΑΠΟ ΤΗΝ ΔΙΕΥΘΥΝΣΗ //
        if ($code === '') {
        $errors['reg_code'] = 'Εισάγετε τον ειδικό κωδικό εγγραφής.';
        }

        // ΑΡΧΗ ΕΛΕΓΧΩΝ ΚΩΔΙΚΩΝ ΡΟΛΟΥ, ΔΙΠΛΟΕΓΓΡΑΦΩΝ ΚΑΙ ΑΠΟΘΗΚΕΥΣΗ //

        if (!$errors) {

            try {
                // ΔΗΛΩΣΗ ΜΕΤΑΒΛΗΤΩΝ ΓΙΑ ΤΟΥΣ ΕΛΕΓΧΟΥΣ ΧΡΗΣΗ ΤΗΣ ΒΔ ΜΑΣ ΓΙΑ ΝΑ ΚΑΛΕΣΕΙ ΤΑ ΔΕΔΟΜΕΝΑ ΤΩΝ ΡΟΛΩΝ ΔΙΑΘΕΣΙΜΩΝ ΚΛΠ. //
                $pdo  = db();
                $stmt = $pdo->prepare('SELECT registration_code_hash FROM roles WHERE role_id = ?');
                $stmt->execute([$roleId]);
                $hash = $stmt->fetchColumn();

                // ΕΑΝ Ο ΚΩΔΙΚΟΣ ΕΓΓΡΑΦΗΣ ΕΙΝΑΙ ΛΑΘΟΣ ΕΜΦΑΝΙΖΕΤΑΙ ΜΗΝΥΜΑ ΑΛΛΙΩΣ ΠΕΡΝΑΕΙ ΣΤΟ ΕΠΟΜΕΝΟ ΚΥΜΑ ΕΛΕΓΧΩΝ //
                if (!$hash || !password_verify($code, $hash)) {
                    $errors['reg_code'] = 'Ο ειδικός κωδικός δεν αντιστοιχεί στον ρόλο που επιλέξατε.';
                } else {

                    $stmt = $pdo->prepare('SELECT username, email FROM users WHERE username = ? OR email = ?');
                    $stmt->execute([$username, $email]);

                    // ΕΠΑΝΑΛΗΨΗ ΓΙΑ ΚΑΘΕ ΕΓΓΕΓΡΑΜΕΝΟ ΧΡΗΣΤΗ ΓΙΑ ΤΟ ΕΑΝ ΤΟ EMAIL Ή ΤΟ ΟΝΟΜΑ ΥΠΑΡΧΕΙ ΗΔΗ (ΑΠΟΦΥΓΗ ΔΙΠΛΟΕΓΓΡ.) //
                    foreach ($stmt->fetchAll() as $row) {

                        if (mb_strtolower($row['username']) === mb_strtolower($username)) {
                            $errors['username'] = 'Το username χρησιμοποιείται ήδη.';
                        }

                        if ($row['email'] === $email) {
                            $errors['email'] = 'Το email είναι ήδη καταχωρισμένο.';
                        }
                    }

                    // ΠΡΟΕΤΟΙΜΑΣΙΑ (ΕΑΝ ΔΕΝ ΥΠΑΡΧΟΥΝ ΕΝΕΡΓΑ ERRORS) ΣΥΝΔΕΣΗΣ ΤΟΥ ΧΡΗΣΤΗ ΚΑΙ ΚΑΤΑΧΩΡΙΣΗ ΤΩΝ ΚΑΙΝΟΥΡΓΙΩΝ ΤΟΥ ΣΤΟΙΧΕΙΩΝ //
                    if (!$errors) {
                        $ins = $pdo-> prepare('INSERT INTO users (username, email, password_hash, role_id) VALUES (?, ?, ?, ?)');
                        $ins-> execute([$username, $email, password_hash($password, PASSWORD_DEFAULT), $roleId]);
                        redirect(base_url(). 'login.php?registered=1');
                    }
                }

            // ΕΑΝ ΠΡΟΚΥΨΕΙ ΚΑΠΟΙΟ ΣΦΑΛΜΑ ΤΟ ΟΠΟΙΟ ΔΕΝ ΕΧΕΙ ΚΑΤΑΓΡΑΦΕΙ ΠΑΡΑΠΑΝΩ ΤΟ ΛΑΜΒΑΝΕΙ ΥΠΟΨΙΝ ΚΑΙ ΕΜΦΑΝΙΖΕΙ ΜΗΝΥΜΑ ΛΑΘΟΥΣ //
            } catch (PDOException $ex) {
                $formError = ($ex->getCode() === '23000')
                    ?'Το username ή το email υπάρχει ήδη.'
                    :'Προέκυψε σφάλμα βάσης δεδομένων. Δοκιμάστε ξανά αργότερα.';

            }

        }
}

// ΔΗΜΙΟΥΡΓΙΑ ΣΥΝΑΡΤΗΣΗΣ ΓΙΑ ΜΗ ΕΓΚΥΡΑ ΣΤΟΙΧΕΙΑ //
$cls = function (string $key) use ($errors): string {
    return isset($errors[$key]) ? ' class="invalid"' : '';
};

// ΑΡΧΗ ΤΗΣ HTML ΚΑΙ ΤΟ ΕΜΦΑΝΙΣΙΑΚΟ ΚΟΜΜΑΤΙ ΓΙΑ ΤΗΝ ΚΑΛΑΙΣΘΗΤΗ ΕΜΦΑΝΙΣΗ ΤΗΣ ΚΟΙΝΗΣ ΣΕΛΙΔΑΣ ΓΙΑ ΕΓΓΡΑΦΗ //
public_header('Εγγραφή');
?>
<section class="auth">
    <h1>Δημιουργία λογαριασμού</h1>

    <?php if ($formError): ?><p class="alert alert-error" role="alert"><?= e($formError) ?></p><?php endif; ?>
    <form method="post" action="register.php" data-validate novalidate>

        <div class="field">

            <label for="username">Username</label>
            <input id="username" name="username" type="text" autocomplete="username" data-rule="username"

                   value="<?= e($old['username']) ?>"<?= $cls('username') ?>>
            <p class="error"><?= e($errors['username'] ?? '') ?></p>

        </div>



        <div class="field">

            <label for="email">Email</label>
            <input id="email" name="email" type="email" autocomplete="email" data-rule="email" value="<?= e($old['email']) ?>"<?= $cls('email') ?>>

            <p class="error"><?= e($errors['email'] ?? '') ?></p>

        </div>



        <div class="field">

            <label for="password">Password</label>
            <input id="password" name="password" type="password" autocomplete="new-password" data-rule="newPassword"<?= $cls('password') ?>>
            
            <p class="hint">Τουλάχιστον 8 χαρακτήρες, με ένα γράμμα και έναν αριθμό.</p>
            <p class="error"><?= e($errors['password'] ?? '') ?></p>

        </div>




        <div class="field">

            <label for="role_id">Ρόλος</label>
            <select id="role_id" name="role_id" data-rule="role"<?= $cls('role_id') ?>>

                <!-- ΚΛΗΣΗ ΤΗΣ PHP ΓΙΑ ΚΑΤΑΧΩΡΙΣΗ ΤΩΝ ΔΙΑΘΕΣΙΜΩΝ ΡΟΛΩΝ ΓΙΑ ΝΑ ΕΠΙΛΕΞΕΙ Ο ΧΡΗΣΤΗΣ -->
                <option value="">Επιλέξτε ρόλο</option>
                <option value="<?= ROLE_MEMBER ?>"<?= $old['role_id'] === (string) ROLE_MEMBER ? ' selected' : '' ?>>Μέλος</option>
                <option value="<?= ROLE_LIBRARIAN ?>"<?= $old['role_id'] === (string) ROLE_LIBRARIAN ? ' selected' : '' ?>>Βιβλιοθηκονόμος</option>


            </select>
            <p class="error"><?= e($errors['role_id'] ?? '') ?></p>
        </div>



        <div class="field">

            <label for="reg_code">Ειδικός κωδικός εγγραφής</label>
            <input id="reg_code" name="reg_code" type="text" autocomplete="off" data-rule="code"<?= $cls('reg_code') ?>>

            <p class="hint">Τον παρέχει η Διεύθυνση της βιβλιοθήκης.</p>
            <p class="error"><?= e($errors['reg_code'] ?? '') ?></p>

        </div>


        <button class="btn" type="submit">Εγγραφή</button>

    </form>
    <p class="auth-alt">Έχετε ήδη λογαριασμό; <a href="login.php">Σύνδεση</a></p>

</section>
<?php public_footer([base_url() . 'assets/js/validation.js']); ?>
