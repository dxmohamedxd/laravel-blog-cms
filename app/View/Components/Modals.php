<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Modals extends Component
{
    /**
     * Create a new component instance.
     */
    public $id;
    public $title;
    public $size;
    public function __construct($id,$title,$size='modal-md')
    {
        $this->id=$id;
        $this->title=$title;
        $this->size=$size;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.modal-bootstrap');
    }
}
