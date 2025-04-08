# sistema_treinamento_ia.py
import os
import json
import imblearn
import sys
from imblearn.over_sampling import SMOTE
import numpy as np
import joblib
import pandas as pd
from sklearn.ensemble import RandomForestClassifier
from sklearn.model_selection import StratifiedKFold, RandomizedSearchCV
from sklearn.metrics import make_scorer, f1_score, roc_auc_score
from sklearn.pipeline import Pipeline
from sklearn.preprocessing import RobustScaler
from imblearn.over_sampling import ADASYN
from extrator import extrair_caracteristicas

class TreinadorIA:
    def __init__(self):
        self.melhor_modelo = None
        self.metricas_treinamento = {}
        self.parametros_rf = {
            'n_estimators': [100, 200, 300],
            'max_depth': [None, 15, 30],
            'min_samples_split': [2, 5],
            'min_samples_leaf': [1, 2],
            'max_features': ['sqrt', 'log2']
        }

    def carregar_dataset(self, pasta_seguros, pasta_vulneraveis):
        def processar_pasta(pasta, rotulo):
            X, y = [], []
            for arquivo in os.listdir(pasta):
                caminho = os.path.join(pasta, arquivo)
                if caminho.endswith(".php"):
                    try:
                        with open(caminho, "r", encoding="utf-8", errors="ignore") as f:
                            codigo = f.read()
                            features = extrair_caracteristicas(codigo)
                            if features is not None:
                                X.append(features)
                                y.append(rotulo)
                    except Exception as e:
                        print(f"Erro no arquivo {arquivo}: {str(e)}")
            return np.array(X), np.array(y)
        
        X_seguro, y_seguro = processar_pasta(pasta_seguros, 0)
        X_vulneravel, y_vulneravel = processar_pasta(pasta_vulneraveis, 1)
        
        X = np.vstack((X_seguro, X_vulneravel))
        y = np.concatenate((y_seguro, y_vulneravel))
        
        if X.size == 0:
            raise ValueError("Nenhum dado válido encontrado nas pastas fornecidas")
        
        return X, y

    def balancear_dados(self, X, y):
        adasyn = ADASYN(random_state=42)
        return adasyn.fit_resample(X, y)

    def tunar_hiperparametros(self, X, y):
        pipeline = Pipeline([
            ('scaler', RobustScaler()),
            ('classifier', RandomForestClassifier(class_weight='balanced', random_state=42))
        ])
        
        kfold = StratifiedKFold(n_splits=5, shuffle=True, random_state=42)
        scorer = make_scorer(f1_score, average='weighted')
        
        busca = RandomizedSearchCV(
            estimator=pipeline,
            param_distributions={'classifier__' + key: val for key, val in self.parametros_rf.items()},
            n_iter=20,
            scoring=scorer,
            cv=kfold,
            n_jobs=-1,
            random_state=42
        )
        
        busca.fit(X, y)
        self.melhor_modelo = busca.best_estimator_
        self.metricas_treinamento = {
            'melhores_parametros': busca.best_params_,
            'melhor_f1_score': busca.best_score_,
            'roc_auc': roc_auc_score(y, busca.predict_proba(X)[:,1])
        }

    def validacao_cruzada(self, X, y):
        scores = []
        probas = []
        kfold = StratifiedKFold(n_splits=5, shuffle=True, random_state=42)
        
        for train_idx, test_idx in kfold.split(X, y):
            X_train, X_test = X[train_idx], X[test_idx]
            y_train, y_test = y[train_idx], y[test_idx]
            
            self.melhor_modelo.fit(X_train, y_train)
            y_pred = self.melhor_modelo.predict(X_test)
            
            scores.append(f1_score(y_test, y_pred, average='weighted'))
            probas.append(roc_auc_score(y_test, self.melhor_modelo.predict_proba(X_test)[:,1]))
        
        self.metricas_treinamento.update({
            'f1_score_cv': (np.mean(scores), np.std(scores)),
            'roc_auc_cv': (np.mean(probas), np.std(probas))
        })

    def executar_treinamento(self, pasta_seguros, pasta_vulneraveis, saida_modelo="modelo_ia_treinado.pkl"):
        try:
            X, y = self.carregar_dataset(pasta_seguros, pasta_vulneraveis)
            X_balanced, y_balanced = self.balancear_dados(X, y)
            
            self.tunar_hiperparametros(X_balanced, y_balanced)
            self.validacao_cruzada(X_balanced, y_balanced)
            
            self.melhor_modelo.fit(X_balanced, y_balanced)
            
            dados_modelo = {
                'modelo': self.melhor_modelo,
                'metricas': self.metricas_treinamento,
                'versao': '1.0.0',
                'data_treinamento': pd.Timestamp.now().isoformat()
            }
            
            os.makedirs(os.path.dirname(saida_modelo), exist_ok=True)
            joblib.dump(dados_modelo, saida_modelo)
            
            print("\n=== Relatório de Treinamento ===")
            print(f"F1-Score (Validação Cruzada): {self.metricas_treinamento['f1_score_cv'][0]:.4f} ± {self.metricas_treinamento['f1_score_cv'][1]:.4f}")
            print(f"ROC-AUC: {self.metricas_treinamento['roc_auc']:.4f}")
            print(f"Melhores Parâmetros: {self.metricas_treinamento['melhores_parametros']}")
            print(f"Modelo salvo em: {saida_modelo}")
            
        except Exception as e:
            print(f"Erro crítico durante o treinamento: {str(e)}")
            raise

if __name__ == "__main__":
    treinador = TreinadorIA()
    treinador.executar_treinamento(
        pasta_seguros="dados_treinamento/seguros",
        pasta_vulneraveis="dados_treinamento/vulneraveis",
        saida_modelo="modelos/ia_php_analisador_v1.pkl"
    )