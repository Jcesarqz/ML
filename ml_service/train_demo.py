"""
Entrena un modelo sencillo de riesgo y guarda pipeline.pkl.
Uso:
    python ml_service/train_demo.py
"""

import os

import joblib
import numpy as np
from sklearn.linear_model import LogisticRegression
from sklearn.model_selection import train_test_split
from sklearn.metrics import roc_auc_score

MODEL_PATH = os.environ.get("PIPELINE_PATH", "pipeline.pkl")
FEATURE_ORDER = ["monto", "plazo", "ingreso", "dti"]

def synthetic_dataset(n: int = 5000, seed: int = 42):
    rng = np.random.default_rng(seed)
    ingreso = rng.uniform(800, 4000, n)
    monto = rng.uniform(300, 8000, n)
    plazo = rng.integers(3, 24, n)
    dti = (monto / np.maximum(plazo, 1)) / np.maximum(ingreso, 1)

    # Reglas sintéticas para riesgo
    y = (
        (dti > 0.4)
        | (monto > 6500)
        | (ingreso < 1200)
        | ((plazo > 18) & (dti > 0.25))
    ).astype(int)

    X = np.column_stack([monto, plazo, ingreso, dti])
    return X, y


def main():
    X, y = synthetic_dataset()
    X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.25, random_state=1, stratify=y)

    model = LogisticRegression(max_iter=1000)
    model.fit(X_train, y_train)
    proba = model.predict_proba(X_test)[:, 1]
    auc = roc_auc_score(y_test, proba)
    print(f"AUC demo: {auc:.3f}")

    joblib.dump(model, MODEL_PATH)
    print(f"Modelo guardado en {MODEL_PATH}")
    print(f"Orden de features: {FEATURE_ORDER}")


if __name__ == "__main__":
    main()
