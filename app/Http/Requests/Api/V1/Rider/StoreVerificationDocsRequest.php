<?php

namespace App\Http\Requests\Api\v1\Rider;

use App\Models\RequiredDocument;
use Illuminate\Foundation\Http\FormRequest;

class StoreVerificationDocsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        $rules = [
            'documents' => ['required', 'array'],
            'documents.*.id' => ['required', 'exists:required_documents,id'],
            'documents.*.value' => ['required'],
        ];

        // Fetch all possible required documents from the database.
        $requiredDocuments = RequiredDocument::all()->keyBy('id');

        // Dynamically add rules based on the document type.
        foreach ($this->input('documents', []) as $index => $document) {
            if (isset($document['id']) && $requiredDoc = $requiredDocuments->get($document['id'])) {
                $key = "documents.{$index}.value";

                switch ($requiredDoc->type) {
                    case 'image':
                        $rules[$key] = ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'];
                        break;
                    case 'number':
                        $rules[$key] = ['required', 'numeric'];
                        break;
                    case 'text':
                        $rules[$key] = ['required', 'string', 'max:255'];
                        break;
                }
            }
        }

        return $rules;
    }
}
