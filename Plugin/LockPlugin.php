<?php

namespace JustBetter\CheckoutViaBolGraphQl\Plugin;

use Magento\Framework\App\ActionInterface;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Lock\LockManagerInterface;

class LockPlugin
{
    private const LOCK_NAME = 'cvb_graphql_order_success';

    public function __construct(
        private readonly LockManagerInterface $lockManager,
    ) {
    }

    public function aroundExecute(ActionInterface $subject, callable $proceed): ResultInterface|ResponseInterface
    {
        if (!$this->lockManager->lock(self::LOCK_NAME, 30)) {
            return $proceed();
        }

        try {
            return $proceed();
        } finally {
            $this->lockManager->unlock(self::LOCK_NAME);
        }
    }
}
