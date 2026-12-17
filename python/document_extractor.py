"""Utilities for extracting plain text from uploaded study documents."""


def extract_text(file_path: str) -> str:
    """Extract readable text from a PDF, DOCX, or TXT file.

    Args:
        file_path: Path to the uploaded document inside uploads/.

    Returns:
        Extracted text content from the document.
    """
    raise NotImplementedError("Document extraction will be implemented in a later phase.")
