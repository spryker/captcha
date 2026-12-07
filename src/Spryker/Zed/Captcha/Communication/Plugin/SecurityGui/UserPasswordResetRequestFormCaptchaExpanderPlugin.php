<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\Captcha\Communication\Plugin\SecurityGui;

use Spryker\Shared\Captcha\CaptchaConfig as SharedCaptchaConfig;
use Spryker\Zed\Kernel\Communication\AbstractPlugin;
use Spryker\Zed\SecurityGuiExtension\Dependency\Plugin\UserPasswordResetRequestFormExpanderPluginInterface;
use Symfony\Component\Form\FormBuilderInterface;

/**
 * @method \Spryker\Zed\Captcha\Communication\CaptchaCommunicationFactory getFactory()
 * @method \Spryker\Zed\Captcha\CaptchaConfig getConfig()
 */
class UserPasswordResetRequestFormCaptchaExpanderPlugin extends AbstractPlugin implements UserPasswordResetRequestFormExpanderPluginInterface
{
    /**
     * {@inheritDoc}
     * - Adds the CAPTCHA field with the `backoffice_user_password_reset_request` context to the Back Office password reset request form.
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
            ->expand($builder, SharedCaptchaConfig::CONTEXT_BACKOFFICE_USER_PASSWORD_RESET_REQUEST);
    }
}
