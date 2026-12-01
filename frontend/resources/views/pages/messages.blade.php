<x-layouts.main title="Messages | Gather">
    <x-atoms.navbar />

    <main class="inbox-page">
        <section class="inbox-shell" aria-label="Messages">
            <aside class="inbox-list-panel">
                <div class="inbox-panel-heading">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-[#0866ff]">YOUR COMMUNITY</p>
                            <h1 class="mt-1 text-2xl font-bold">Messages</h1>
                        </div>
                        <button type="button" class="inbox-new-button" aria-label="Start a new message" data-message-new>＋</button>
                    </div>
                    <label class="inbox-search">
                        <svg aria-hidden="true" class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4"></path></svg>
                        <input type="search" placeholder="Search conversations" aria-label="Search conversations" data-conversation-search>
                    </label>
                    <div class="mt-4 flex gap-2">
                        <button type="button" class="inbox-filter is-active" aria-pressed="true" data-inbox-filter="all">All</button>
                        <button type="button" class="inbox-filter" aria-pressed="false" data-inbox-filter="unread">Unread <span class="inbox-unread-count" data-inbox-unread-count>2</span></button>
                    </div>
                </div>

                <div class="inbox-conversation-list" data-conversation-list>
                    <button type="button" class="conversation-item is-selected" aria-pressed="true" data-conversation data-name="Amanda Lee" data-initial="A" data-color="amber" data-status="Active now" data-preview="That sounds like a perfect weekend plan!" data-unread="false">
                        <span class="conversation-avatar avatar-amber">A</span>
                        <span class="conversation-copy"><span class="conversation-name">Amanda Lee</span><span class="conversation-preview">That sounds like a perfect weekend plan!</span></span>
                        <span class="conversation-time">2m</span>
                    </button>
                    <button type="button" class="conversation-item" aria-pressed="false" data-conversation data-name="Marcus Chen" data-initial="M" data-color="sky" data-status="Active 12 minutes ago" data-preview="I’ll send you the photos tonight." data-unread="true">
                        <span class="conversation-avatar avatar-sky">M</span>
                        <span class="conversation-copy"><span class="conversation-name">Marcus Chen</span><span class="conversation-preview">I’ll send you the photos tonight.</span></span>
                        <span class="conversation-time">18m</span>
                    </button>
                    <button type="button" class="conversation-item" aria-pressed="false" data-conversation data-name="Sophia Patel" data-initial="S" data-color="violet" data-status="Active 1 hour ago" data-preview="Thanks for sharing the recipe!" data-unread="false">
                        <span class="conversation-avatar avatar-violet">S</span>
                        <span class="conversation-copy"><span class="conversation-name">Sophia Patel</span><span class="conversation-preview">Thanks for sharing the recipe!</span></span>
                        <span class="conversation-time">1h</span>
                    </button>
                    <button type="button" class="conversation-item" aria-pressed="false" data-conversation data-name="Jordan Rivera" data-initial="J" data-color="emerald" data-status="Active yesterday" data-preview="See everyone at the trailhead 🌿" data-unread="true">
                        <span class="conversation-avatar avatar-emerald">J</span>
                        <span class="conversation-copy"><span class="conversation-name">Jordan Rivera</span><span class="conversation-preview">See everyone at the trailhead 🌿</span></span>
                        <span class="conversation-time">1d</span>
                    </button>
                    <p class="inbox-empty hidden" data-conversation-empty>No conversations match your search.</p>
                </div>
            </aside>

            <section class="inbox-thread" aria-label="Conversation with Amanda Lee">
                <header class="thread-heading">
                    <span class="conversation-avatar avatar-amber" data-thread-avatar>A</span>
                    <div class="min-w-0 flex-1">
                        <h2 class="truncate font-bold" data-thread-name>Amanda Lee</h2>
                        <p class="text-xs text-[#65676b]" data-thread-status>Active now</p>
                    </div>
                    <button type="button" class="thread-icon-button" aria-label="More conversation options">···</button>
                </header>

                <div class="thread-messages" role="log" aria-live="polite" aria-label="Conversation messages" data-thread-messages>
                    <p class="thread-date">Today, 10:42 AM</p>
                    <div class="thread-message-row">
                        <span class="conversation-avatar avatar-amber conversation-avatar--small" aria-hidden="true">A</span>
                        <p class="thread-bubble thread-bubble--incoming">Have you picked a place for the weekend walk?</p>
                    </div>
                    <div class="thread-message-row thread-message-row--outgoing">
                        <p class="thread-bubble thread-bubble--outgoing">Not yet! Maybe somewhere with a nice view.</p>
                    </div>
                    <div class="thread-message-row">
                        <span class="conversation-avatar avatar-amber conversation-avatar--small" aria-hidden="true">A</span>
                        <p class="thread-bubble thread-bubble--incoming">That sounds like a perfect weekend plan!</p>
                    </div>
                </div>

                <form class="thread-composer" data-message-form>
                    <label class="sr-only" for="message-text">Write a message</label>
                    <input id="message-text" name="message" type="text" maxlength="1000" placeholder="Write a message..." autocomplete="off" required data-message-input>
                    <button type="submit" class="thread-send-button" aria-label="Send message">
                        <svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="currentColor"><path d="M3 20.5 22 12 3 3.5v6.6l13 1.9-13 1.9v6.6Z"></path></svg>
                    </button>
                </form>
            </section>
        </section>
    </main>
</x-layouts.main>
