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

/**
 * @author    Benjamin Ammann
 * @package   HOMMForm
 * @since     4.0.0
 */
class ViewerController extends Controller
{
    // Public Methods
    // =========================================================================

    public function actionDownload(string $id, string $file)
    {
        // folder and file name are reduced to safe characters (no path traversal)
        $filePath = HOMMForm::$plugin->downloadService->resolvePath($id, $file);

        if ($filePath === null) {
            throw new \yii\web\NotFoundHttpException(Craft::t('hommform', 'File not found.'));
        }

        // only show passive file types inline; everything else (e.g. SVG with scripts) is
        // downloaded so it cannot run in the control panel origin
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        $inline = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf', 'txt'], true);

        $response = Craft::$app->getResponse();
        $response->getHeaders()->set('X-Content-Type-Options', 'nosniff');

        return $response->sendFile($filePath, basename($filePath), ['inline' => $inline]);
    }

    public function actionExport()
    {
        $request = Craft::$app->getRequest();

        $form = $request->getQueryParam('formId');
        $csv = HOMMForm::$plugin->viewerService->exportCsv($form);

        return Craft::$app->response->sendContentAsFile($csv, $form . '.csv', ['mimeType' => 'text/csv']);
    }

    public function actionDelete()
    {
        $this->requirePostRequest();

        $request = Craft::$app->getRequest();
        $form = $request->getBodyParam('form');
        HOMMForm::$plugin->viewerService->delete($form);

        return $this->redirectToPostedUrl();
    }
}
