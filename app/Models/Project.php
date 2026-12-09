<?php

namespace App\Models;

use App\Contracts\Content;
use App\Traits\HasTags;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use NickDeKruijk\Leap\Traits\HasDocumentMeta;
use NickDeKruijk\Leap\Traits\HasMedia;
use NickDeKruijk\Leap\Traits\HasSections;
use NickDeKruijk\Leap\Traits\HasSlug;
use Spatie\Translatable\HasTranslations;

/**
 * Project: a hand-ordered content item — a card in a row, a filterable overview of
 * its own, and a section-based detail page each. Drag to reorder in the admin.
 */
class Project extends Model implements Content
{
    use HasDocumentMeta;
    use HasFactory;
    use HasMedia;
    use HasSections;
    use HasSlug;
    use HasTags;
    use HasTranslations;
    use SoftDeletes;

    protected $table = 'projects';

    public $translatable = ['title', 'html_title', 'slug', 'intro', 'description', 'meta'];

    protected $casts = [
        'active' => 'boolean',
        'sections' => 'array',
        'meta' => 'array',
    ];

    /**
     * The frontend set: active, in the hand-picked order.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', true)->orderBy('sort');
    }
}
