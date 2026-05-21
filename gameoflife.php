<?php

/**
 * Conway's Game of Life
 * PHP Console Implementation
 */
$rows = 25;
$cols = 25;
$grid = [];

// Initialize the grid with dead cells
for($i = 0; $i < $rows; $i++) {
    for($j = 0; $j < $cols; $j++) {
        $grid[$i][$j] = 0;
    }
}

// Set up a simple glider pattern
$grid[10][11] = 1;
$grid[11][12] = 1;
$grid[12][10] = 1;
$grid[12][11] = 1;
$grid[12][12] = 1;

// Function to count live neighbors
function countLiveNeighbors(array $grid, int $x, int $y): int {
    $count = 0;
    for($i = -1; $i <= 1; $i++) {
        for($j = -1; $j <= 1; $j++) {
            if($i == 0 && $j == 0) {
                continue; // Skip the current cell
            }
            
            if(isset($grid[$x + $i][$y + $j]) && $grid[$x + $i][$y + $j] == 1) {
                $count++;
            }
        }
    }
    return $count;
}

// Function to compute the next generation
function nextGeneration(array $grid): array {
    $newGrid = [];
    for($i = 0; $i < count($grid); $i++) {
        for($j = 0; $j < count($grid[0]); $j++) {
            $liveNeighbors = countLiveNeighbors($grid, $i, $j);
            if($grid[$i][$j] == 1) {
                if($liveNeighbors < 2 || $liveNeighbors > 3) {
                    $newGrid[$i][$j] = 0;
                } else {
                    $newGrid[$i][$j] = 1;
                }
            } else {
                if($liveNeighbors == 3) {
                    $newGrid[$i][$j] = 1;
                } else {
                    $newGrid[$i][$j] = 0;
                }
            }
        }
    }
    return $newGrid;
}

// Function to print the grid
function printGrid(array $grid): void {
    // Print the grid to the console
    for($i = 0; $i < count($grid); $i++) {
        for($j = 0; $j < count($grid[0]); $j++) {
            echo $grid[$i][$j] == 1 ? 'O ' : '. ';
        }
        echo "\n";
    }
}

// Run the Game of Life for 10 generations
for($gen = 0; $gen < 10; $gen++) {
    echo "Generation: " . ($gen + 1) . "\n";
    printGrid($grid);
    echo "\n";

    $grid = nextGeneration($grid);
}

?>
