<?php

// قبل: التحقق جوه الكنترولر. بيتكرر في كل ميثود، والكنترولر بيبقى طويل ومش قابل لإعادة الاستخدام.
public function store(Request $request)
{
    $data = $request->validate([
        'title'       => ['required', 'string', 'max:255'],
        'group_id'    => ['required', 'integer', 'exists:groups,id'],
        'start_date'  => ['required', 'date', 'after:today'],
        'question_ids' => ['required', 'array', 'min:1'],
        'question_ids.*' => ['integer', 'exists:questions,id'],
    ]);

    $exam = Exam::create($data);

    return response()->json($exam, 201);
}
