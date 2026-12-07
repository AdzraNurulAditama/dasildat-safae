import sys, os, json
import pandas as pd
import joblib

FEATURES = ['gender','NationalITy','PlaceofBirth','StageID','GradeID','SectionID','Topic','Semester','Relation','raisedhands','VisITedResources','AnnouncementsView','Discussion','ParentAnsweringSurvey','ParentschoolSatisfaction','StudentAbsenceDays']
BASE = os.path.dirname(os.path.abspath(__file__))

def main():
    model_code, ext, path = sys.argv[1:4]
    model_path = os.path.join(BASE, 'models', f'Education_pipeline_{model_code.upper()}.sav')
    model = joblib.load(model_path)
    df = pd.read_csv(path, sep=None, engine='python') if ext == 'csv' else pd.read_excel(path)
    df.columns = [str(c).strip() for c in df.columns]
    missing = [c for c in FEATURES if c not in df.columns]
    if missing: raise ValueError('Kolom fitur tidak ditemukan: ' + ', '.join(missing))
    predictions = model.predict(df[FEATURES])
    probabilities = model.predict_proba(df[FEATURES]) if hasattr(model, 'predict_proba') else None
    print(json.dumps([{**{k: (None if pd.isna(v) else v) for k,v in df.iloc[i][FEATURES].to_dict().items()}, 'prediction': str(p), 'confidence': round(float(max(probabilities[i]))*100, 2) if probabilities is not None else None} for i,p in enumerate(predictions)], default=str))

if __name__ == '__main__':
    try: main()
    except Exception as e:
        print('ERROR: ' + str(e)); sys.exit(1)
