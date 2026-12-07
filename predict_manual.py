import sys, json, os
import pandas as pd
import joblib
BASE=os.path.dirname(os.path.abspath(__file__))
FEATURES=['gender','NationalITy','PlaceofBirth','StageID','GradeID','SectionID','Topic','Semester','Relation','raisedhands','VisITedResources','AnnouncementsView','Discussion','ParentAnsweringSurvey','ParentschoolSatisfaction','StudentAbsenceDays']
try:
    model=joblib.load(os.path.join(BASE,'models',f'Education_pipeline_{sys.argv[1].upper()}.sav'))
    with open(sys.argv[2],encoding='utf-8') as f: row=json.load(f)
    x=pd.DataFrame([{k:row[k] for k in FEATURES}]); pred=str(model.predict(x)[0]); conf=float(max(model.predict_proba(x)[0]))*100
    print(json.dumps({'prediction':pred,'confidence':round(conf,2)}))
except Exception as e:
    print(json.dumps({'error':str(e)})); sys.exit(1)
