from __future__ import annotations

import logging
import os
from typing import Any, Dict, List, Tuple

import uvicorn
from fastapi import FastAPI, HTTPException
from pydantic import BaseModel, Field

try:
    import joblib
except Exception:  # pragma: no cover - entorno sin joblib
    joblib = None

MODEL_PATH = os.environ.get("PIPELINE_PATH", "pipeline.pkl")
VERSION = os.environ.get("MODEL_VERSION", "v1-local")
FEATURE_ORDER = ["monto", "plazo", "ingreso", "dti"]

logger = logging.getLogger("risk_api")
logging.basicConfig(level=os.environ.get("LOGLEVEL", "INFO"))


def load_model():
    if joblib is None:
        return None
    if not os.path.exists(MODEL_PATH):
        logger.warning("Modelo no encontrado en %s, usando placeholder", MODEL_PATH)
        return None
    try:
        return joblib.load(MODEL_PATH)
    except Exception as e:  # pragma: no cover - lectura de modelo puede fallar
        logger.error("No se pudo cargar el modelo: %s", e)
        return None


PIPELINE = load_model()


class SolicitudIn(BaseModel):
    features: Dict[str, Any] = Field(default_factory=dict)


def build_feature_vector(feats: Dict[str, Any]) -> Tuple[List[float], float]:
    """Normaliza y arma el vector X en el orden esperado; calcula dti si falta."""
    try:
        monto = float(feats.get("monto", 0.0))
        plazo = float(feats.get("plazo", 1) or 1)
        ingreso = float(feats.get("ingreso", 1) or 1)
        dti = feats.get("dti")
        if dti is None:
            dti = (monto / max(plazo, 1)) / max(ingreso, 1)
        dti = float(dti)
    except Exception as e:
        raise ValueError(f"Features inválidas: {e}")

    vector = [monto, plazo, ingreso, dti]
    return vector, dti


def top_features_linear(model, x: List[float]) -> List[Dict[str, float]]:
    """Calcula importancia aproximada usando coeficientes lineales."""
    try:
        coef = getattr(model, "coef_", None)
        if coef is None:
            return []
        coef = coef[0]
        pairs = []
        for name, weight, val in zip(FEATURE_ORDER, coef, x):
            impact = float(weight * val)
            pairs.append({"feature": name, "impacto": round(impact, 4)})
        pairs.sort(key=lambda p: abs(p["impacto"]), reverse=True)
        return pairs[:5]
    except Exception:
        return []


app = FastAPI(title="Riesgo Crediticio API (Local mejorado)")


@app.get("/health")
def health():
    return {
        "ok": True,
        "version": VERSION,
        "model": "loaded" if PIPELINE is not None else "placeholder",
        "features": FEATURE_ORDER,
    }


@app.post("/predict")
def predict(inp: SolicitudIn):
    try:
        x, dti = build_feature_vector(inp.features or {})
    except ValueError as e:
        raise HTTPException(status_code=422, detail=str(e))

    if PIPELINE is not None:
        try:
            prob = float(PIPELINE.predict_proba([x])[0][1])
            label = "Alto" if prob >= 0.5 else "Bajo"
            explanation = {"top_features": top_features_linear(PIPELINE, x)}
            return {
                "score": prob,
                "label": label,
                "version": VERSION,
                "explicacion": explanation,
                "fuente": "modelo",
            }
        except Exception as e:
            logger.error("Fallo al inferir con modelo: %s", e)

    # Placeholder más balanceado: depende casi linealmente del DTI
    placeholder_score = max(0.0, min(1.0, 0.1 + 0.8 * dti))
    label = "Alto" if placeholder_score >= 0.5 else "Bajo"
    return {
        "score": placeholder_score,
        "label": label,
        "version": "v0-placeholder",
        "explicacion": {
            "top_features": [
                {"feature": "dti", "impacto": round(0.8 * dti, 4)},
                {"feature": "plazo", "impacto": round(x[1] * 0.005, 4)},
            ]
        },
        "fuente": "placeholder",
    }


if __name__ == "__main__":
    uvicorn.run(app, host="0.0.0.0", port=int(os.environ.get("PORT", 8000)))
