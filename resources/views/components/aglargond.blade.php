<?php

use Livewire\Component;

new class extends Component
{
    public string $gridInput = '';

    public array $parsedGrid = [];

    public int $gridSize = 0;

    public string $validationResult = '';

    public int $visibleRows = 0;

    public function countVisible(): void
    {
        $this->visibleRows = 0;
        $n = count($this->parsedGrid);
        $visible = array_fill(0, $n, array_fill(0, $n, false));

        for ($i = 0; $i < $n; $i++) {
            $leftMax = $rightMax = $topMax = $bottomMax = -1;
            for ($j = 0; $j < $n; $j++) {
                // l r
                if ($this->parsedGrid[$i][$j] > $leftMax) {
                    $visible[$i][$j] = true;
                    $leftMax = $this->parsedGrid[$i][$j];
                }
                // r l
                $r = $n - 1 - $j;
                if ($this->parsedGrid[$i][$r] > $rightMax) {
                    $visible[$i][$r] = true;
                    $rightMax = $this->parsedGrid[$i][$r];
                }
                // t b
                if ($this->parsedGrid[$j][$i] > $topMax) {
                    $visible[$j][$i] = true;
                    $topMax = $this->parsedGrid[$j][$i];
                }
                // b t
                $b = $n - 1 - $j;
                if ($this->parsedGrid[$b][$i] > $bottomMax) {
                    $visible[$b][$i] = true;
                    $bottomMax = $this->parsedGrid[$b][$i];
                }
            }
        }

        foreach ($visible as $rowIdx => $row) {
            foreach ($row as $colIdx => $v) {
                if ($v && $this->parsedGrid[$rowIdx][$colIdx] > 0) {
                    $this->visibleRows++;
                }
            }
        }
    }

    public function solve()
    {
        if ($this->parseGrid() == true) {
            $this->validationResult = 'visible rows: ';
            $this->countVisible();
        } else {
            $this->visibleRows = 0;
            $this->validationResult = 'validation failed';
        }
    }

    public function parseGrid(): bool
    {
        $rows = explode("\n", trim($this->gridInput));
        if (count($rows) !== $this->gridSize) {
            return false;
        }

        $grid = []; // <-- initialize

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

            $grid[] = array_map('intval', $cells);
        }

        $this->parsedGrid = $grid;

        return true;
    }
};
?>

<div>
    <label>N (Grid Size):</label>
    <input type="number" wire:model="gridSize" min="1" max="50">

    <br><br>

    <label>Grid:</label><br/>
    <textarea wire:model="gridInput" rows="8"></textarea>

    <br/><br/>
    <button wire:click="solve">Solve</button>

    <br/><br/>
    {{ $validationResult }}
    {{ $visibleRows }}
</div>
