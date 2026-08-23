from flask import Blueprint, jsonify, request
from services.chatbot_service import answer_question
chatbot = Blueprint('chatbot', __name__)
@chatbot.post('/chat')
def chat():
    payload = request.get_json(silent=True) or {}
    return jsonify(answer=answer_question(str(payload.get('message', ''))))
