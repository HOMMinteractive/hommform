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
    'Form requests' => 'Form requests',
    'File not found.' => 'File not found.',
    'Failed to verify reCAPTCHA response' => 'Failed to verify reCAPTCHA response',
    'Failed to send email notification' => 'Failed to send email notification',
    'File type not allowed' => 'File type not allowed',
    'Failed to upload file' => 'Failed to upload file',
    'Failed to create upload folder' => 'Failed to create upload folder',
    'Failed to insert form data' => 'Failed to insert form data',
    'Search' => 'Search',
    'Export...' => 'Export...',
    'Do you really want to delete this form and all its data?\\nThis action cannot be undone.' => 'Do you really want to delete this form and all its data?\\nThis action cannot be undone.',
    'Delete' => 'Delete',
    'Total: {count} entries' => 'Total: {count} entries',
    'No entries available.' => 'No entries available.',
    'Enable Control Panel section' => 'Enable Control Panel section',
    'Storage path for attachments' => 'Storage path for attachments',
    'reCAPTCHA site key' => 'reCAPTCHA site key',
    'reCAPTCHA secret' => 'reCAPTCHA secret',
    'reCAPTCHA score threshold' => 'reCAPTCHA score threshold',
    'The higher the value, the stricter the spam protection. A common default is 0.5.' => 'The higher the value, the stricter the spam protection. A common default is 0.5.',
    'Custom template path for HTML mails' => 'Custom template path for HTML mails',
    'Leave empty to use the default template' => 'Leave empty to use the default template',
    'Custom template path for text mails' => 'Custom template path for text mails',
    'Allowed file types (comma separated)' => 'Allowed file types (comma separated)',
    'Validity of signed download links' => 'Validity of signed download links',
    'Notification e-mails link uploads with signed, time-limited URLs that work without a control panel login. Seconds or an ISO 8601 duration (e.g. P30D); 0 disables them and the e-mails link to the control panel.' => 'Notification e-mails link uploads with signed, time-limited URLs that work without a control panel login. Seconds or an ISO 8601 duration (e.g. P30D); 0 disables them and the e-mails link to the control panel.',
    'This download link is invalid or has expired.' => 'This download link is invalid or has expired.',
    'Allow unsigned confirmation texts (deprecated)' => 'Allow unsigned confirmation texts (deprecated)',
    'Deprecated, will be removed in the next major release. Unsigned confirmation texts can be abused to send arbitrary mail. Sign the confirmation text in your form template (`entry.confirmation|hash`) and disable this setting. When disabled, unsigned texts are ignored: the form is still saved and the notification is sent, only the confirmation mail is skipped.' => 'Deprecated, will be removed in the next major release. Unsigned confirmation texts can be abused to send arbitrary mail. Sign the confirmation text in your form template (`entry.confirmation|hash`) and disable this setting. When disabled, unsigned texts are ignored: the form is still saved and the notification is sent, only the confirmation mail is skipped.',
    'Unsigned confirmation texts are accepted.' => 'Unsigned confirmation texts are accepted.',
    'HOMM Form' => 'HOMM Form',
    'View, download, export and delete form requests' => 'View, download, export and delete form requests',
];
