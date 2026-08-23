from flask import Flask, jsonify
from routes.chatbot import chatbot
from routes.recommendations import recommendations
app = Flask(__name__)
app.register_blueprint(chatbot, url_prefix='/api')
app.register_blueprint(recommendations, url_prefix='/api')
@app.get('/health')
def health(): return jsonify(status='ok', service='tunisie-telecom-ai')
if __name__ == '__main__': app.run(host='127.0.0.1', port=5000, debug=False)
