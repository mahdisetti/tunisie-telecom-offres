from flask import Blueprint, jsonify, request
from services.recommendation_service import recommend
recommendations = Blueprint('recommendations', __name__)
@recommendations.post('/recommendations')
def list_recommendations():
    payload = request.get_json(silent=True) or {}
    return jsonify(offers=recommend(payload.get('offers', []), payload.get('preferences', {})))
