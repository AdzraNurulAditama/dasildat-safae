
import os
import sys
import json
import pandas as pd
import joblib

BASE_DIR = os.path.dirname(os.path.abspath(__file__))
MODEL_DIR = os.path.join(BASE_DIR, "models")

MODEL_PATHS = {
    "DT": "Education_pipeline_DT.sav",
    "KNN": "Education_pipeline_KNN.sav",
    "SVM": "Education_pipeline_SVM.sav"
}


def load_dataset(file_path):
    ext = os.path.splitext(file_path)[1].lower()

    if ext == ".csv":
        try:
            return pd.read_csv(file_path, sep=';')
        except UnicodeDecodeError:
            return pd.read_csv(file_path, sep=';', encoding="latin1")

    if ext in [".xlsx", ".xls"]:
        return pd.read_excel(file_path)

    raise ValueError("Format dataset harus CSV, XLSX, atau XLS.")


def predict_batch(model_code, file_path):
    model_code = model_code.upper()

    if model_code not in MODEL_PATHS:
        raise ValueError("Model harus DT, KNN, atau SVM.")

    model_path = os.path.join(MODEL_DIR, MODEL_PATHS[model_code])

    if not os.path.exists(model_path):
        raise FileNotFoundError(f"Model tidak ditemukan: {model_path}")

    if not os.path.exists(file_path):
        raise FileNotFoundError("Dataset tidak ditemukan.")

    model = joblib.load(model_path)
    df = load_dataset(file_path)

    if df.empty:
        raise ValueError("Dataset kosong.")

    # Hilangkan kolom target jika tersedia
    X = df.drop(columns=["Class"], errors="ignore")

    predictions = model.predict(X)

    if hasattr(model, "predict_proba"):
        probabilities = model.predict_proba(X)
        confidences = probabilities.max(axis=1) * 100
    else:
        confidences = [None] * len(predictions)

    results = []

    for i, prediction in enumerate(predictions):
        confidence = confidences[i]

        results.append({
            "data": df.iloc[i].to_dict(),
            "prediction": str(prediction),
            "confidence": (
                round(float(confidence), 2)
                if confidence is not None else None
            )
        })

    return results


if __name__ == "__main__":
    try:
        if len(sys.argv) != 3:
            raise ValueError(
                "Penggunaan: python predict.py MODEL FILE_DATASET"
            )

        results = predict_batch(sys.argv[1], sys.argv[2])

        print(json.dumps(
            results,
            ensure_ascii=False,
            default=str
        ))

    except Exception as error:
        print(json.dumps({"error": str(error)}, ensure_ascii=False))
        sys.exit(1)
