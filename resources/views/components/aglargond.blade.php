<?php

use Livewire\Component;

new class extends Component
{
    public string $grid = '';

    public int $gridSize = 0;

    public string $validationResult = '';

    public function solve()
    {
        if ($this->validateGrid() == true) {
            $this->validationResult = 'valid: true';
        } else {
            $this->validationResult = 'valid: false';
        }
    }

    public function validateGrid(): bool
    {
        $rows = explode("\n", trim($this->grid));
        if (count($rows) !== $this->gridSize) {
            return false;
        }

        foreach ($rows as $row) {
            $row = trim($row);
            if ($row === '') {
                return false;
            }

            $cells = explode(' ', $row);
            if (count($cells) !== $this->gridSize) {
                return false;
            }

            foreach ($cells as $cell) {
                if (! ctype_digit($cell)) {
                    return false;
                }
            }
        }

        return true;
    }
};
?>

<div>
    <label>N (Grid Size):</label>
    <input type="number" wire:model="gridSize" min="1" max="50">

    <br><br>

    <label>Grid:</label><br/>
    <textarea wire:model="grid" rows="8"></textarea>

    <br/><br/>
    <button wire:click="solve">Solve</button>

    <br/><br/>
    {{ $validationResult }}
</div>
