<?php

// بعد: Resource بيحدد الشكل اللي الفرونت بيشوفه، وبيفصل الـ API عن شكل الجدول.

// app/Http/Resources/StudentResource.php
class StudentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'    => $this->id,
            'name'  => $this->name,
            'grade' => $this->whenLoaded('grade', fn () => $this->grade->name),
            'phone' => $this->when($request->user()?->isAdmin(), $this->phone),
        ];
    }
}

// routes/api.php
Route::apiResource('students', StudentController::class);
// وده بيولّد: index, store, show, update, destroy — من غير create و edit لأنهم شاشات ويب.

// app/Http/Controllers/StudentController.php
public function index()
{
    return StudentResource::collection(Student::with('grade')->paginate(20));
}
