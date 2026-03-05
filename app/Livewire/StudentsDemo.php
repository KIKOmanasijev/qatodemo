<?php

namespace App\Livewire;

use App\Models\Student;
use Livewire\Attributes\Computed;
use Livewire\Component;

class StudentsDemo extends Component
{
    public string $student_first_name = '';

    public string $student_last_name = '';

    /**
     * Add a new student. Intentionally sends wrong payload keys
     * (student_first_name / student_last_name) instead of first_name / last_name.
     */
    public function addStudent(): void
    {
        $this->validate([
            'student_first_name' => ['required', 'string', 'max:255'],
            'student_last_name' => ['required', 'string', 'max:255'],
        ]);

        // Intentionally wrong: sending student_first_name/student_last_name
        // instead of first_name/last_name as expected by the Student model.
        Student::create([
            'student_first_name' => $this->student_first_name,
            'student_last_name' => $this->student_last_name,
        ]);

        $this->reset(['student_first_name', 'student_last_name']);
    }

    #[Computed]
    public function students()
    {
        return Student::query()->orderBy('created_at', 'desc')->get();
    }

    public function render()
    {
        return view('livewire.students-demo');
    }
}
