<?php

use App\Models\Color;
use App\Models\Palette;
use Illuminate\Support\Facades\DB;

test('a color can move into another palette at the requested position', function () {
    $source = Palette::factory()->create();
    $target = Palette::factory()->create();

    $first = Color::factory()->create(['hex' => '#111111']);
    $second = Color::factory()->create(['hex' => '#222222']);
    $third = Color::factory()->create(['hex' => '#333333']);

    $source->colors()->attach($first->id, ['position' => 1]);
    $source->colors()->attach($second->id, ['position' => 2]);
    $target->colors()->attach($third->id, ['position' => 1]);

    $colorToMove = $source->colors()->where('colors.id', $first->id)->first();

    $colorToMove->moveInto($target, 0);

    expect(
        DB::table('color_palette')
            ->where('palette_id', $source->id)
            ->orderBy('position')
            ->pluck('color_id')
            ->toArray()
    )->toBe([$second->id]);

    expect(
        DB::table('color_palette')
            ->where('palette_id', $target->id)
            ->orderBy('position')
            ->get(['color_id', 'position'])
            ->map(fn ($row) => [$row->color_id, $row->position])
            ->toArray()
    )->toBe([
        [$first->id, 1],
        [$third->id, 2],
    ]);
});

test('colors can be reordered within the same palette', function () {
    $palette = Palette::factory()->create();

    $first = Color::factory()->create(['hex' => '#aaaaaa']);
    $second = Color::factory()->create(['hex' => '#bbbbbb']);

    $palette->colors()->attach($first->id, ['position' => 1]);
    $palette->colors()->attach($second->id, ['position' => 2]);

    $colorToMove = $palette->colors()->where('colors.id', $second->id)->first();

    $colorToMove->moveInto($palette, 0);

    expect(
        DB::table('color_palette')
            ->where('palette_id', $palette->id)
            ->orderBy('position')
            ->get(['color_id', 'position'])
            ->map(fn ($row) => [$row->color_id, $row->position])
            ->toArray()
    )->toBe([
        [$second->id, 1],
        [$first->id, 2],
    ]);
});
