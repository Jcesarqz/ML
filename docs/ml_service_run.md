# Servicio ML local (FastAPI + Uvicorn)

## Requisitos
- Python 3.10+
- Dependencias: `pip install -r ml_service/requirements.txt`

## Arranque manual
```bash
python -m uvicorn ml_service.main:app --host 0.0.0.0 --port 8000 --reload
```
Opciones:
- `PIPELINE_PATH`: ruta al `pipeline.pkl` entrenado (por defecto `ml_service/pipeline.pkl`).
- `MODEL_VERSION`: etiqueta de version que se expone en `/health`.

## Entrenar modelo demo
```bash
python ml_service/train_demo.py
```
Genera `pipeline.pkl` sencillo (regresion logistica) con features `monto, plazo, ingreso, dti`.

## systemd (Linux)
Archivo de unidad de ejemplo (`/etc/systemd/system/risk-ml.service`):
```
[Unit]
Description=Risk ML API
After=network.target

[Service]
User=www-data
Group=www-data
WorkingDirectory=/ruta/a/ML
Environment="PIPELINE_PATH=/ruta/a/ML/ml_service/pipeline.pkl"
Environment="MODEL_VERSION=v1-local"
ExecStart=/usr/bin/python -m uvicorn ml_service.main:app --host 0.0.0.0 --port 8000
Restart=always

[Install]
WantedBy=multi-user.target
```
Activar:
```bash
sudo systemctl daemon-reload
sudo systemctl enable risk-ml
sudo systemctl start risk-ml
```

## pm2 (node)
```bash
pm2 start "python -m uvicorn ml_service.main:app --host 0.0.0.0 --port 8000" --name risk-ml --cwd /ruta/a/ML --interpreter python
pm2 save
pm2 startup
```

## Integracion Laravel
- `.env`: `RISK_API_URL=http://localhost:8000`, `RISK_PREDICT_ENDPOINT=/predict`.
- `php artisan config:clear` para refrescar.
- El backend ahora registra si la respuesta es `placeholder`; la UI lista de solicitudes muestra la fuente.
