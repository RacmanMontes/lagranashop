<?php

namespace App\Livewire;

use App\Models\CellphonePart;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('components.layout')]
class Report extends Component
{
    public $parts; 

    public function mount()
    {
        $this->loadParts(); 
    }

    public function loadParts()
    {
        $this->parts = CellphonePart::all();
    }

    public function increase($id)
    {
        $part = CellphonePart::find($id);

        if ($part) {
            $part->quantity += 1;
            $part->save();
        }

        $this->loadParts(); 
    }

   public function render()
{
    return view('livewire.report', [
        'parts' => CellphonePart::all(),
    ]);
}

}
