<?php

use App\Actions\PickColor;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;

it('dispatches event when color is picked', function () {
    Http::fake();

    $color = fake()->hexColor;

    $this->mock(PickColor::class)
        ->shouldReceive('__invoke')
        ->once()
        ->andReturn($color);

    Livewire::test('toolbar')
        ->call('pickColor')
        ->assertHasNoErrors()
        ->assertDispatched('color-picked', color: $color);
});
