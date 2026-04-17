<div
    x-data="{ messages: $wire.entangle('messages') }"
    x-init="@this.on('alertAdded', () => { setTimeout(() => { messages.pop(); }, 100); }), console.log('I\'m being initialized!')"
    class="toast-container position-absolute p-3 position-fixed bottom-0 end-0"
    :class="location"
    style="z-index: 1050;"
>
    <template x-for="message in messages" :key="message.id">
        <div
            class="toast show"
            :class="message.type"
            style="opacity: 100% !important;"
        >

            <div class="toast-header">
                <i :class="message.icon" class="icon rounded me-2"></i>
                <strong class="me-auto" x-text="message.title"></strong>
                <small x-text="message.secondary"></small>
                <button type="button" class="btn-close text-black" aria-label="Close" @click="$wire.removeMessage(message.id)"></button>
            </div>
            <div class="toast-body" x-text="message.message"></div>
        </div>
    </template>
</div>
