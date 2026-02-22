<?php

namespace App\Providers;

use App\Events\AppSettingsClicked;
use App\Events\ColorPickerTriggered;
use App\Events\ContactSupportClicked;
use Native\Desktop\Contracts\ProvidesPhpIni;
use Native\Desktop\Facades\GlobalShortcut;
use Native\Desktop\Facades\Menu;
use Native\Desktop\Facades\MenuBar;
use Native\Desktop\Facades\Settings;

class NativeAppServiceProvider implements ProvidesPhpIni
{
    /**
     * Executed once the native application has been booted.
     * Use this method to open windows, register global shortcuts, etc.
     */
    public function boot(): void
    {
        MenuBar::create()
            ->withContextMenu(
                Menu::make(
                    Menu::label('Settings')
                        ->hotkey('Cmd+,')
                        ->event(AppSettingsClicked::class),
                    Menu::label('Contact Support')
                        ->event(ContactSupportClicked::class),
                    Menu::separator(),
                    Menu::quit('Quit')
                )
            )
            ->vibrancy('sidebar')
            ->alwaysOnTop(app()->environment('local'))
            ->icon(public_path('menuBarIconTemplate.png'))
            ->height(600);

        GlobalShortcut::key(Settings::get('color-picker-shortcut', 'Shift+CommandOrControl+C'))
            ->event(ColorPickerTriggered::class)
            ->register();
    }

    /**
     * Return an array of php.ini directives to be set.
     */
    public function phpIni(): array
    {
        return [
        ];
    }
}
