def recommend(offers: list, preferences: dict) -> list:
    category = str(preferences.get('category', '')).lower()
    city = str(preferences.get('city', '')).lower()
    def score(offer):
        return int(category and category in str(offer.get('category', '')).lower()) + int(city and city in str(offer.get('city', '')).lower())
    return sorted(offers, key=score, reverse=True)[:6]
