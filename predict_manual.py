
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

NUMERIC_FEATURES = [
    'raisedhands',
    'VisITedResources',
    'AnnouncementsView',
    'Discussion'
]


def main():
    if len(sys.argv) != 3:
        raise ValueError(
            "Format: python predict_manual.py MODEL FILE_JSON"
        )

    model_code = sys.argv[1].upper()
    json_path = sys.argv[2]

    if model_code not in ['DT', 'KNN', 'SVM']:
        raise ValueError("Model harus DT, KNN, atau SVM.")

    model_path = os.path.join(
        BASE,
        'models',
        f'Education_pipeline_{model_code}.sav'
    )

    if not os.path.exists(model_path):
        raise FileNotFoundError(
            f"Model tidak ditemukan: {model_path}"
        )

    if not os.path.exists(json_path):
        raise FileNotFoundError(
            f"File input tidak ditemukan: {json_path}"
        )

    model = joblib.load(model_path)

    with open(json_path, encoding='utf-8') as f:
        row = json.load(f)

    missing = [col for col in FEATURES if col not in row]

    if missing:
        raise ValueError(
            "Fitur belum lengkap: " + ", ".join(missing)
        )

    data = {col: row[col] for col in FEATURES}

    for col in NUMERIC_FEATURES:
        data[col] = pd.to_numeric(data[col], errors='raise')

    x = pd.DataFrame([data], columns=FEATURES)

    prediction = str(model.predict(x)[0])

    confidence = None

    if hasattr(model, 'predict_proba'):
        probabilities = model.predict_proba(x)[0]
        confidence = round(float(max(probabilities)) * 100, 2)

    print(json.dumps({
        'prediction': prediction,
        'confidence': confidence
    }))


if __name__ == '__main__':
    try:
        main()
    except Exception as e:
        print(json.dumps({'error': str(e)}))
        sys.exit(1)
