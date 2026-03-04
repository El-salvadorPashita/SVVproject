<?php

declare(strict_types=1);

namespace App\DataTables;

use App\Models\Food;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTablesEditor;

/**
 * @extends DataTablesEditor<Food>
 */
class FoodDataTableEditor extends DataTablesEditor
{
    protected $model = Food::class;

    /**
     * Get create action validation rules.
     */
    public function createRules(): array
    {
        return [
            'price' => 'required',
            'name' => 'required|name|unique:foods',
            'end_date' => 'required',
        ];
    }

    /**
     * Get edit action validation rules.
     */
    public function editRules(Model $model): array
    {
        return [
            'price' => 'sometimes|required',
            'name' => 'sometimes|required|name'.Rule::unique($model->getTable())->ignore($model->getKey()),
            'end_date' => 'sometimes|required',
        ];
    }

    /**
     * Get remove action validation rules.
     */
    public function removeRules(Model $model): array
    {
        return [];
    }

    /**
     * Event hook that is fired after `creating` and `updating` hooks, but before
     * the model is saved to the database.
     */
    public function saving(Model $model, array $data): array
    {
       
        return $data;
    }

    /**
     * Event hook that is fired after `created` and `updated` events.
     */
    public function saved(Model $model, array $data): Model
    {
        // do something after saving the model

        return $model;
    }
}
