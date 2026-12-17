"""Gemini API integration for generating active recall questions and flashcards."""

import os


def get_api_key() -> str | None:
    """Read the Gemini API key from environment variables."""
    return os.getenv("GEMINI_API_KEY")


def generate_recall_items(text: str) -> list[dict]:
    """Generate active recall questions/flashcards from extracted study text.

    Args:
        text: Source study material extracted from a document.

    Returns:
        A list of generated question/answer items.
    """
    raise NotImplementedError("Gemini API generation will be implemented in a later phase.")
