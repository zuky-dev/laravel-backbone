<?php

namespace App\Core\Models\Logs\Telescope;

use App\Core\Traits\ModelTrait;
use App\Core\Models\Logs\BaseModel;
use App\Core\Constants\Model\SortConstants;
use Laravel\Telescope\Storage\EntryModel;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tag extends BaseModel
{
    use ModelTrait;

    protected $table = 'telescope_entries_tags';

    protected $fillable = [
        'entry_uuid',
        'tag',
    ];

    protected $dateFormat = 'd.m.Y H:i';
}
