<?php

declare(strict_types=1);

namespace SilverShop\Downloads\Tests;

use SilverShop\Checkout\OrderEmailNotifier;
use SilverStripe\Dev\TestOnly;

/**
 * Remembers which download links a receipt can show at the moment it is sent.
 */
class ReceiptSpy extends OrderEmailNotifier implements TestOnly
{
    /** @var list<string> */
    public static array $links = [];

    public function sendReceipt(): bool|string
    {
        self::$links = $this->order->DownloadLinksForOrder()->column('Link');

        return true;
    }
}
