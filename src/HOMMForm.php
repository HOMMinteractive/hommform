<?php
/**
 * HOMMForm plugin for Craft CMS 5.x
 *
 * Show form requests in the control panel
 *
 * @link      https://github.com/HOMMinteractive
 * @copyright Copyright (c) 2026 HOMM interactive
 */

namespace homm\hommform;

use Craft;
use craft\base\Plugin;
use craft\console\Application as ConsoleApplication;
use craft\events\RegisterUrlRulesEvent;
use craft\events\RegisterUserPermissionsEvent;
use craft\services\UserPermissions;
use craft\web\twig\variables\CraftVariable;
use craft\web\UrlManager;
use homm\hommform\models\Settings;
use homm\hommform\services\ViewerService;
use homm\hommform\services\SubmitService;
use homm\hommform\services\ErrorService;
use homm\hommform\services\DownloadService;
use homm\hommform\variables\HOMMFormVariable;
use yii\base\Event;

/**
 * Class HOMMForm
 *
 * @author    Benjamin Ammann
 * @package   HOMMForm
 * @since     4.0.0
 *
 * @property  ViewerService $viewerService
 * @property  SubmitService $submitService
 * @property  ErrorService  $errorService
 * @property  DownloadService $downloadService
 */
class HOMMForm extends Plugin
{
    // Static Properties
    // =========================================================================

    /**
     * @var HOMMForm
     */
    public static $plugin;

    /**
     * Permission to view, download, export and delete submissions in the control panel
     * (Craft's own "Access HOMM Form" permission of the CP section).
     */
    public const PERMISSION_ACCESS = 'accessPlugin-hommform';

    // Public Properties
    // =========================================================================

    /**
     * @var string
     */
    public string $schemaVersion = '1.1.0';

    /**
     * @var bool
     */
    public bool $hasCpSettings = true;

    /**
     * @var bool
     */
    public bool $hasCpSection = true;

    // Public Methods
    // =========================================================================

    public function init()
    {
        parent::init();
        self::$plugin = $this;

        $this->setComponents([
            'viewerService' => ViewerService::class,
            'submitService' => SubmitService::class,
            'errorService' => ErrorService::class,
            'downloadService' => DownloadService::class,
        ]);

        $this->hasCpSection = HOMMForm::$plugin->getSettings()->enableCpSection;

        if (Craft::$app instanceof ConsoleApplication) {
            $this->controllerNamespace = 'homm\hommform\console\controllers';
        }

        Event::on(
            UrlManager::class,
            UrlManager::EVENT_REGISTER_CP_URL_RULES,
            function (RegisterUrlRulesEvent $event) {
                $event->rules['hommform/download/<id>/<file>'] = 'hommform/viewer/download';
                $event->rules['hommform/export'] = 'hommform/viewer/export';
                $event->rules['hommform/delete'] = 'hommform/viewer/delete';
            }
        );

        // Craft only lists "Access HOMM Form" when the CP section is enabled; without it the
        // permission is still needed for download links (notification e-mails), so list it here
        if (! $this->hasCpSection) {
            Event::on(
                UserPermissions::class,
                UserPermissions::EVENT_REGISTER_PERMISSIONS,
                function (RegisterUserPermissionsEvent $event) {
                    $event->permissions[] = [
                        'heading' => Craft::t('hommform', 'HOMM Form'),
                        'permissions' => [
                            self::PERMISSION_ACCESS => [
                                'label' => Craft::t('hommform', 'View, download, export and delete form requests'),
                            ],
                        ],
                    ];
                }
            );
        }

        Event::on(
            UrlManager::class,
            UrlManager::EVENT_REGISTER_SITE_URL_RULES,
            function (RegisterUrlRulesEvent $event) {
                $event->rules['hommform/submit'] = 'hommform/submit/index';
                // Signed download links from notification e-mails (only when downloadLinkDuration is set)
                $event->rules[DownloadService::SITE_ROUTE . '/<id:[a-zA-Z0-9\-]+>/<file:[^\/]+>'] = 'hommform/download/index';
            }
        );

        Event::on(
            CraftVariable::class,
            CraftVariable::EVENT_INIT,
            function (Event $event) {
                /** @var CraftVariable $variable */
                $variable = $event->sender;
                $variable->set('hommform', HOMMFormVariable::class);
            }
        );

        Craft::info(
            Craft::t(
                'hommform',
                '{name} plugin loaded',
                ['name' => $this->name]
            ),
            __METHOD__
        );
    }

    public function getCpNavItem(): ?array
    {
        $item = parent::getCpNavItem();
        $item['label'] = Craft::t('hommform', 'Form requests');
        return $item;
    }

    // Protected Methods
    // =========================================================================

    /**
     * @inheritdoc
     */
    protected function createSettingsModel(): ?\craft\base\Model
    {
        return new Settings();
    }

    /**
     * @inheritdoc
     */
    protected function settingsHtml(): string
    {
        return Craft::$app->view->renderTemplate(
            'hommform/settings',
            ['settings' => $this->getSettings()]
        );
    }
}
