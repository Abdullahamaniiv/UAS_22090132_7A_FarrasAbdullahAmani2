from flask import Flask
from app.config.config import get_config_by_name

def create_app():
    app = Flask(__name__)
    config = get_config_by_name("development")
    app.config.from_object(config)
    return app
