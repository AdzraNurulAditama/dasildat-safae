
"""Train education outcome classifiers from dataset/xAPI-Edu-Data.csv."""

import os
import joblib
import pandas as pd

from sklearn.compose import ColumnTransformer
from sklearn.pipeline import Pipeline
from sklearn.preprocessing import OneHotEncoder, StandardScaler
from sklearn.impute import SimpleImputer
from sklearn.model_selection import train_test_split
from sklearn.metrics import (
    f1_score,
    accuracy_score,
    classification_report,
    confusion_matrix
)

from sklearn.tree import DecisionTreeClassifier
from sklearn.neighbors import KNeighborsClassifier
from sklearn.svm import SVC


# ============================================================
# 1. KONFIGURASI
# ============================================================

BASE = os.path.dirname(os.path.abspath(__file__))

DATA = os.path.join(BASE, 'dataset', 'xAPI-Edu-Data.csv')
OUTPUT = os.path.join(BASE, 'models')

RANDOM_STATE = 42
TEST_SIZE = 0.2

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

TARGET = 'Class'

NUMERIC_FEATURES = [
    'raisedhands',
    'VisITedResources',
    'AnnouncementsView',
    'Discussion'
]

CATEGORICAL_FEATURES = [
    col for col in FEATURES
    if col not in NUMERIC_FEATURES
]


# ============================================================
# 2. MEMUAT DATASET
# ============================================================

def load_dataset():

    if not os.path.exists(DATA):
        raise FileNotFoundError(
            f"Dataset tidak ditemukan: {DATA}"
        )

    df = pd.read_csv(DATA)

    df.columns = [str(col).strip() for col in df.columns]

    missing = [
        col for col in FEATURES + [TARGET]
        if col not in df.columns
    ]

    if missing:
        raise ValueError(
            "Kolom wajib tidak ditemukan: " + ", ".join(missing)
        )

    df = df[FEATURES + [TARGET]].copy()

    df[TARGET] = df[TARGET].astype(str).str.strip()

    X = df[FEATURES]
    y = df[TARGET]

    print("=" * 55)
    print("LEARNLYTICS - MODEL TRAINING")
    print("=" * 55)

    print(f"Jumlah data       : {len(df)}")
    print(f"Jumlah fitur      : {len(FEATURES)}")
    print(f"Target klasifikasi: {sorted(y.unique())}")

    print("\nDistribusi kelas:")
    print(y.value_counts())

    return X, y


# ============================================================
# 3. PREPROCESSING
# ============================================================

def create_preprocessor():

    numeric_pipeline = Pipeline([
        ('imputer', SimpleImputer(strategy='median')),
        ('scaler', StandardScaler())
    ])

    categorical_pipeline = Pipeline([
        ('imputer', SimpleImputer(strategy='most_frequent')),
        ('onehot', OneHotEncoder(handle_unknown='ignore'))
    ])

    preprocessor = ColumnTransformer([
        ('num', numeric_pipeline, NUMERIC_FEATURES),
        ('cat', categorical_pipeline, CATEGORICAL_FEATURES)
    ])

    return preprocessor


# ============================================================
# 4. DEFINISI MODEL
# ============================================================

def create_models():

    return {
        'DT': DecisionTreeClassifier(
            max_depth=8,
            random_state=RANDOM_STATE
        ),

        'KNN': KNeighborsClassifier(
            n_neighbors=5
        ),

        'SVM': SVC(
            probability=True,
            random_state=RANDOM_STATE
        )
    }


# ============================================================
# 5. TRAINING DAN EVALUASI
# ============================================================

def train_models(X_train, X_test, y_train, y_test):

    os.makedirs(OUTPUT, exist_ok=True)

    models = create_models()

    results = []

    for code, estimator in models.items():

        print("\n" + "=" * 55)
        print(f"TRAINING MODEL: {code}")
        print("=" * 55)

        pipeline = Pipeline([
            ('prep', create_preprocessor()),
            ('model', estimator)
        ])

        pipeline.fit(X_train, y_train)

        predictions = pipeline.predict(X_test)

        accuracy = accuracy_score(y_test, predictions)

        macro_f1 = f1_score(
            y_test,
            predictions,
            average='macro',
            zero_division=0
        )

        # Simpan model
        model_path = os.path.join(
            OUTPUT,
            f'Education_pipeline_{code}.sav'
        )

        joblib.dump(pipeline, model_path)

        results.append({
            'Model': code,
            'Accuracy': accuracy,
            'Macro F1': macro_f1
        })

        print(f"Accuracy : {accuracy:.4f}")
        print(f"Macro F1 : {macro_f1:.4f}")

        print("\nClassification Report:")
        print(
            classification_report(
                y_test,
                predictions,
                zero_division=0
            )
        )

        print("Confusion Matrix:")
        print(confusion_matrix(y_test, predictions))

        print(f"\nModel tersimpan: {model_path}")

    return results


# ============================================================
# 6. MAIN PROGRAM
# ============================================================

def main():

    X, y = load_dataset()

    X_train, X_test, y_train, y_test = train_test_split(
        X,
        y,
        test_size=TEST_SIZE,
        random_state=RANDOM_STATE,
        stratify=y
    )

    print("\nPembagian dataset:")
    print(f"Data training: {len(X_train)}")
    print(f"Data testing : {len(X_test)}")

    results = train_models(
        X_train,
        X_test,
        y_train,
        y_test
    )

    print("\n" + "=" * 55)
    print("RINGKASAN HASIL TRAINING")
    print("=" * 55)

    result_df = pd.DataFrame(results)
    print(result_df.to_string(index=False))

    print("\nTraining selesai.")
    print("Seluruh model tersimpan di folder models.")


if __name__ == '__main__':
    main()
