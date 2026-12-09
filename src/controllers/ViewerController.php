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
use yii\web\BadRequestHttpException;
use yii\web\NotFoundHttpException;

/**
 * Control panel actions for submissions (download, export, delete).
 *
 * All actions are only available in the control panel and need the
 * `accessPlugin-hommform` permission (admins always have it).
 *
 * @author    Benjamin Ammann
 * @package   HOMMForm
 * @since     4.0.0
 */
class ViewerController extends Controller
{
    // Public Methods
    // =========================================================================

    /**
     * @inheritdoc
     */
    public function beforeAction($action): bool
    {
        if (! parent::beforeAction($action)) {
            return false;
        }

        // Craft only checks the plugin permission for CP page requests, not for
        // action requests (e.g. /admin/actions/hommform/viewer/export), so check it here
        $this->requireCpRequest();
        $this->requirePermission(HOMMForm::PERMISSION_ACCESS);

        return true;
    }

    public function actionDownload(string $id, string $file)
    {
        // folder and file name are reduced to safe characters (no path traversal)
        $filePath = HOMMForm::$plugin->downloadService->resolvePath($id, $file);

        if ($filePath === null) {
            throw new NotFoundHttpException(Craft::t('hommform', 'File not found.'));
        }

        // only show passive file types inline; everything else (e.g. SVG with scripts) is
        // downloaded so it cannot run in the control panel origin
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        $inline = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf', 'txt'], true);

        $response = Craft::$app->getResponse();
        $response->getHeaders()
            ->set('Cache-Control', 'private, no-store')
            ->set('X-Content-Type-Options', 'nosniff');

        return $response->sendFile($filePath, basename($filePath), ['inline' => $inline]);
    }

    public function actionExport()
    {
        $form = $this->formId(Craft::$app->getRequest()->getQueryParam('formId'));
        $csv = HOMMForm::$plugin->viewerService->exportCsv($form);

        $response = Craft::$app->getResponse();
        $response->getHeaders()->set('Cache-Control', 'private, no-store');

        return $response->sendContentAsFile($csv, $form . '.csv', ['mimeType' => 'text/csv']);
    }

    public function actionDelete()
    {
        $this->requirePostRequest();

        $form = $this->formId(Craft::$app->getRequest()->getBodyParam('form'));
        HOMMForm::$plugin->viewerService->delete($form);

        return $this->redirectToPostedUrl();
    }

    // Private Methods
    // =========================================================================

    /**
     * Validates a form ID request param (a non-empty string, no arrays).
     */
    private function formId(mixed $value): string
    {
        if (! is_string($value) || trim($value) === '' || mb_strlen($value) > 255) {
            throw new BadRequestHttpException('Invalid form ID.');
        }

        return $value;
    }
}
