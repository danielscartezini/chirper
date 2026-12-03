@props(['chirp'])

@once
    <h1 class="text-3xl font-bold mt-8">Latest Chirps</h1>
@endonce

<div class="card bg-base-100 shadow mt-6">
    <div class="card-body">
        <div class="flex items-start">
            @if ($chirp->user)
                <div class="avatar shrink-0" style="margin-right: 16px;">
                    <div class="size-10 rounded-full">
                        <img src="https://avatars.laravel.cloud/{{ urlencode($chirp->user->email) }}"
                            alt="{{ $chirp->user->name }}'s avatar" class="rounded-full" />
                    </div>
                </div>
            @else
                <div class="avatar placeholder shrink-0" style="margin-right: 16px;">
                    <div class="size-10 rounded-full">
                        <img src="https://avatars.laravel.cloud/f61123d5-0b27-434c-a4ae-c653c7fc9ed6?vibe=stealth"
                            alt="Anonymous avatar" class="rounded-full" />
                    </div>
                </div>
            @endif

            <div class="min-w-0 flex-1">
                <div class="flex items-center space-x-1">
                    <span class="text-sm font-semibold">
                        {{ $chirp->user ? $chirp->user->name : 'Anonymous' }}
                    </span>
                    <span class="text-base-content/60">·</span>
                    <span class="text-sm text-base-content/60">
                        {{ $chirp->created_at->diffForHumans() }}
                    </span>
                </div>

                <p class="mt-1">
                    {{ $chirp->message }}
                </p>
            </div>
        </div>
    </div>
</div>