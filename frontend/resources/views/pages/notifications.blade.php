<x-layouts.main title="Notifications | Gather">
    <x-atoms.navbar />

    <main class="notifications-page">
        <section class="notifications-panel" aria-labelledby="notifications-heading">
            <div class="notifications-heading">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-semibold text-[#0866ff]">STAY IN THE LOOP</p>
                        <h1 id="notifications-heading" class="mt-1 text-2xl font-bold">Notifications</h1>
                    </div>
                    <button type="button" class="notifications-read-all" data-notifications-read-all>Mark all as read</button>
                </div>
                <div class="mt-5 flex items-center justify-between border-b border-[#e4e6eb]">
                    <div class="flex gap-2" role="tablist" aria-label="Notification filters">
                        <button type="button" class="notification-tab is-active" role="tab" aria-selected="true" data-notification-filter="all">All</button>
                        <button type="button" class="notification-tab" role="tab" aria-selected="false" data-notification-filter="unread">Unread <span class="inbox-unread-count" data-notification-unread-count>3</span></button>
                    </div>
                    <button type="button" class="text-sm font-semibold text-[#0866ff] hover:underline" data-notification-preferences>Preferences</button>
                </div>
            </div>

            <div class="notifications-list" data-notifications-list>
                <article class="notification-item is-unread" data-notification data-unread="true">
                    <span class="notification-avatar avatar-sky">M</span>
                    <div class="notification-copy">
                        <p><strong>Marcus Chen</strong> commented on your photo: <span>“This view is incredible!”</span></p>
                        <time datetime="2026-12-01T04:30:00+07:00">12 minutes ago</time>
                    </div>
                    <span class="notification-dot" aria-label="Unread"></span>
                    <button type="button" class="notification-options" aria-label="Mark notification as read" data-notification-read>···</button>
                </article>
                <article class="notification-item is-unread" data-notification data-unread="true">
                    <span class="notification-avatar avatar-violet">S</span>
                    <div class="notification-copy">
                        <p><strong>Sophia Patel</strong> and <strong>4 others</strong> reacted to your post.</p>
                        <time datetime="2026-12-01T03:50:00+07:00">52 minutes ago</time>
                    </div>
                    <span class="notification-dot" aria-label="Unread"></span>
                    <button type="button" class="notification-options" aria-label="Mark notification as read" data-notification-read>···</button>
                </article>
                <article class="notification-item is-unread" data-notification data-unread="true">
                    <span class="notification-avatar avatar-emerald">HG</span>
                    <div class="notification-copy">
                        <p><strong>Home Gardeners</strong> has a new post from Mia Thompson.</p>
                        <time datetime="2026-12-01T02:25:00+07:00">2 hours ago</time>
                    </div>
                    <span class="notification-dot" aria-label="Unread"></span>
                    <button type="button" class="notification-options" aria-label="Mark notification as read" data-notification-read>···</button>
                </article>
                <article class="notification-item" data-notification data-unread="false">
                    <span class="notification-avatar avatar-amber">A</span>
                    <div class="notification-copy">
                        <p><strong>Amanda Lee</strong> invited you to join <strong>Weekend Photography</strong>.</p>
                        <time datetime="2026-11-30T17:10:00+07:00">Yesterday at 5:10 PM</time>
                    </div>
                    <button type="button" class="notification-options" aria-label="Notification options">···</button>
                </article>
                <article class="notification-item" data-notification data-unread="false">
                    <span class="notification-avatar avatar-rose">J</span>
                    <div class="notification-copy">
                        <p><strong>Jordan Rivera</strong> mentioned you in a comment.</p>
                        <time datetime="2026-11-29T11:40:00+07:00">2 days ago</time>
                    </div>
                    <button type="button" class="notification-options" aria-label="Notification options">···</button>
                </article>
                <p class="inbox-empty hidden" data-notification-empty>You're all caught up.</p>
            </div>
        </section>
    </main>
</x-layouts.main>
