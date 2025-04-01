import os
import numpy as np
import joblib
from sklearn.ensemble import RandomForestClassifier
from sklearn.model_selection import train_test_split
from sklearn.metrics import accuracy_score, classification_report
from utils import salvar_modelo, carregar_modelo, ler_arquivo_php
from extrator import extrair_caracteristicas

def processar_arquivos(pasta, label):
    """Processa os arquivos de uma pasta e extrai características."""
    X, y = [], []
    if not os.path.exists(pasta):
        print(f"Aviso: Pasta {pasta} não encontrada.")
        return X, y
    
    for arquivo in os.listdir(pasta):
        caminho = os.path.join(pasta, arquivo)
        if not os.path.isfile(caminho) or not caminho.endswith(".php"):
            continue
        try:
            with open(caminho, "r", encoding="utf-8") as f:
                codigo = f.read()
                X.append(extrair_caracteristicas(codigo))
                y.append(label)
        except Exception as e:
            print(f"Erro ao processar {arquivo}: {e}")
    return X, y

def carregar_dados(pasta_seguros, pasta_vulneraveis):
    """Carrega dados seguros e vulneráveis, retornando arrays numpy."""
    X_seguros, y_seguros = processar_arquivos(pasta_seguros, 0)
    X_vulneraveis, y_vulneraveis = processar_arquivos(pasta_vulneraveis, 1)
    
    X, y = X_seguros + X_vulneraveis, y_seguros + y_vulneraveis
    
    if not X:
        raise ValueError("Nenhum dado foi carregado. Verifique as pastas fornecidas.")
    
    return np.array(X), np.array(y)

def treinar_modelo(pasta_seguros, pasta_vulneraveis, salvar_em="modelos/random_forest.pkl"):
    """Treina o modelo Random Forest e o salva no caminho especificado."""
    try:
        X, y = carregar_dados(pasta_seguros, pasta_vulneraveis)
        X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42)
        
        modelo = RandomForestClassifier(
            n_estimators=300,  # Aumentando árvores para maior precisão
            max_depth=20,  # Maior profundidade para capturar padrões complexos
            min_samples_split=5,  # Evita overfitting
            n_jobs=-1,
            random_state=42
        )
        modelo.fit(X_train, y_train)
        
        y_pred = modelo.predict(X_test)
        print("Acurácia:", accuracy_score(y_test, y_pred))
        print("Relatório de Classificação:\n", classification_report(y_test, y_pred))
        
        salvar_modelo(modelo, salvar_em)
    except Exception as e:
        print(f"Erro durante o treinamento do modelo: {e}")

def prever_codigo(caminho_arquivo, modelo_caminho="modelos/random_forest.pkl"):
    """Prevê se um arquivo PHP é vulnerável ou seguro."""
    modelo = carregar_modelo(modelo_caminho)
    try:
        if not caminho_arquivo.endswith(".php"):
            return "Erro: O arquivo fornecido não é um código PHP."
        
        codigo = ler_arquivo_php(caminho_arquivo)
        if codigo is None:
            return "Erro ao ler o arquivo PHP."
        
        caracteristicas = extrair_caracteristicas(codigo).reshape(1, -1)
        predicao = modelo.predict(caracteristicas)
        return "Código Vulnerável" if predicao[0] == 1 else "Código Seguro"
    except Exception as e:
        return f"Erro ao analisar código: {e}"

