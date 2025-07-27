import nltk
from nltk.chat.util import Chat, reflections

# Sample pairs of patterns and responses
pairs = [
    [
        r"hi|hello|hey",
        ["Hello!", "Hi there!", "Hey!"]
    ],
    [
        r"what is your name ?",
        ["I am a chatbot created by you!"]
    ],
    [
        r"how are you ?",
        ["I'm doing great. How about you?"]
    ],
    [
        r"sorry (.*)",
        ["No problem", "It's okay"]
    ],
    [
        r"quit",
        ["Bye! Take care."]
    ]
]

# Create and start the chatbot
chatbot = Chat(pairs, reflections)
chatbot.converse()
