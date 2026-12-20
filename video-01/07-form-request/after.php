<?php

// بعد: التحقق في FormRequest، والكنترولر بيفضل سطرين.
// الرسائل العربية وأسماء الحقول بتتكتب في placeholders() و attributes() جوه الكلاس.

// app/Http/Requests/StoreExamRequest.php
class StoreExamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Exam::class);
    }

    public function rules(): array
    {
        return [
            'title'          => ['required', 'string', 'max:255'],
            'group_id'       => ['required', 'integer', 'exists:groups,id'],
            'start_date'     => ['required', 'date', 'after:today'],
            'question_ids'   => ['required', 'array', 'min:1'],
            'question_ids.*' => ['integer', 'exists:questions,id'],
        ];
    }
}

// app/Http/Controllers/ExamController.php
public function store(StoreExamRequest $request)
{
    $exam = Exam::create($request->validated());

    return response()->json($exam, 201);
}
