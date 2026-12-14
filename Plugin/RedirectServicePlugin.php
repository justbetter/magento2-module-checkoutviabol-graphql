<?php

namespace JustBetter\CheckoutViaBolGraphQl\Plugin;

use Bol\CheckoutViaBol\Service\RedirectService;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Controller\ResultInterface;
use Magento\Store\Model\ScopeInterface;

class RedirectServicePlugin
{
    /**
     * RedirectServicePlugin constructor.
     *
     * @param ScopeConfigInterface $scopeConfig
     */
    public function __construct(
        private readonly ScopeConfigInterface $scopeConfig,
    ) {
    }

    /**
     * Redirect to the configured success path instead of the cart.
     *
     * @param RedirectService $subject
     * @param callable        $proceed
     * @param string          $message
     *
     * @return ResultInterface
     */
    public function aroundRedirectToCartWithSuccessMessage(RedirectService $subject, callable $proceed, string $message): ResultInterface
    {
        $path = trim((string)$this->scopeConfig->getValue('payment/cvb_graphql/success_path', ScopeInterface::SCOPE_STORE), '/');
        if ($path === '') {
            return $proceed($message);
        }

        return $subject->createRedirect('/' . $path);
    }
}
