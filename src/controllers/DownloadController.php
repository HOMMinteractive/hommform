<?php
/**
 * HOMMForm plugin for Craft CMS 5.x
 *
 * Show form requests in the control panel
 *
 * @link      https://github.com/HOMMinteractive
 * @copyright Copyright (c) 2026 HOMM interactive
 */

namespace homm\hommform\controllers;

use Craft;
use craft\web\Controller;
use homm\hommform\HOMMForm;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * Serves uploads through signed, time-limited links from notification e-mails
 * (no control panel login needed). Only active when `downloadLinkDuration` is set.
 *
 * @author    Benjamin Ammann
 * @package   HOMMForm
 * @since     4.1.0
 */
class DownloadController extends Controller
{
    protected array|bool|int $allowAnonymous = ['index'];

    public function actionIndex(string $id, string $file): Response
    {
        $downloads = HOMMForm::$plugin->downloadService;

        if (! $downloads->signedLinksEnabled()) {
            throw new NotFoundHttpException(Craft::t('hommform', 'File not found.'));
        }

        $request = Craft::$app->getRequest();
        $expires = $request->getQueryParam('expires');
        $signature = $request->getQueryParam('s');

        if (
            ! is_string($expires) || ! ctype_digit($expires) ||
            ! is_string($signature) ||
            ! $downloads->verify($id, $file, (int) $expires, $signature)
        ) {
            throw new ForbiddenHttpException(Craft::t('hommform', 'This download link is invalid or has expired.'));
        }

        $path = $downloads->resolvePath($id, $file);
        if ($path === null) {
            throw new NotFoundHttpException(Craft::t('hommform', 'File not found.'));
        }

        $response = Craft::$app->getResponse();
        $response->getHeaders()
            ->set('Cache-Control', 'private, no-store')
            ->set('X-Robots-Tag', 'noindex, nofollow')
            ->set('Referrer-Policy', 'no-referrer')
            ->set('X-Content-Type-Options', 'nosniff');

        // Always as attachment: files are rendered on the public site domain (e.g. SVG with scripts)
        return $response->sendFile($path, basename($path), ['inline' => false]);
    }
}
