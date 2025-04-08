# sistema_treinamento_ia.py
import os
import numpy as np
import joblib
import pandas as pd
from sklearn.ensemble import RandomForestClassifier
from sklearn.model_selection import StratifiedKFold, RandomizedSearchCV
from sklearn.metrics import make_scorer, f1_score, roc_auc_score
from sklearn.pipeline import Pipeline
from sklearn.preprocessing import StandardScaler
from imblearn.over_sampling import SMOTE
from extrator_contextual import extrair_caracteristicas  # Alterado para o novo extrator

class TreinadorIA:
    def __init__(self):
        self.melhor_modelo = None
        self.metricas_treinamento = {}
        self.parametros_rf = {
            'n_estimators': [200, 300, 400],
            'max_depth': [15, 30, None],
            'min_samples_split': [2, 5, 10],
            'min_samples_leaf': [1, 2, 4],
            'max_features': ['sqrt', 'log2', None],
            'class_weight': ['balanced', None]
        }

    def carregar_dataset(self, pasta_seguros: str, pasta_vulneraveis: str) -> tuple:
        def processar_pasta(pasta: str, rotulo: int) -> tuple:
            X, y = [], []
            total = 0
            for arquivo in os.listdir(pasta):
                if not arquivo.endswith(".php"):
                    continue
                
                caminho = os.path.join(pasta, arquivo)
                try:
                    with open(caminho, "r", encoding="utf-8", errors="ignore") as f:
                        codigo = f.read()
                        features = extrair_caracteristicas(codigo)
                        
                        if features is not None and len(features) == 96:  # Verifica o tamanho das features
                            X.append(features)
                            y.append(rotulo)
                            total += 1
                except Exception as e:
                    print(f"Erro no arquivo {arquivo}: {str(e)}")
            
            print(f"Processados {total} arquivos em {pasta}")
            return np.array(X), np.array(y)
        
        print("\nCarregando dados seguros...")
        X_seguro, y_seguro = processar_pasta(pasta_seguros, 0)
        
        print("\nCarregando dados vulneráveis...")
        X_vulneravel, y_vulneravel = processar_pasta(pasta_vulneraveis, 1)
        
        if len(X_seguro) == 0 or len(X_vulneravel) == 0:
            raise ValueError("Dados insuficientes. Verifique as pastas:")
        
        X = np.vstack((X_seguro, X_vulneravel))
        y = np.concatenate((y_seguro, y_vulneravel))
        
        return X, y

    def balancear_dados(self, X: np.ndarray, y: np.ndarray) -> tuple:
        print("\nBalanceando dados com SMOTE...")
        smote = SMOTE(random_state=42)
        return smote.fit_resample(X, y)

    def tunar_hiperparametros(self, X: np.ndarray, y: np.ndarray):
        print("\nOtimizando hiperparâmetros...")
        pipeline = Pipeline([
            ('scaler', StandardScaler()),
            ('classifier', RandomForestClassifier(random_state=42))
        ])
        
        kfold = StratifiedKFold(n_splits=5, shuffle=True, random_state=42)
        scorer = make_scorer(f1_score, average='weighted')
        
        busca = RandomizedSearchCV(
            estimator=pipeline,
            param_distributions={'classifier__' + key: val for key, val in self.parametros_rf.items()},
            n_iter=50,
            scoring=scorer,
            cv=kfold,
            n_jobs=-1,
            random_state=42,
            verbose=2
        )
        
        busca.fit(X, y)
        self.melhor_modelo = busca.best_estimator_
        self.metricas_treinamento = {
            'melhores_parametros': busca.best_params_,
            'melhor_f1_score': busca.best_score_,
            'roc_auc': roc_auc_score(y, busca.predict_proba(X)[:,1])
        }

    def validacao_cruzada(self, X: np.ndarray, y: np.ndarray):
        print("\nValidando modelo...")
        scores = []
        probas = []
        kfold = StratifiedKFold(n_splits=5, shuffle=True, random_state=42)
        
        for fold, (train_idx, test_idx) in enumerate(kfold.split(X, y), 1):
            X_train, X_test = X[train_idx], X[test_idx]
            y_train, y_test = y[train_idx], y[test_idx]
            
            self.melhor_modelo.fit(X_train, y_train)
            y_pred = self.melhor_modelo.predict(X_test)
            
            scores.append(f1_score(y_test, y_pred, average='weighted'))
            probas.append(roc_auc_score(y_test, self.melhor_modelo.predict_proba(X_test)[:,1]))
            
            print(f"Fold {fold}: F1 = {scores[-1]:.4f}, AUC = {probas[-1]:.4f}")
        
        self.metricas_treinamento.update({
            'f1_score_cv': (np.mean(scores), np.std(scores)),
            'roc_auc_cv': (np.mean(probas), np.std(probas))
        })

    def executar_treinamento(self, pasta_seguros: str, pasta_vulneraveis: str, saida_modelo: str = "modelos/ia_php_analisador_v2.pkl"):
        try:
            print("Iniciando processo de treinamento...")
            X, y = self.carregar_dataset(pasta_seguros, pasta_vulneraveis)
            X_balanced, y_balanced = self.balancear_dados(X, y)
            
            self.tunar_hiperparametros(X_balanced, y_balanced)
            self.validacao_cruzada(X_balanced, y_balanced)
            
            print("\nTreinando modelo final...")
            self.melhor_modelo.fit(X_balanced, y_balanced)
            
            dados_modelo = {
                'modelo': self.melhor_modelo,
                'metricas': self.metricas_treinamento,
                'versao': '2.0',
                'data_treinamento': pd.Timestamp.now().isoformat(),
                'dimensao_features': X_balanced.shape[1]
            }
            
            os.makedirs(os.path.dirname(saida_modelo), exist_ok=True)
            joblib.dump(dados_modelo, saida_modelo)
            
            print("\n=== Relatório Final ===")
            print(f"Acurácia F1 (Validação Cruzada): {self.metricas_treinamento['f1_score_cv'][0]:.4f} ± {self.metricas_treinamento['f1_score_cv'][1]:.4f}")
            print(f"ROC-AUC: {self.metricas_treinamento['roc_auc']:.4f}")
            print(f"Melhores Parâmetros: {self.metricas_treinamento['melhores_parametros']}")
            print(f"Modelo salvo em: {saida_modelo}")
            
        except Exception as e:
            print(f"\nErro no treinamento: {str(e)}")
            raise

if __name__ == "__main__":
    treinador = TreinadorIA()
    treinador.executar_treinamento(
        pasta_seguros="dados_treinamento/seguros",
        pasta_vulneraveis="dados_treinamento/vulneraveis",
        saida_modelo="modelos/ia_php_analisador_v2.pkl"
    )