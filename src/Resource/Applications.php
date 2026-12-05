<?php

declare(strict_types=1);

namespace IngestVault\Resource;

use IngestVault\Application;

final class Applications extends Group
{
    public function current(): Application
    {
        return self::item(
            $this->transport->request('GET', '/applications/current'),
            Application::fromArray(...),
            'an application',
        );
    }
}
