document.addEventListener('DOMContentLoaded', () => {
    const aiToggle = document.querySelector('.ai-toggle');
    const aiChat = document.getElementById('aiChat');
    const chatMessages = document.getElementById('chatMessages');
    const aiInput = document.getElementById('aiInput');
    const sendMessage = document.getElementById('sendMessage');
    const searchInput = document.getElementById('searchInput');
    const searchButton = document.getElementById('searchButton');

    // Toggle AI chat
    aiToggle.addEventListener('click', () => {
        aiChat.style.display = aiChat.style.display === 'none' ? 'block' : 'none';
    });

    // Handle sending messages
    function sendUserMessage() {
        const message = aiInput.value.trim();
        if (message) {
            // Add user message to chat
            addMessage(message, 'user');
            aiInput.value = '';

            // Simulate AI response (replace with actual AI integration)
            setTimeout(() => {
                const response = generateAIResponse(message);
                addMessage(response, 'ai');
            }, 1000);
        }
    }

    // Add message to chat
    function addMessage(text, type) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${type}-message`;
        
        if (type === 'ai') {
            const icon = document.createElement('i');
            icon.className = 'fas fa-robot';
            messageDiv.appendChild(icon);
        }
        
        const messageText = document.createElement('p');
        messageText.textContent = text;
        messageDiv.appendChild(messageText);
        
        chatMessages.appendChild(messageDiv);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    // Generate AI response (replace with actual AI integration)
    function generateAIResponse(message) {
        const responses = {
            'hello': 'Hello! How can I help you find study materials today?',
            'notes': 'I can help you find notes for various subjects. Which subject are you interested in?',
            'videos': 'We have video lectures available for many topics. What would you like to learn about?',
            'model papers': 'I can help you find model papers and practice questions. Which subject are you preparing for?'
        };

        // Simple keyword matching (replace with actual AI processing)
        const lowerMessage = message.toLowerCase();
        for (const [key, value] of Object.entries(responses)) {
            if (lowerMessage.includes(key)) {
                return value;
            }
        }

        return "I'm here to help you find educational resources. Could you please be more specific about what you're looking for?";
    }

    // Event listeners
    sendMessage.addEventListener('click', sendUserMessage);
    aiInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            sendUserMessage();
        }
    });

    // Handle regular search
    searchButton.addEventListener('click', () => {
        const searchTerm = searchInput.value.trim();
        if (searchTerm) {
            // Implement search functionality
            console.log('Searching for:', searchTerm);
        }
    });

    searchInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            searchButton.click();
        }
    });
}); 