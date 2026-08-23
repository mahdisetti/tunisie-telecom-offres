def answer_question(message: str) -> str:
    text = message.lower()
    if 'signature' in text: return 'Pour signer une demande, cochez la case de confirmation avant de soumettre le formulaire.'
    if 'partenaire' in text: return 'Les partenaires doivent être approuvés par un administrateur avant de publier des offres.'
    if 'demande' in text: return 'Vous pouvez suivre votre demande dans la rubrique Mes demandes.'
    return 'Bienvenue sur Tunisie Telecom Avantages. Comment puis-je vous aider ?'
