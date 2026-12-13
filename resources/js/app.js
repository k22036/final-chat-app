import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

window.addEventListener('DOMContentLoaded', () => {
    const chatThread = document.getElementById('chat-thread');
    const messageInput = document.getElementById('message-content');

    if (chatThread) {
        chatThread.scrollTop = chatThread.scrollHeight;
    }

    if (messageInput) {
        const maxHeight = 130;
        const resizeMessageInput = () => {
            messageInput.style.height = 'auto';
            messageInput.style.height = `${Math.min(messageInput.scrollHeight, maxHeight)}px`;
            messageInput.style.overflowY = messageInput.scrollHeight > maxHeight ? 'auto' : 'hidden';
        };

        messageInput.addEventListener('input', resizeMessageInput);
        messageInput.addEventListener('keydown', (event) => {
            const isSendShortcut = event.key === 'Enter' && (event.ctrlKey || event.metaKey);

            if (!isSendShortcut) {
                return;
            }

            event.preventDefault();

            if (messageInput.value.trim() !== '') {
                messageInput.form?.requestSubmit();
            }
        });
        resizeMessageInput();
    }
});
