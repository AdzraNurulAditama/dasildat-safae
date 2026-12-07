"""Train education outcome classifiers from dataset/xAPI-Edu-Data.csv."""
import os
import joblib
import pandas as pd
from sklearn.compose import ColumnTransformer
from sklearn.pipeline import Pipeline
from sklearn.preprocessing import OneHotEncoder, StandardScaler
from sklearn.impute import SimpleImputer
from sklearn.model_selection import train_test_split
from sklearn.metrics import f1_score, classification_report
from sklearn.tree import DecisionTreeClassifier
from sklearn.neighbors import KNeighborsClassifier
from sklearn.svm import SVC

BASE = os.path.dirname(os.path.abspath(__file__))
DATA = os.path.join(BASE, 'dataset', 'xAPI-Edu-Data.csv')
FEATURES = ['gender','NationalITy','PlaceofBirth','StageID','GradeID','SectionID','Topic','Semester','Relation','raisedhands','VisITedResources','AnnouncementsView','Discussion','ParentAnsweringSurvey','ParentschoolSatisfaction','StudentAbsenceDays']
TARGET = 'Class'

def main():
    df = pd.read_csv(DATA)
    df.columns = [str(c).strip() for c in df.columns]
    missing = [c for c in FEATURES + [TARGET] if c not in df.columns]
    if missing: raise ValueError('Kolom wajib hilang: ' + ', '.join(missing))
    x, y = df[FEATURES].copy(), df[TARGET].astype(str).str.strip()
    numeric = ['raisedhands','VisITedResources','AnnouncementsView','Discussion']
    categorical = [c for c in FEATURES if c not in numeric]
    pre = ColumnTransformer([('num', Pipeline([('imputer',SimpleImputer(strategy='median')),('scale',StandardScaler())]), numeric),('cat',Pipeline([('imputer',SimpleImputer(strategy='most_frequent')),('onehot',OneHotEncoder(handle_unknown='ignore'))]),categorical)])
    xtr, xte, ytr, yte = train_test_split(x,y,test_size=.2,random_state=42,stratify=y)
    models = {'DT': DecisionTreeClassifier(max_depth=8,random_state=42), 'KNN': KNeighborsClassifier(n_neighbors=5), 'SVM': SVC(probability=True,random_state=42)}
    out = os.path.join(BASE,'models'); os.makedirs(out,exist_ok=True)
    for code, estimator in models.items():
        pipe = Pipeline([('prep',pre),('model',estimator)])
        pipe.fit(xtr,ytr)
        pred = pipe.predict(xte)
        joblib.dump(pipe,os.path.join(out,f'Education_pipeline_{code}.sav'))
        print(f'{code} macro_f1={f1_score(yte,pred,average="macro"):.4f}')
        print(classification_report(yte,pred,zero_division=0))
    print('Training selesai. Target:', sorted(y.unique()))

if __name__ == '__main__': main()
