<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class SignupForm extends Model
{
    protected $fillable = [
        'name',
        'heading',
        'intro',
        'button_label',
        'tags_heading',
        'statements_heading',
        'success_message',
        'tags',
        'assigned_tags',
        'statements',
    ];

    protected $casts = [
        'tags' => 'array',
        'assigned_tags' => 'array',
        'statements' => 'array',
    ];

    /**
     * The tags this form offers, in the order the editor arranged them.
     *
     * Reads through the models' enabled scope, so a tag Spektrix has stopped
     * publishing drops out of the form without the selection being lost.
     */
    public function selectedTags(): Collection
    {
        return $this->orderBySelection(
            SpektrixTag::whereIn('id', $this->tags ?? [])->get(),
            $this->tags ?? []
        );
    }

    /**
     * Ids of the tags every submission receives without the visitor choosing
     * them. Filtered through the enabled scope like the offered tags, so a tag
     * Spektrix has stopped publishing is quietly skipped rather than erroring.
     *
     * @return array<int, string>
     */
    public function assignedTagIds(): array
    {
        if (empty($this->assigned_tags)) {
            return [];
        }

        return SpektrixTag::whereIn('id', $this->assigned_tags)->pluck('id')->all();
    }

    public function selectedStatements(): Collection
    {
        return $this->orderBySelection(
            SpektrixStatement::whereIn('id', $this->statements ?? [])->get(),
            $this->statements ?? []
        );
    }

    /**
     * Restore the editor's ordering, which whereIn() does not preserve.
     */
    protected function orderBySelection(Collection $models, array $ids): Collection
    {
        return $models
            ->sortBy(fn (Model $model) => array_search($model->getKey(), $ids))
            ->values();
    }
}
