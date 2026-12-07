<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Yves\Captcha\Plugin\CustomerPage;

use Spryker\Shared\Captcha\CaptchaConfig as SharedCaptchaConfig;
use Spryker\Yves\Kernel\AbstractPlugin;
use SprykerShop\Yves\CustomerPageExtension\Dependency\Plugin\CustomerForgottenPasswordFormExpanderPluginInterface;
use Symfony\Component\Form\FormBuilderInterface;

/**
 * @method \Spryker\Yves\Captcha\CaptchaFactory getFactory()
 * @method \Spryker\Yves\Captcha\CaptchaConfig getConfig()
 */
class CustomerForgottenPasswordFormCaptchaExpanderPlugin extends AbstractPlugin implements CustomerForgottenPasswordFormExpanderPluginInterface
{
    /**
     * {@inheritDoc}
     * - Adds the CAPTCHA field with the `storefront_customer_password_reset_request` context to the Storefront customer forgotten password form.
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
            ->expand($builder, SharedCaptchaConfig::CONTEXT_STOREFRONT_CUSTOMER_PASSWORD_RESET_REQUEST);
    }
}
