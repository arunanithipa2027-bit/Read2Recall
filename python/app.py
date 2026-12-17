"""Entry point for the Read2Recall Python AI and document processing service."""

import os


def create_app():
    """Initialize and configure the Python service."""
    # TODO: Set up Flask/FastAPI server and register routes for:
    # - Document text extraction
    # - Gemini AI active recall question generation
    port = int(os.getenv("FLASK_PORT", 5000))
    return {"service": "Read2Recall Python Service", "port": port}


if __name__ == "__main__":
    app_info = create_app()
    print(f"Starting {app_info['service']} on port {app_info['port']}...")
