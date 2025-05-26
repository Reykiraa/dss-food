@props(['provider' => 'google'])

<a href="{{ route('oauth.provider', ['provider' => $provider]) }}" class="flex items-center justify-end">
    <flux:button variant="filled" type="button" class="w-full">{{ __('Log in with Google') }}</flux:button>
</a>