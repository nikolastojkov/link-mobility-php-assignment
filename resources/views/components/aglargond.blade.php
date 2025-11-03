<?php

use Livewire\Component;
use App\Services\GridSolvingService;

new class extends Component
{
    public string $gridInput = '';

    public int $gridSize = 0;

    public string $validationMessage = '';

    public bool $validationResult = false;

    public int $visibleRows = 0;

    public function solve(GridSolvingService $service)
    {
        if ($service->validate($this->gridInput, $this->gridSize) === true) {
            $this->validationMessage = 'Grid validation successful!';
            $this->validationResult = true;

            $parsedGrid = $service->parse($this->gridInput);
            $this->visibleRows = $service->countVisibleAlgo($parsedGrid);
        } else {
            $this->visibleRows = 0;
            $this->validationResult = false;
            $this->validationMessage = 'Grid validation failed!';
        }
    }
};
?>

<div class="min-h-screen flex items-center justify-center bg-blue-50 p-4">
    <div class="w-full max-w-md bg-white shadow-xl rounded-xl p-6 space-y-4 border border-blue-100">
        <h2 class="text-2xl font-semibold text-blue-700 text-center">Grid Visibility Checker</h2>

        <div class="space-y-2">
            <label class="block text-blue-600 font-medium text-lg">Grid Size</label>
            <input type="number" wire:model="gridSize" min="1" max="50" class="w-full border border-blue-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-400 text-lg">
        </div>

        <div class="space-y-2">
            <label class="block text-blue-600 font-medium text-lg">Grid</label>
            <textarea wire:model="gridInput" rows="8" class="w-full border border-blue-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-400 text-lg"></textarea>
        </div>

        <button wire:click="solve" class="w-full bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 rounded-lg shadow text-lg transition">
            Solve
        </button>

        @if(!empty($gridInput))
            <div class="text-center p-3 rounded-lg text-lg font-medium {{ $validationResult ? 'bg-green-100 text-green-600 border border-green-300' : 'bg-red-100 text-red-600 border border-red-300' }}">
                {{ $validationMessage }}
            </div>
        @endif

        @if($visibleRows)
            <div class="text-center text-blue-700 font-semibold text-xl">
                Visible Rows: {{ $visibleRows }}
            </div>
        @endif

    </div>
</div>