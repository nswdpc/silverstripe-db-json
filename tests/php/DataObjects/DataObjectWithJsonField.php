<?php

declare(strict_types=1);

namespace ArchiPro\Silverstripe\DbJson\Tests\DataObjects;

use SilverStripe\Dev\TestOnly;
use SilverStripe\ORM\DataObject;
use ArchiPro\Silverstripe\DbJson\DBJson;

class DataObjectWithJsonField extends DataObject implements TestOnly
{
    private static string $table_name = 'DataObjectWithJsonField';

    private static array $db = [
        'JSON' => DBJson::class,
    ];

    #[\Override]
    public function requireTable()
    {
        return parent::requireTable();
    }
}
