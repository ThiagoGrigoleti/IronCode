import os
import joblib
import numpy as np
from sklearn.metrics import accuracy_score

def ler_arquivo_php(caminho_arquivo):
    """Lê o conteúdo de um arquivo PHP."""
    try:
        with open(caminho_arquivo, "r", encoding="utf-8") as f:
            return f.read()
    except Exception as e:
        print(f"Erro ao ler o arquivo {caminho_arquivo}: {e}")
        return None

def salvar_modelo(modelo, caminho):
    """Salva o modelo treinado em um arquivo."""
    try:
        os.makedirs(os.path.dirname(caminho), exist_ok=True)
        joblib.dump(modelo, caminho)
        print(f"Modelo salvo em {caminho}")
    except Exception as e:
        print(f"Erro ao salvar o modelo: {e}")

def carregar_modelo(caminho):
    """Carrega um modelo treinado a partir de um arquivo."""
    try:
        return joblib.load(caminho)
    except FileNotFoundError:
        print(f"Modelo não encontrado em {caminho}. Verifique o caminho.")
        return None
    except Exception as e:
        print(f"Erro ao carregar o modelo: {e}")
        return None

def calcular_acuracia(y_true, y_pred):
    """Calcula a acurácia de um modelo."""
    try:
        return accuracy_score(y_true, y_pred)
    except Exception as e:
        print(f"Erro ao calcular a acurácia: {e}")
        return None

def preprocessar_dados(dados):
    """Pré-processa dados antes de passar para o modelo (se necessário)."""
    try:
        dados_normalizados = (dados - np.mean(dados)) / np.std(dados)
        return dados_normalizados
    except Exception as e:
        print(f"Erro no pré-processamento dos dados: {e}")
        return dados

def criar_diretorio(caminho):
    """Cria o diretório se ele não existir."""
    try:
        os.makedirs(caminho, exist_ok=True)
        print(f"Diretório criado em {caminho}")
    except Exception as e:
        print(f"Erro ao criar diretório: {e}")
