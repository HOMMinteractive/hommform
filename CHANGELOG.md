# HOMM Form Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](http://keepachangelog.com/) and this project adheres
to [Semantic Versioning](http://semver.org/).

## 4.1.1 - 2026-12-09

> **Security**
> The control panel actions to download, export and delete submissions only required a login, so any logged-in user could read or delete all form requests; they now require the **Access HOMM Form** permission (`accessPlugin-hommform`).
> Upgrade note: admins keep full access; non-admin users or user groups that work with form requests (including control panel download links in notification e-mails) need **Access HOMM Form**, which was already required to open the control panel section.

- download, export and delete only work as control panel requests and need the `accessPlugin-hommform` permission
- with `enableCpSection` set to `false`, the permission is listed under “HOMM Form” in the user permissions
- missing or invalid form IDs in export and delete return a 400 error instead of a server error
- fixed form submissions failing when no reCAPTCHA response was sent and reCAPTCHA is disabled
- fixed the form list in the control panel on MySQL with `ONLY_FULL_GROUP_BY`

## 4.1.0 - 2026-12-09

> **Security**
> The `confirmation` text was accepted unsigned, so the confirmation mail could be abused to send arbitrary text to any address.
> Sign it in your form template (`{{ hiddenInput('confirmation', entry.confirmation|hash) }}`) and set `allowUnsignedConfirmation` to `false`.

- added support for a signed `confirmation` body param (`|hash`); signed values are always accepted
- added the deprecated setting `allowUnsignedConfirmation` (default `true`, env `HOMM_FORM_ALLOW_UNSIGNED_CONFIRMATION`); unsigned confirmation texts are logged as deprecation and will be rejected in the next major release
- confirmation texts with an invalid signature are ignored (no confirmation mail, no error)
- unsigned confirmation texts longer than 20,000 characters are ignored
- the reply-to address is only used (reply-to header and confirmation mail) when it is a single valid e-mail address; invalid values no longer abort the request after the submission was saved
- added signed, time-limited download links for uploads in notification e-mails (`downloadLinkDuration`, off by default)
- added `craft.hommform.downloadUrl()` for custom mail templates
- uploads are only shown inline in the control panel for passive file types (images, PDF, text); other files such as SVG are downloaded

## 4.0.0 - 2026-02-27

- renamed plugin
- added form submit feature
- added control panel and config settings
- added recaptcha validation and render variable

## 3.0.2 - 2025-10-24

- added a display option for json's in table

## 3.0.1 - 2025-08-10

- updated table styling

## 3.0.0 - 2025-08-25

- Craft CMS 5.x compatibility

## 2.2.2 - 2025-10-09

- updated table styling

## 2.2.1 - 2024-10-18

- updated table styling

## 2.2.0 - 2024-10-17

- export csv with double quotes to fix multiline strings
- added form delete action

## 2.0.2 - 2023-05-15

- fixed \n & \r json decode errors

## 2.0.1 - 2023-05-15

> **Warning**
> The 2.x release contains breaking changes. You need to check the DB structure and maybe update the plugin settings.

## 2.0.0 - 2023-05-12

- Craft CMS 4.x ready
- Refactoring whole code
- Make the form viewer ready for the new DB structure

## 1.2.2 - 2025-10-09

- updated table styling

## 1.2.1 - 2024-10-18

- updated table styling

## 1.2.0 - 2024-10-17

- export csv with double quotes to fix multiline strings
- added form delete action

## 1.1.1 - 2023-05-15

> **Warning**
> The 1.1.x release contains breaking changes. You need to check the DB structure and maybe update the plugin settings.

## 1.1.0 - 2023-05-13

- Craft CMS 3.x backwards compatibility from tag 2.0.0

## 1.0.0 - 2019-01-15

### Added

- Initial release
