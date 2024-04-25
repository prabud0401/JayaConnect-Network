# generic_helper.py

def extract_session_id(payload):
    for context in payload['queryResult']['outputContexts']:
        if 'ongoing-order' in context['name']:
            session_id = context['name'].split('/sessions/')[1].split('/contexts/')[0]
            return session_id
    return None

def get_str_from_food_dict(food_dict: dict):
    result = ", ".join([f"{int(value)} {key}" for key, value in food_dict.items()])
    return result