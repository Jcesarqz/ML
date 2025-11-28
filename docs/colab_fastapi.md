# API de Riesgo en Colab (FastAPI)

Sigue estos pasos en Google Colab para exponer un API de predicción y conectarlo con Laravel.

## 1) Instalar dependencias
```python
!pip install fastapi uvicorn nest-asyncio pyngrok joblib scikit-learn shap
```

## 2) (Opcional) Cargar modelo entrenado
Si subiste `pipeline.pkl` al Colab:
```python
import joblib
try:
    PIPELINE = joblib.load('pipeline.pkl')
    VERSION = 'v1.0-colab'
except Exception as e:
    PIPELINE = None
    VERSION = 'v0.0-placeholder'
    print('Sin modelo. Se usará placeholder. Error:', e)
```

## 3) Servidor FastAPI
```python
from fastapi import FastAPI
from pydantic import BaseModel
import nest_asyncio, uvicorn

app = FastAPI(title='Riesgo Crediticio API')

class SolicitudIn(BaseModel):
    features: dict

@app.get('/health')
def health():
    return {'ok': True, 'version': VERSION}

@app.post('/predict')
def predict(inp: SolicitudIn):
    feats = inp.features or {}
    if 'monto' in feats and 'plazo' in feats and 'ingreso' in feats:
        try:
            dti = float(feats.get('dti', (float(feats['monto'])/max(1.0, float(feats['plazo'])))/max(1.0, float(feats['ingreso']))))
        except Exception:
            dti = 0.3
    else:
        dti = float(feats.get('dti', 0.3))

    if 'PIPELINE' in globals() and PIPELINE is not None:
        # Mapear features según tu pipeline real
        # X = ... construir a partir de feats
        # p = float(PIPELINE.predict_proba(X)[0,1])
        p = max(0.0, min(1.0, 0.2 + 0.6*dti))  # temporal
    else:
        p = max(0.0, min(1.0, 0.2 + 0.6*dti))

    label = 'Alto' if p >= 0.5 else 'Bajo'
    return {
        'score': p,
        'label': label,
        'version': VERSION,
        'explicacion': {
            'top_features': [
                {'feature':'dti','impacto': round(0.6*dti,3)},
                {'feature':'plazo','impacto': float(feats.get('plazo',0))*0.01}
            ]
        }
    }

nest_asyncio.apply()
uvicorn.run(app, host='0.0.0.0', port=8000)
```

## 4) Exponer la URL pública
Con ngrok:
```python
from pyngrok import ngrok
ngrok.set_auth_token('TU_NGROK_AUTHTOKEN')
public_url = ngrok.connect(8000)
public_url
```

Con Cloudflared (alternativa sin cuenta):
```python
!wget -q https://github.com/cloudflare/cloudflared/releases/latest/download/cloudflared-linux-amd64.deb
!dpkg -i cloudflared-linux-amd64.deb
!cloudflared tunnel --url http://localhost:8000 --no-autoupdate
```

## 5) Probar desde Colab
```python
import requests
url = str(public_url) + '/predict'
r = requests.post(url, json={'features': {'monto': 2500, 'plazo': 12, 'ingreso': 1800, 'dti': 0.35}})
r.json()
```

## 6) Conectar Laravel
Configura en `.env`:
```
RISK_API_URL=https://TU_URL_PUBLICA
RISK_PREDICT_ENDPOINT=/predict
RISK_API_TIMEOUT=5
```
El servicio `RiskScoringService` ya está preparado para llamar a la API y caer a placeholder si falla.

