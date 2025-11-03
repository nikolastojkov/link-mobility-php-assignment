<?php

namespace App\Services;

final class GridSolvingService
{
    // TODO: treba da proveruva i brojot da ne e pogolem od 1000 mislam, proveri vezba
    public function validate(
        string $gridStringInput,
        int $gridSize
    ): bool {
        $rows = explode("\n", trim($gridStringInput));

        if (count($rows) !== $gridSize) {
            return false;
        }

        foreach ($rows as $row) {
            $cells = preg_split('/\s+/', trim($row));

            if (count($cells) !== $gridSize) {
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

    public function parse(
        string $gridStringInput,
    ): array {
        $rows = explode("\n", trim($gridStringInput));

        return array_map(
            fn ($row) => array_map('intval', preg_split('/\s+/', trim($row))),
            $rows
        );
    }

    public function countVisibleAlgo(
        array $parsedGridArray
    ): int {
        $visibleRows = 0;
        $n = count($parsedGridArray);
        $visible = array_fill(0, $n, array_fill(0, $n, false));

        for ($i = 0; $i < $n; $i++) {
            $leftMax = $rightMax = $topMax = $bottomMax = -1;

            for ($j = 0; $j < $n; $j++) {
                // l r
                if ($parsedGridArray[$i][$j] > $leftMax) {
                    $visible[$i][$j] = true;
                    $leftMax = $parsedGridArray[$i][$j];
                }
                // r l
                $r = $n - 1 - $j;

                if ($parsedGridArray[$i][$r] > $rightMax) {
                    $visible[$i][$r] = true;
                    $rightMax = $parsedGridArray[$i][$r];
                }
                // t b
                if ($parsedGridArray[$j][$i] > $topMax) {
                    $visible[$j][$i] = true;
                    $topMax = $parsedGridArray[$j][$i];
                }
                // b t
                $b = $n - 1 - $j;

                if ($parsedGridArray[$b][$i] > $bottomMax) {
                    $visible[$b][$i] = true;
                    $bottomMax = $parsedGridArray[$b][$i];
                }
            }
        }

        foreach ($visible as $rowIdx => $row) {
            foreach ($row as $colIdx => $v) {
                if ($v && $parsedGridArray[$rowIdx][$colIdx] > 0) {
                    $visibleRows++;
                }
            }
        }

        return $visibleRows;
    }
}
