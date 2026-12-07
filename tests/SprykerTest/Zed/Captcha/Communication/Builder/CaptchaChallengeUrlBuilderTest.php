<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\Captcha\Communication\Builder;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\CaptchaLoginFormTransfer;
use Spryker\Shared\Captcha\CaptchaConfig as SharedCaptchaConfig;
use Spryker\Zed\Captcha\CaptchaConfig;
use Spryker\Zed\Captcha\Communication\Builder\CaptchaChallengeUrlBuilder;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group Captcha
 * @group Communication
 * @group Builder
 * @group CaptchaChallengeUrlBuilderTest
 * Add your own group annotations below this line
 */
class CaptchaChallengeUrlBuilderTest extends Unit
{
    protected const string CONTEXT_WITHOUT_CHALLENGE_URL = 'test_login_without_challenge_url';

    public function testFindChallengeUrlReturnsTheMerchantPortalChallengeUrlForTheMerchantPortalPasswordResetRequestContext(): void
    {
        // Arrange
        $captchaChallengeUrlBuilder = new CaptchaChallengeUrlBuilder(new CaptchaConfig());

        // Act
        $challengeUrl = $captchaChallengeUrlBuilder->findChallengeUrl(SharedCaptchaConfig::CONTEXT_MERCHANT_PORTAL_USER_PASSWORD_RESET_REQUEST);

        // Assert
        $this->assertSame('/captcha/merchant-portal-challenge?context=merchant_portal_user_password_reset_request', $challengeUrl);
    }

    public function testFindChallengeUrlReturnsNullForALoginFormWithoutChallengeUrl(): void
    {
        // Arrange
        $captchaConfigMock = $this->getMockBuilder(CaptchaConfig::class)->onlyMethods(['getLoginForms'])->getMock();
        $captchaConfigMock->method('getLoginForms')->willReturn([(new CaptchaLoginFormTransfer())->setContext(static::CONTEXT_WITHOUT_CHALLENGE_URL)]);

        // Act
        $challengeUrl = (new CaptchaChallengeUrlBuilder($captchaConfigMock))->findChallengeUrl(static::CONTEXT_WITHOUT_CHALLENGE_URL);

        // Assert
        $this->assertNull($challengeUrl);
    }
}
