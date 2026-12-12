// ΑΡΧΕΙΟ JAVASCRIPT ΓΙΑ ΤΟΥΣ ΕΛΕΓΧΟΥΣ ΕΓΚ. ΓΙΑ ΤΙΣ ΦΟΡΜΕΣ ΜΕΣΑ ΣΤΟΝ SERVER //
// ΕΙΝΑΙ ΠΑΝΟΜΟΙΟΤΥΠΟ ΜΕ ΤΟΥΣ ΕΛΕΓΧΟΥΣ ΕΓΚ. ΠΟΥ ΓΙΝΟΝΤΑΙ ΚΑΙ ΣΤΟΝ SERVER ΜΕ ΧΡΗΣΗ ΤΗΣ PHP //
(function () {
  'use strict';

  // ΜΙΑ ΜΕΓΑΛΗ ΣΥΝΑΡΤΗΣΗ ΚΑΙ ΜΙΑ ΜΕΤΑΒΛΗΤΗ ΜΕ ΚΑΝΟΝΕΣ. ΚΑΘΕ ΚΑΝΟΝΑΣ ΕΠΙΣΤΡΕΦΕΙ ΤΟ ΜΗΝΥΜΑ TRUE Ή ΜΗΝΥΜΑ ΣΦΑΛΜΑΤΟΣ// 

  var rules = {

    // ΓΙΑ ΤΟ ΟΝΟΜΑ ΧΡΗΣΤΗ //
    username: function (v) {
      return /^[\p{L}\p{N}_.-]{3,30}$/u.test(v) ||
      'Το username πρέπει να έχει 3–30 χαρακτήρες και να περιέχει μόνο γράμματα, αριθμούς, τελεία, παύλα ή κάτω παύλα.';
    },


    // ΓΙΑ ΤΟ E-MAIL //
    email: function (v) {
      return (v.length <= 100 && /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v)) || 'Εισάγετε έγκυρο e-mail.';
    },


    // ΓΙΑ ΤΟΝ ΝΕΟ ΚΩΔΙΚΟ ΠΡΟΣΒΑΣΗΣ (ΠΟΛΛΑΠΛΟΙ ΕΛΕΓΧΟΙ ΜΕ ΧΡΗΣΗ IF) //
    newPassword: function (v) {
      if (v.length < 8) { 
        return'Ο κωδικός πρέπει να έχει τουλάχιστον 8 χαρακτήρες.'; 
      }

      if (new TextEncoder().encode(v).length > 72) { 
        return 'Ο κωδικός είναι πολύ μεγάλος (έως 72 byte).'; 
      }

      if (!/\p{L}/u.test(v) || !/\d/.test(v)) { 
        return 'Ο κωδικός πρέπει να περιέχει τουλάχιστον ένα γράμμα και έναν αριθμό.'; 
      }
      return true;
    },

    // ΓΙΑ ΤΟΝ ΚΩΔΙΚΟ ΠΡΟΣΒΑΣΗΣ (ΑΔΕΙΟ ΠΕΔΙΟ) //
    password: function (v) {
      return v !== '' || 'Εισάγετε τον κωδικό σας.';
    },


     // ΓΙΑ ΤΗΝ ΕΠΙΛΟΓΗ ΡΟΛΟΥ (ΑΔΕΙΟ ΠΕΔΙΟ) //
    role: function (v) {
      return (v === '1' || v === '2') || 'Επιλέξτε ρόλο.';
    },


     // ΓΙΑ ΤΟΝ ΚΩΔΙΚΟ ΕΓΓΡΑΦΗΣ ΤΟΥ ΚΑΘΕ ΡΟΛΟΥ (ΑΔΕΙΟ ΠΕΔΙΟ) //
    code: function (v) {
      return v.trim() !== '' || 'Εισάγετε τον ειδικό κωδικό εγγραφής.';
    }


  };

// ΣΥΝΑΡΤΗΣΗ ΓΙΑ ΤΗΝ ΕΜΦΑΝΙΣΗ ΤΟΥ ΣΥΓΚΕΚΡΙΜΕΝΟΥ ERROR ΠΟΥ ΤΑΙΡΙΑΖΕΙ //
// ΣΤΑΔΙΑ: ΕΝΤΟΠΙΣΜΟΣ ΣΦΑΛΜΑΤΟΣ, ΕΝΗΜΕΡΩΣΗ ΤΗΣ aria-invalid, ΚΑΙ ΕΜΦΑΝΙΣΗ ΚΑΤΑΛΛΗΛΟΥ ΜΗΝΥΜΑΤΟΣ //
  function showError(input, message) {

    var field = input.closest('.field');
    var box = field && field.querySelector('.error');

    if (box) { 
      box.textContent = message || ''; 
    }

    input.classList.toggle('invalid', !!message);
    input.setAttribute('aria-invalid', message ? 'true' : 'false');
  }

  // ΣΥΝΑΡΤ. ΓΙΑ ΤΟ ΕΑΝ Ο ΚΑΝΟΝΑΣ ΚΑΤΑ ΚΑΝΟΝΑΣ ΙΣΧΥΕΙ. ΕΠΙΣΤΡΕΦΕΙ TRUE ΑΝ ΤΟ ΠΕΔΙΟ ΕΙΝΑΙ ΕΓΚΥΡΟ //
  function check(input) {
    var rule = rules[input.dataset.rule];


    if (!rule) { 
      return true; 
    }

    // ΤΟ USERNAME ΚΑΙ ΤΟ E-MAIL ΔΕΝ ΠΑΙΡΝΟΥΝ ΚΕΝΑ ΣΕ ΑΚΡΑ. ΓΙΝΟΝΤΑΙ TRIM ΚΑΙ ΜΕΝΟΥΝ ΟΠΩΣ ΕΙΝΑΙ //
    var value = input.type === 'password' ? input.value : input.value.trim();
    var result = rule(value);


    showError(input, result === true ? '' : result);
    return result === true;
  }

  // ΜΕΣΩ ΤΗΣ JAVASCRIPT ΕΛΕΓΧΕΤΑΙ ΑΝ ΕΙΝΑΙ ΕΓΚΥΡΑ ΤΑ ΠΕΔΙΑ ΠΟΥ ΕΧΕΙ ΚΑΤΑΧΩΡΗΣΕΙ Ο ΧΡΗΣΤΗΣ. ΞΑΝΑΕΛΕΓΧΕΙ ΟΣΑ ΠΕΔΙΑ ΠΕΡΙΕΧΟΥΝ ΣΦΑΛΜΑ, ΚΑΙ ΕΜΠΟΔΙΖΕΙ ΤΗΝ ΥΠΟΒΟΛΗ //
  document.querySelectorAll('form[data-validate]').forEach(function (form) {

    var inputs = Array.prototype.slice.call(form.querySelectorAll('[data-rule]'));

    inputs.forEach(function (input) {

      //1. ΕΛΕΓΧΟΣ ΤΩΝ ΚΑΤΑΧΩΡΗΜΕΝΩΝ ΣΤΟΙΧΕΙΩΝ ΚΑΙ 2.ΠΡΟΣΤΑΣΙΑ ΔΕΔΟΜ. //
      input.addEventListener('blur', function () { 
        if (input.value !== '') { 
          check(input); 
        } 
      });

      input.addEventListener('input', function () { 
        if (input.classList.contains('invalid')) { 
          check(input); 
        } 
      });

    });

    // ΕΜΠΟΔΙΣΗ Ή ΜΗ ΤΗΣ ΥΠΟΒΟΛΗΣ ΕΦΟΣΟΝ ΥΠΑΡΧΕΙ ΣΦΑΛΜΑ ΟΠΟΥΔΗΠΟΤΕ <!> ΣΤΗ ΦΟΡΜΑ ΠΟΥ ΕΧΕΙ ΣΥΜΠΛΗΡΩΣΕΙ Ή ΟΧΙ Ο ΧΡΗΣΤΗΣ //
    form.addEventListener('submit', function (event) {

      var firstInvalid = null;

      // ΕΠΑΝΑΛΗΨΗ ΓΙΑ ΕΛΕΓΧΟΣ ΓΙΑ ΟΠΟΙΟΔΗΠΟΤΕ ΣΦΑΛΜΑ (ΔΕΝ ΜΑΣ ΕΝΔΙΑΦΕΡΕΙ Η ΣΕΙΡΑ ΑΡΚΕΙ ΝΑ ΕΜΦΑΝΙΣΤΕΙ ΣΦΑΛΜΑ) //
      inputs.forEach(function (input) {

        if (!check(input) && !firstInvalid) { 
          firstInvalid = input; 
        }

      });

      // ΕΜΠΟΔΙΣΗ ΥΠΟΒΟΛΗΣ ΕΑΝ ΒΡΕΘΕΙ ΕΣΤΩ ΚΑΙ ΕΝΑ ΣΦΑΛΜΑ //
      if (firstInvalid) {
        event.preventDefault();
        firstInvalid.focus();
      }

    });
    
  });

})();
// ΤΕΛΟΣ ΚΑΙ ΚΛΗΣΗ ΣΥΝΑΡΤΗΣΗΣ ΑΜΕΣΩΣ (ΜΗΧΑΝΙΚΑ-ΑΥΤ.) //