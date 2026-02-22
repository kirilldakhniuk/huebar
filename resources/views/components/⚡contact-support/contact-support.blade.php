<div>
    <flux:header class="justify-center draggable-header">
        <flux:heading size="lg">
            {{ __('Contact Support') }}
        </flux:heading>
    </flux:header>

    <flux:main class="surface-base p-4">
        @if($sent)
            <div class="card p-4 text-center">
                <flux:icon.check-circle class="size-10 text-green-400 mx-auto mb-3" />

                <flux:heading size="sm" class="mb-1">
                    {{ __('Message sent') }}
                </flux:heading>

                <flux:text size="sm" class="text-muted">
                    {{ __('We\'ll get back to you as soon as possible.') }}
                </flux:text>
            </div>
        @else
            <div class="card p-4 space-y-3">
                <flux:input
                    wire:model="subject"
                    label="{{ __('Subject') }}"
                    placeholder="{{ __('What is this about?') }}"
                    size="sm"
                />

                <flux:textarea
                    wire:model="message"
                    label="{{ __('Message') }}"
                    placeholder="{{ __('Describe your issue or feedback...') }}"
                    rows="6"
                />

                <div class="flex pt-1">
                    <flux:spacer />

                    <flux:button wire:click="send" size="sm">
                        {{ __('Send') }}
                    </flux:button>
                </div>
            </div>
        @endif
    </flux:main>
</div>
