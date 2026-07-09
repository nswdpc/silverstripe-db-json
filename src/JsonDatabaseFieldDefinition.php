<?php

declare(strict_types=1);

namespace ArchiPro\Silverstripe\DbJson;

/**
 * Apply this trait to your Database Schema manager so it knowns how to define json fields.
 */
trait JsonDatabaseFieldDefinition
{
    public function json(array $values): string
    {
        return "json {$values['null']}";
    }
}
