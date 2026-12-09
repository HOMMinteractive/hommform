<?php

/**
 * HOMMForm plugin for Craft CMS 5.x
 *
 * Show form requests in the control panel
 *
 * @link      https://github.com/HOMMinteractive
 * @copyright Copyright (c) 2026 HOMM interactive
 */

namespace homm\hommform\services;

use Craft;
use craft\base\Component;
use craft\helpers\ConfigHelper;
use craft\helpers\UrlHelper;
use homm\hommform\HOMMForm;

/**
 * Builds download links for uploaded files and resolves them to files in the storage path.
 *
 * By default, links point to the control panel (login required). With `downloadLinkDuration`
 * set, notification e-mails contain time-limited links signed with the Craft security key,
 * so receivers without a control panel account can download the files.
 *
 * @author    Benjamin Ammann
 * @package   HOMMForm
 * @since     4.1.0
 */
class DownloadService extends Component
{
    /**
     * Site route of the signed download action.
     */
    public const SITE_ROUTE = 'hommform/file';

    /**
     * Validity of signed download links in seconds; 0 when they are disabled.
     */
    public function getLinkDuration(): int
    {
        $duration = HOMMForm::$plugin->getSettings()->downloadLinkDuration;

        if ($duration === null || $duration === '' || $duration === false) {
            return 0;
        }

        try {
            return max(0, ConfigHelper::durationInSeconds($duration));
        } catch (\Throwable $th) {
            Craft::warning('Invalid HOMM Form downloadLinkDuration, signed download links are disabled: ' . $th->getMessage(), __METHOD__);

            return 0;
        }
    }

    public function signedLinksEnabled(): bool
    {
        return $this->getLinkDuration() > 0 && $this->getSigningKey() !== '';
    }

    /**
     * Download URL for an uploaded file as used in notification e-mails: a signed, time-limited
     * site URL when enabled, otherwise the control panel URL.
     */
    public function getUrl(string $folder, string $name): string
    {
        if (! $this->signedLinksEnabled()) {
            return $this->getCpUrl($folder, $name);
        }

        return $this->getSignedUrl($folder, $name, time() + $this->getLinkDuration());
    }

    public function getCpUrl(string $folder, string $name): string
    {
        return UrlHelper::cpUrl('hommform/download/' . $folder . '/' . $name);
    }

    public function getSignedUrl(string $folder, string $name, int $expires): string
    {
        $path = self::SITE_ROUTE . '/' . rawurlencode($folder) . '/' . rawurlencode($name);

        return UrlHelper::siteUrl($path, [
            'expires' => $expires,
            's' => $this->sign($folder, $name, $expires),
        ]);
    }

    /**
     * Checks the signature and the expiry of a signed download link.
     */
    public function verify(string $folder, string $name, int $expires, string $signature): bool
    {
        if ($expires < time()) {
            return false;
        }

        return hash_equals($this->sign($folder, $name, $expires), $signature);
    }

    /**
     * Absolute path of an uploaded file, or null when it does not exist. Folder and file
     * name are reduced to safe characters so a link can never leave the storage path.
     */
    public function resolvePath(string $folder, string $name): ?string
    {
        $folder = preg_replace('/[^a-zA-Z0-9\-]/', '', $folder);
        $name = basename($name);

        if ($folder === '' || $name === '' || $name === '.' || $name === '..') {
            return null;
        }

        $path = Craft::getAlias(HOMMForm::$plugin->getSettings()->storagePath) . '/' . $folder . '/' . $name;

        return is_file($path) ? $path : null;
    }

    private function sign(string $folder, string $name, int $expires): string
    {
        $key = $this->getSigningKey();
        if ($key === '') {
            // never sign with an empty key (links would be forgeable)
            throw new \yii\base\InvalidConfigException('HOMM Form signed download links need a Craft security key.');
        }

        return hash_hmac('sha256', implode("\n", ['hommform-download', $folder, $name, $expires]), $key);
    }

    private function getSigningKey(): string
    {
        return (string) Craft::$app->getConfig()->getGeneral()->securityKey;
    }
}
