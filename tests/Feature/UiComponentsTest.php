<?php

declare(strict_types=1);

use Illuminate\Support\HtmlString;
use Illuminate\Support\ViewErrorBag;
use Illuminate\View\ComponentAttributeBag;
use Modules\Restaurant\Tests\Support\PublicThemeTestCase;

uses(PublicThemeTestCase::class);

/**
 * Native Blade rendering with real component attributes, not source-text
 * assertions. Guards security and accessibility contracts of Trattoria UI.
 *
 * @param  array<string, mixed>  $data
 */
function renderTrattoriaUi(string $component, array $data = [], array $attributes = []): string
{
    return view('pub_theme::components.ui.'.$component, $data + [
        'slot' => new HtmlString('Test action'),
        'errors' => new ViewErrorBag(),
        'attributes' => new ComponentAttributeBag($attributes),
    ])->render();
}

it('escapes link href and keeps caller data attributes without raw tag interpolation', function (): void {
    $html = renderTrattoriaUi('button', [
        'tag' => 'a',
        'href' => '/menu" onclick="alert(1)',
    ], ['data-test' => 'safe']);

    expect($html)->toContain('href="/menu&quot; onclick=&quot;alert(1)"')
        ->toContain('data-test="safe"')
        ->not->toContain('href="/menu" onclick="alert(1)"');
});

it('preserves input optionality, placeholder, autocomplete and error-capable label', function (): void {
    $html = renderTrattoriaUi('input', [
        'label' => 'Email',
        'name' => 'email',
        'type' => 'email',
    ], ['placeholder' => 'email@example.test', 'autocomplete' => 'email']);

    expect($html)->toContain('for="email"')
        ->toContain('id="email"')
        ->toContain('name="email"')
        ->toContain('placeholder="email@example.test"')
        ->toContain('autocomplete="email"')
        ->not->toContain('autofocus')
        ->not->toContain('required');

    $required = renderTrattoriaUi('input', ['name' => 'name'], ['required' => true]);
    expect($required)->toContain('required');
});

it('renders a keyboard-focusable native checkbox inside its label', function (): void {
    $html = renderTrattoriaUi('checkbox', [
        'name' => 'privacy',
        'label' => 'Privacy',
    ], ['required' => true]);

    expect($html)->toContain('<label')
        ->toContain('type="checkbox"')
        ->toContain('sr-only')
        ->toContain('name="privacy"')
        ->toContain('Privacy')
        ->not->toContain('class="hidden peer"');
});
