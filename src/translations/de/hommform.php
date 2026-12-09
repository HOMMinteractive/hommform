<?php
/**
 * HOMMForm plugin for Craft CMS 5.x
 *
 * Show form requests in the control panel
 *
 * @link      https://github.com/HOMMinteractive
 * @copyright Copyright (c) 2026 HOMM interactive
 */

/**
 * @author    Benjamin Ammann
 * @package   HOMMForm
 * @since     4.0.0
 */
return [
    '{name} plugin loaded' => '{name} plugin loaded',
    'Form requests' => 'Formularanfragen',
    'File not found.' => 'Datei nicht gefunden.',
    'Failed to verify reCAPTCHA response' => 'reCAPTCHA-Antwort konnte nicht überprüft werden',
    'Failed to send email notification' => 'E-Mail-Benachrichtigung konnte nicht gesendet werden',
    'File type not allowed' => 'Dateityp nicht erlaubt',
    'Failed to upload file' => 'Datei konnte nicht hochgeladen werden',
    'Failed to create upload folder' => 'Upload-Ordner konnte nicht erstellt werden',
    'Failed to insert form data' => 'Formulardaten konnten nicht gespeichert werden',
    'Search' => 'Suchen',
    'Export...' => 'Exportieren...',
    'Do you really want to delete this form and all its data?\\nThis action cannot be undone.' => 'Möchten Sie dieses Formular und alle dazugehörigen Daten wirklich löschen?\\nDiese Aktion kann nicht rückgängig gemacht werden.',
    'Delete' => 'Löschen',
    'Total: {count} entries' => 'Total: {count} Einträge',
    'No entries available.' => 'Keine Einträge vorhanden.',
    'Enable Control Panel section' => 'Bereich im Control Panel aktivieren',
    'Storage path for attachments' => 'Speicherpfad für Anhänge',
    'reCAPTCHA site key' => 'reCAPTCHA Site-Key',
    'reCAPTCHA secret' => 'reCAPTCHA Secret',
    'reCAPTCHA score threshold' => 'reCAPTCHA Score-Schwellenwert',
    'The higher the value, the stricter the spam protection. A common default is 0.5.' => 'Je höher der Wert, desto strenger der Spam-Schutz. Ein gängiger Standardwert ist 0,5.',
    'Custom template path for HTML mails' => 'Benutzerdefinierter Template-Pfad für HTML-Mails',
    'Leave empty to use the default template' => 'Leer lassen, um das Standard-Template zu verwenden',
    'Custom template path for text mails' => 'Benutzerdefinierter Template-Pfad für Text-Mails',
    'Allowed file types (comma separated)' => 'Zulässige Dateitypen (durch Komma getrennt)',
    'Validity of signed download links' => 'Gültigkeit signierter Download-Links',
    'Notification e-mails link uploads with signed, time-limited URLs that work without a control panel login. Seconds or an ISO 8601 duration (e.g. P30D); 0 disables them and the e-mails link to the control panel.' => 'Benachrichtigungs-Mails verlinken Uploads mit signierten, zeitlich begrenzten URLs, die ohne Control-Panel-Login funktionieren. Sekunden oder eine ISO-8601-Dauer (z. B. P30D); 0 deaktiviert sie, die Mails verlinken dann ins Control Panel.',
    'This download link is invalid or has expired.' => 'Dieser Download-Link ist ungültig oder abgelaufen.',
    'Allow unsigned confirmation texts (deprecated)' => 'Unsignierte Bestätigungstexte erlauben (veraltet)',
    'Deprecated, will be removed in the next major release. Unsigned confirmation texts can be abused to send arbitrary mail. Sign the confirmation text in your form template (`entry.confirmation|hash`) and disable this setting. When disabled, unsigned texts are ignored: the form is still saved and the notification is sent, only the confirmation mail is skipped.' => 'Veraltet, wird im nächsten Major-Release entfernt. Unsignierte Bestätigungstexte können missbraucht werden, um beliebige E-Mails zu versenden. Signieren Sie den Bestätigungstext im Formular-Template (`entry.confirmation|hash`) und deaktivieren Sie diese Einstellung. Wenn deaktiviert, werden unsignierte Texte ignoriert: Das Formular wird trotzdem gespeichert und die Benachrichtigung versendet, nur die Bestätigungsmail entfällt.',
    'Unsigned confirmation texts are accepted.' => 'Unsignierte Bestätigungstexte werden akzeptiert.',
    'HOMM Form' => 'HOMM Form',
    'View, download, export and delete form requests' => 'Formularanfragen ansehen, herunterladen, exportieren und löschen',
];
