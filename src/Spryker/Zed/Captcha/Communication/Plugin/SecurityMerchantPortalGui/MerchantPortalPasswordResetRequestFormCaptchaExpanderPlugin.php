<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\Captcha\Communication\Plugin\SecurityMerchantPortalGui;

use Spryker\Shared\Captcha\CaptchaConfig as SharedCaptchaConfig;
use Spryker\Zed\Captcha\Communication\Form\CaptchaType;
use Spryker\Zed\Kernel\Communication\AbstractPlugin;
use Spryker\Zed\SecurityMerchantPortalGuiExtension\Dependency\Plugin\MerchantPortalPasswordResetRequestFormExpanderPluginInterface;
use Symfony\Component\Form\FormBuilderInterface;

/**
 * @method \Spryker\Zed\Captcha\Communication\CaptchaCommunicationFactory getFactory()
 * @method \Spryker\Zed\Captcha\CaptchaConfig getConfig()
 */
class MerchantPortalPasswordResetRequestFormCaptchaExpanderPlugin extends AbstractPlugin implements MerchantPortalPasswordResetRequestFormExpanderPluginInterface
{
    /**
     * {@inheritDoc}
     * - Adds the CAPTCHA field with the `merchant_portal_user_password_reset_request` context to the Merchant Portal password reset request form.
     * - Leaves loading the widget scripts to the Merchant Portal frontend build.
     * - Adds nothing when CAPTCHA is disabled (Back Office setting `security:captcha:login:is_enabled`).
     * - Adds the field on every rendering of the form in both CAPTCHA modes.
     * - The form is invalid when the submitted CAPTCHA is missing or not verified.
     *
     * @api
     *
     * @param array<string, mixed> $options
     */
    public function expand(FormBuilderInterface $builder, array $options): FormBuilderInterface
    {
        return $this->getFactory()
            ->createPasswordResetRequestFormCaptchaExpander()
            ->expand($builder, SharedCaptchaConfig::CONTEXT_MERCHANT_PORTAL_USER_PASSWORD_RESET_REQUEST, [CaptchaType::OPTION_INCLUDE_SCRIPT_ASSETS => false]);
    }
}
