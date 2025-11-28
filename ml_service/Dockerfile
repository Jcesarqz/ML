FROM python:3.11-slim

WORKDIR /app
COPY ml_service /app/ml_service
COPY ml_service/requirements.txt /app/requirements.txt

RUN pip install --no-cache-dir -r /app/requirements.txt

ENV PIPELINE_PATH=/app/ml_service/pipeline.pkl
ENV MODEL_VERSION=v1-docker

EXPOSE 8000

CMD ["uvicorn", "ml_service.main:app", "--host", "0.0.0.0", "--port", "8000"]
