# HOMM Form for Craft CMS

HOMM Form for contact form requests

![Screenshot](resources/img/plugin-logo.svg)

## Requirements

This plugin requires Craft CMS 5.x and PHP 8.2+.

For the Craft CMS 4.x plugin version, see 2.x tags.
For the Craft CMS 3.x plugin version, see 1.x tags.

## Installation

To install the plugin, follow these instructions.

1. Open your terminal and go to your Craft project:

        cd /path/to/project

2. Then tell Composer to load the plugin:

        composer require homm/hommform

3. In the Control Panel, go to Settings → Plugins and click the “Install” button for HOMM Form.

## HOMM Form Overview

With this plugin you can send forms per email and view them through the control panel.
Specially this plugin does not send attachments through email, but saves it at a specified location and sends instead a link to the user.

## Using HOMM Form

Example form submission:

```twig
<form action="{{ url('hommform/submit') }}" method="post" enctype="multipart/form-data">
    {{ csrfInput() }} {# pass `async: true` if you use static site caching #}
    {{ hiddenInput('formId', entry.formId) }}
    {{ hiddenInput('receivers', entry.receivers|hash) }}
    {{ hiddenInput('subject', entry.subject|hash) }}

    {# Optional: if recaptcha secret is provided #}
    {{ craft.hommform.recaptcha | raw }}

    {# Optional: set a redirection URL #}
    {{ redirectInput('redirect/to/page') }}

    <label for="name">Name</label>
    <input type="text" name="name" id="name">

    <label for="email">Email</label>
    <input type="email" name="email" id="email">

    {# Optional: a field name which contains the reply address #}
    {{ hiddenInput('replyto', 'email'|hash) }}

    {# Optional: a confirmation text which will be sent to the email address provided by "replyto" (must be signed with `|hash`) #}
    {{ hiddenInput('confirmation', entry.confirmation|hash) }}
</form>
```

### Signed confirmation text

The confirmation mail is sent to an address entered by the visitor, so its text must be signed with `|hash`
(like `receivers`, `subject` and `replyto`). Otherwise anyone could send arbitrary text to any address through your mailer.

- A signed `confirmation` is always accepted.
- A `confirmation` with an invalid signature is ignored (the form is saved and the notification is sent, but no confirmation mail).
- An unsigned `confirmation` is only accepted while the **deprecated** setting `allowUnsignedConfirmation` is enabled
  (default `true` in 4.x for backward compatibility; each use is written to the Craft deprecation log).
  **This setting will be removed in the next major release**, which only accepts signed confirmation texts.
- The confirmation mail is only sent when the reply-to value is a single valid e-mail address.

Migrate existing forms:

1. Replace `<textarea name="confirmation" …>{{ text }}</textarea>` with `{{ hiddenInput('confirmation', text|hash) }}`.
2. Set `allowUnsignedConfirmation` to `false` (plugin settings, `config/hommform.php` or `HOMM_FORM_ALLOW_UNSIGNED_CONFIRMATION=false`).

## Settings

All settings can be changed in the control panel or overridden in `config/hommform.php` (see [`src/config.php`](src/config.php)):

| Setting | Default | Description |
|---|---|---|
| `enableCpSection` | `true` | Show the form requests in the control panel |
| `storagePath` | `@storage/form` | Where uploads are stored (`HOMM_FORM_STORAGE_PATH`) |
| `allowedFileTypes` | `jpg, jpeg, …` | Allowed upload file extensions |
| `recaptchaSiteKey`, `recaptchaSecret`, `recaptchaScoreThreshold` | – | reCAPTCHA v3 |
| `downloadLinkDuration` | `0` | Signed download links in notification e-mails, see below (seconds or ISO 8601, `0` = off) |
| `htmlMailTemplatePath`, `textMailTemplatePath` | `null` | Custom mail templates |
| `allowUnsignedConfirmation` | `true` | **Deprecated**, see above (`HOMM_FORM_ALLOW_UNSIGNED_CONFIRMATION`) |

After submitting a form, you can view, search and export them in the control panel.

## Permissions

Viewing, downloading, exporting and deleting form requests in the control panel needs the permission
**Access HOMM Form** (`accessPlugin-hommform`, under General → Access the control panel); admins always have it.
With `enableCpSection` set to `false`, the permission is listed under **HOMM Form** instead, so control panel
download links from notification e-mails keep working for these users.

## Download links for uploads

Uploads are stored in the storage path (default `@storage/form`), never attached to the notification e-mail.
By default the e-mail links each file to the control panel (`hommform/download/…`), which needs a login with
access to the plugin.

For receivers without a control panel account, enable signed download links: set **Validity of signed download
links** in the plugin settings or `downloadLinkDuration` in `config/hommform.php` (seconds or an ISO 8601 duration,
e.g. `'P30D'`). Notification e-mails then link to `/hommform/file/<folder>/<file>?expires=…&s=…` on the site:
the link is signed with the Craft security key (`CRAFT_SECURITY_KEY`), works without a login until it expires and
always downloads the file as an attachment. Changing the security key invalidates all links. `0` (default)
disables the route. Custom mail templates can use `craft.hommform.downloadUrl(item.folder, item.name)`.

## Form submission error codes:

- `C955-JTS0`: Failed to verify reCAPTCHA response
- `WFQT-OMCT`: Failed to send email notification
- `PYZF-XFZK`: File type not allowed
- `1RUU-EUNT`: Failed to upload file
- `AL1R-ZCW3`: Failed to create upload folder
- `1DGS-46UW`: Failed to insert form data

## HOMM Form Roadmap

Some things to do, and ideas for potential features:

* Set flash messages if the form was submitted through a normal form request instead of `Content-Type: application/json`
* You'll let us know...

Brought to you by [HOMM interactive](https://github.com/HOMMinteractive)
