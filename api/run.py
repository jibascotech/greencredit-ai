"""
GreenCredit AI - FastAPI Server Runner
Usage: python api/run.py
"""

import uvicorn
from app.config import settings

if __name__ == "__main__":
    print(f"Starting {settings.PROJECT_NAME} v{settings.VERSION}...")
    print(f"Listening on http://{settings.HOST}:{settings.PORT}")
    print(f"Interactive API Docs available at http://{settings.HOST}:{settings.PORT}/docs")
    uvicorn.run(
        "app.main:app",
        host=settings.HOST,
        port=settings.PORT,
        reload=True,
    )
