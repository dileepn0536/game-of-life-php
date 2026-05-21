# Conway's Game of Life - PHP Implementation

This project is a PHP console-based implementation of Conway's Game of Life using a 25x25 grid.

## Features

* 25x25 universe grid
* Alive and dead cell states
* Conway's Game of Life rules implementation
* Glider pattern initialization
* Console-based output
* Multiple generation simulation

## Rules Implemented

1. Any live cell with fewer than two live neighbours dies (underpopulation).
2. Any live cell with two or three live neighbours survives.
3. Any live cell with more than three live neighbours dies (overcrowding).
4. Any dead cell with exactly three live neighbours becomes alive (reproduction).

## How to Run

```bash id="readmebash"
php gameoflife.php
```

## Output

* `O` represents alive cells
* `.` represents dead cells

## Approach

* Initialize a 25x25 grid with dead cells.
* Add a glider pattern to the grid.
* Count live neighbours for each cell.
* Apply Conway's Game of Life rules.
* Generate and print the next generation in the console.
