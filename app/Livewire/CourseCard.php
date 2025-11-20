<?php

namespace App\Livewire;

use Livewire\Component;

class CourseCard extends Component
{
    public $title;
    public $features;
    public $price;
    public $duration;

    public function mount($title, $features, $price, $duration)
    {
        $this->title = $title;
        $this->features = $features;
        $this->price = $price;
        $this->duration = $duration;
    }

    public function register()
    {
        // Redirect ke halaman register dengan parameter kursus
        return redirect()->route('register', ['course' => $this->title]);
    }

    public function render()
    {
        return view('livewire.course-card');
    }
}
