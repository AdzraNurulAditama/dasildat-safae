
import os
import sys
import json
import pandas as pd
import joblib

BASE_DIR = os.path.dirname(os.path.abspath(__file__))
MODEL_DIR = os.path.join(BASE_DIR, "models")

FEATURES = [
    "gender",
    "NationalITy",
    "PlaceofBirth",
    "StageID",
    "GradeID",
    "SectionID",
    "Topic",
    "Semester",
    "Relation",
    "raisedhands",
    "VisITedResources",
    "AnnouncementsView",
    "Discussion",
    "ParentAnsweringSurvey",
    "ParentschoolSatisfaction",
    "StudentAbsenceDays"
]


def load_dataset(file_path):
    extension = os.path.splitext(file_path)[1].lower()

    if extension == ".csv":
        try:
            return pd.read_csv(file_path)
        except UnicodeDecodeError:
            return pd.read_csv(file_path, encoding="latin1")

    elif extension in [".xlsx", ".xls"]:
        return pd.read_excel(file_path)

    else:
        raise ValueError(
            "Format file tidak didukung. Gunakan CSV, XLSX, atau XLS."
        )


def predict_batch(model_code, file_path):
    model_code = model_code.upper()

    if model_code not in ["DT", "KNN", "SVM"]:
        raise ValueError("Model harus DT, KNN, atau SVM.")

    model_path = os.path.join(
        MODEL_DIR,
        f"Education_pipeline_{model_code}.sav"
    )

    if not os.path.exists(model_path):
        raise FileNotFoundError(
            f"Model {model_code} tidak ditemukan. "
            "Jalankan retrain.py terlebih dahulu."
        )

    if not os.path.exists(file_path):
        raise FileNotFoundError("File dataset tidak ditemukan.")

    model = joblib.load(model_path)
    df = load_dataset(file_path)

    missing_columns = [
        column for column in FEATURES
        if column not in df.columns
    ]

    if missing_columns:
        raise ValueError(
            "Kolom berikut belum tersedia: "
            + ", ".join(missing_columns)
        )

    if df.empty:
        raise ValueError("Dataset tidak memiliki data.")

    X = df[FEATURES].copy()

    if X.isnull().any().any():
        raise ValueError(
            "Dataset memiliki nilai kosong. "
            "Periksa kembali data sebelum prediksi."
        )

    predictions = model.predict(X)

    if hasattr(model, "predict_proba"):
        probabilities = model.predict_proba(X)
        confidences = probabilities.max(axis=1) * 100
    else:
        confidences = [None] * len(predictions)

    results = []

    for index, prediction in enumerate(predictions):
        row = X.iloc[index].to_dict()

        confidence = confidences[index]

        results.append({
            "data": row,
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

        model_code = sys.argv[1]
        file_path = sys.argv[2]

        results = predict_batch(model_code, file_path)

        print(json.dumps(results, ensure_ascii=False))

    except Exception as error:
        print(json.dumps({
            "error": str(error)
        }, ensure_ascii=False))
        sys.exit(1)
