<?php

namespace App\Http\Requests;

use App\Support\ContentResources;
use Illuminate\Foundation\Http\FormRequest;

class SaveContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-portfolio') ?? false;
    }

    public function rules(): array
    {
        $resource = $this->route('resource');
        [, $model, , , $singleton] = array_pad(ContentResources::get($resource), 5, false);
        $record = $singleton ? $model::find(1) : null;
        if ($id = $this->route('record')) {
            abort_if($singleton, 404);
            $record = $model::findOrFail($id);
        }

        return ContentResources::rules($resource, $record);
    }
}
