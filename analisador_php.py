import os
import sys
import json
import joblib
import datetime
import numpy as np
from typing import Dict, Any
from extrator import extrair_caracteristicas

class AnalisadorPHP:
    def __init__(self, modelo_path: str = "modelos/ia_php_analisador_v1.pkl"):
        self.modelo = None
        self.metricas = {}
        self.metadata = {}
        self.carregado = False
        self.erro = ""
        self._carregar_modelo(modelo_path)

    def _carregar_modelo(self, modelo_path: str):
        try:
            if not os.path.exists(modelo_path):
                raise FileNotFoundError(f"Arquivo do modelo não encontrado: {modelo_path}")
                
            dados_modelo = joblib.load(modelo_path)
            self.modelo = dados_modelo['modelo']
            self.metricas = dados_modelo.get('metricas', {})
            self.metadata = {k: v for k, v in dados_modelo.items() if k != 'modelo'}
            self.carregado = True
            
        except Exception as e:
            self.erro = f"Falha ao carregar modelo: {str(e)}"
            self.carregado = False

    def _validar_arquivo(self, caminho: str) -> str:
        if not os.path.exists(caminho):
            return "Arquivo não encontrado"
        if not os.path.isfile(caminho):
            return "Caminho não é um arquivo"
        if os.path.getsize(caminho) > 10_000_000:
            return "Arquivo muito grande (>10MB)"
        if not caminho.lower().endswith('.php'):
            return "Formato de arquivo inválido"
        return ""

    def analisar(self, caminho_arquivo: str) -> Dict[str, Any]:
        if not self.carregado:
            return self._resultado_erro(self.erro)
            
        validacao = self._validar_arquivo(caminho_arquivo)
        if validacao:
            return self._resultado_erro(validacao)

        try:
            with open(caminho_arquivo, "r", encoding="utf-8", errors="ignore") as f:
                codigo = f.read()
                
                features = extrair_caracteristicas(codigo)
                if features is None or features.shape != (13,):
                    return self._resultado_erro("Falha na extração de características")
                
                return self._processar_resultado(features)
                
        except Exception as e:
            return self._resultado_erro(f"Erro na análise: {str(e)}")

    def _processar_resultado(self, features: np.ndarray) -> Dict[str, Any]:
        try:
            proba = self.modelo.predict_proba(features.reshape(1, -1))[0]
            decisao = self.modelo.predict(features.reshape(1, -1))[0]
            
            return {
                "status": "sucesso",
                "vulneravel": bool(decisao),
                "confianca": round(float(np.max(proba)), 4),
                "probabilidades": {
                    "seguro": round(float(proba[0]), 4),
                    "vulneravel": round(float(proba[1]), 4)
                },
                "metricas_modelo": self.metricas,
                "metadata": self.metadata
            }
        except Exception as e:
            return self._resultado_erro(f"Erro no modelo: {str(e)}")

    def _resultado_erro(self, mensagem: str) -> Dict[str, Any]:
        return {
            "status": "erro",
            "mensagem": mensagem,
            "timestamp": datetime.datetime.now().isoformat()
        }

if __name__ == "__main__":
    analisador = AnalisadorPHP()
    
    if len(sys.argv) > 1:
        arquivo_teste = os.path.expanduser(sys.argv[1])
    else:
        arquivo_teste = input("Caminho do arquivo PHP para análise: ")
        arquivo_teste = os.path.expanduser(arquivo_teste)  
    
    resultado = analisador.analisar(arquivo_teste)
    
    print("\n=== Resultado da Análise ===")
    print(json.dumps(resultado, indent=2, ensure_ascii=False))  