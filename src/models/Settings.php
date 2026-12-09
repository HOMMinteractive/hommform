<?php
/**
 * HOMMForm plugin for Craft CMS 5.x
 *
 * Show form requests in the control panel
 *
 * @link      https://github.com/HOMMinteractive
 * @copyright Copyright (c) 2026 HOMM interactive
 */

namespace homm\hommform\models;


use craft\base\Model;
use craft\helpers\App;

/**
 * HOMM Form Settings Model
 *
 * This is a model used to define the plugin's settings.
 *
 * Models are containers for data. Just about every time information is passed
 * between services, controllers, and templates in Craft, it’s passed via a model.
 *
 * https://craftcms.com/docs/plugins/models
 *
 * @author    Benjamin Ammann
 * @package   HOMMForm
 * @since     4.0.0
 */
class Settings extends Model
{
    // Public Properties
    // =========================================================================

    public bool $enableCpSection = true;

    public ?string $storagePath = '@storage/form';

    public array $allowedFileTypes = [
        'jpg', 'jpeg', 'eps', 'png', 'svg',
        'pdf', 'doc', 'docx', 'xlsx', 'xls', 'odt', 'ods', 'odp',
        'txt', 'csv', 'rtf',
    ];

    public ?string $recaptchaSiteKey = null;

    public ?string $recaptchaSecret = null;

    public float $recaptchaScoreThreshold = 0.5;

    public ?string $htmlMailTemplatePath = null;

    public ?string $textMailTemplatePath = null;

    /**
     * Validity of signed download links in notification e-mails, in seconds or as an ISO 8601
     * duration (e.g. `P30D`). `0` (default) disables them: e-mails link to the control panel.
     */
    public int|string|null $downloadLinkDuration = 0;

    /**
     * Whether an unsigned `confirmation` body param is still accepted.
     *
     * Accepts a boolean or an environment variable (e.g. `$HOMM_FORM_ALLOW_UNSIGNED_CONFIRMATION`).
     *
     * @deprecated in 4.1.0. Will be removed in the next major release, which only accepts signed
     * confirmation texts (`entry.confirmation|hash`). Unsigned confirmation texts can be abused to
     * send arbitrary mail to arbitrary addresses through the site's mailer.
     */
    public bool|string $allowUnsignedConfirmation = true;

    // Public Methods
    // =========================================================================

    /**
     * Returns the parsed value of [[allowUnsignedConfirmation]] (environment variables resolved).
     *
     * @since 4.1.0
     */
    public function getAllowUnsignedConfirmation(): bool
    {
        return App::parseBooleanEnv($this->allowUnsignedConfirmation) ?? true;
    }

    /**
     * Returns the validation rules for attributes.
     *
     * Validation rules are used by [[validate()]] to check if attribute values are valid.
     * Child classes may override this method to declare different validation rules.
     *
     * More info: http://www.yiiframework.com/doc-2.0/guide-input-validation.html
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            ['enableCpSection', 'boolean'],
            ['enableCpSection', 'default', 'value' => true],

            ['storagePath', 'string'],
            ['storagePath', 'default', 'value' => '@storage/form'],

            ['allowedFileTypes', 'each', 'rule' => ['string']],
            ['allowedFileTypes', 'default', 'value' => []],

            ['recaptchaSiteKey', 'string'],
            ['recaptchaSecret', 'string'],

            ['recaptchaScoreThreshold', 'number', 'min' => 0, 'max' => 1],
            ['recaptchaScoreThreshold', 'default', 'value' => 0.5],

            ['htmlMailTemplatePath', 'string'],
            ['htmlMailTemplatePath', 'default', 'value' => null],

            ['textMailTemplatePath', 'string'],
            ['textMailTemplatePath', 'default', 'value' => null],

            ['downloadLinkDuration', 'default', 'value' => 0],
            ['downloadLinkDuration', 'validateDuration'],
            ['allowUnsignedConfirmation', 'safe'],
        ];
    }

    /**
     * Accepts seconds or an ISO 8601 duration (see ConfigHelper::durationInSeconds()).
     */
    public function validateDuration(string $attribute): void
    {
        $value = $this->$attribute;

        if ($value === null || $value === '' || $value === 0 || $value === '0') {
            return;
        }

        try {
            if (\craft\helpers\ConfigHelper::durationInSeconds($value) < 0) {
                $this->addError($attribute, 'The duration must not be negative.');
            }
        } catch (\Throwable) {
            $this->addError($attribute, 'Enter seconds or an ISO 8601 duration such as P30D.');
        }
    }
}
