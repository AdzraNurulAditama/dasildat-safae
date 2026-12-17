
import sys
import json
import os
import pandas as pd
import joblib

BASE = os.path.dirname(os.path.abspath(__file__))

FEATURES = [
    'gender',
    'NationalITy',
    'PlaceofBirth',
    'StageID',
    'GradeID',
    'SectionID',
    'Topic',
    'Semester',
    'Relation',
    'raisedhands',
    'VisITedResources',
    'AnnouncementsView',
    'Discussion',
    'ParentAnsweringSurvey',
    'ParentschoolSatisfaction',
    'StudentAbsenceDays'
]


def main():
    if len(sys.argv) != 3:
        raise ValueError(
            "Format: python predict_manual.py MODEL FILE_JSON"
        )

    model_code = sys.argv[1].upper()
    json_path = sys.argv[2]

    # 1. Validasi pilihan model
    if model_code not in ['DT', 'KNN', 'NN']:
        raise ValueError("Model harus DT, KNN, atau NN.")

    # 2. Memuat bundle model dan preprocessing
    bundle_path = os.path.join(
        BASE,
        'models',
        'education_models_bundle.joblib'
    )

    if not os.path.exists(bundle_path):
        raise FileNotFoundError(
            f"Bundle model tidak ditemukan: {bundle_path}"
        )

    if not os.path.exists(json_path):
        raise FileNotFoundError(
            f"File input tidak ditemukan: {json_path}"
        )

    bundle = joblib.load(bundle_path)

    models = bundle['models']
    frequency_maps = bundle['frequency_maps']
    scaler = bundle['scaler']
    categorical_cols = bundle['categorical_cols']
    continuous_cols = bundle['continuous_cols']
    feature_columns = bundle['feature_columns']
    selected_features = bundle['selected_features']

    if model_code not in models:
        raise ValueError(
            f"Model {model_code} tidak tersedia dalam bundle."
        )

    model = models[model_code]

    # 3. Membaca data input dari PHP
    with open(json_path, encoding='utf-8') as f:
        row = json.load(f)

    missing = [
        col for col in FEATURES
        if col not in row
    ]

    if missing:
        raise ValueError(
            "Fitur belum lengkap: " + ", ".join(missing)
        )

    data = {
        col: row[col]
        for col in feature_columns
    }

    x = pd.DataFrame([data], columns=feature_columns)

    # 4. Mengubah fitur kategorikal menggunakan Frequency Encoding
    for col in categorical_cols:
        if col in x.columns:
            x[col] = (
                x[col]
                .map(frequency_maps[col])
                .fillna(0)
            )

    # 5. Mengubah fitur numerik menjadi tipe angka
    for col in continuous_cols:
        x[col] = pd.to_numeric(
            x[col],
            errors='raise'
        )

    # 6. Melakukan StandardScaler
    x[continuous_cols] = scaler.transform(
        x[continuous_cols]
    )

    # 7. Mengambil lima fitur hasil seleksi JMI
    x_selected = x[selected_features]

    # 8. Melakukan prediksi
    prediction = str(
        model.predict(x_selected)[0]
    )

    # 9. Menghitung confidence
    confidence = None

    if hasattr(model, 'predict_proba'):
        probabilities = model.predict_proba(
            x_selected
        )[0]

        confidence = round(
            float(max(probabilities)) * 100,
            2
        )

    # 10. Mengirim hasil prediksi ke PHP
    print(json.dumps({
        'prediction': prediction,
        'confidence': confidence
    }))


if __name__ == '__main__':
    try:
        main()

    except Exception as e:
        print(json.dumps({
            'error': str(e)
        }))
        sys.exit(1)
