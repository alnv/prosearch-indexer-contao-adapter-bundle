<?php

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Models;

use Contao\Model;

/**
 *
 */
class IndicesModel extends Model
{

    protected static $strTable = 'tl_indices';

    public function markContentChanged(?int $now = null): void
    {
        // Contao timestamps have second precision; an edit must remain newer than its upload.
        $this->tstamp = max($now ?? time(), (int) $this->last_indexed + 1, (int) $this->tstamp + 1);
    }

    public static function findByUrl(string $strUrl): null|Model
    {
        $t = static::$strTable;
        $arrColumns = ["$t.url=?"];

        return static::findOneBy($arrColumns, [$strUrl], []);
    }
}