<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Form Request: StoreTaskReguest
 * 
 * In Laravel, Form Requests isolate validation and authorization rules
 * away from the controller, keeping controllers clean and focused ("Thin Controller").
 */
class StoreTaskReguest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * Return true because auth middleware on the route already guarantees the user is logged in.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Title is required, must be string, and maximum 255 characters
            'title' => ['required', 'string', 'max:255'],

            // Description is optional (can be null/empty), but if provided must be a string
            'description' => ['nullable', 'string'],

            // Status is required and must strictly match one of the allowed values: 'pending' or 'completed'
            'status' => ['required', 'in:pending,completed'],
        ];
    }
}
