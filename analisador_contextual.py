import os
import sys
import json
import joblib
import numpy as np
from datetime import datetime
from extrator_contextual import extrair_caracteristicas

class AnalisadorContextual:
    def __init__(self, modelo_path: str = "modelos/modelo_contextual_v2.pkl"):
        try:
            dados = joblib.load(modelo_path)
            self.modelo = dados['modelo']
            self.metricas = dados['metricas']
            self.versao = dados['versao']
            self.carregado = True
        except Exception as e:
            self.erro = str(e)
            self.carregado = False

    def analisar_arquivo(self, caminho: str) -> dict:
        if not self.carregado:
            return self._resultado_erro("Modelo não carregado")
        
        try:
            if not os.path.isfile(caminho) or not caminho.endswith('.php'):
                return self._resultado_erro("Arquivo PHP inválido")
            
            with open(caminho, 'r', encoding='utf-8', errors='ignore') as f:
                codigo = f.read()
                features = extrair_caracteristicas(codigo)
                
                if features is None or len(features) != 18:  # Atualize conforme suas features
                    return self._resultado_erro("Falha na extração de características")
                
                proba = self.modelo.predict_proba([features])[0]
                return {
                    'status': 'sucesso',
                    'vulneravel': bool(self.modelo.predict([features])[0]),
                    'confianca': float(np.max(proba)),
                    'probabilidades': {
                        'seguro': float(proba[0]),
                        'vulneravel': float(proba[1])
                    },
                    'metricas_modelo': self.metricas,
                    'versao': self.versao,
                    'timestamp': datetime.now().isoformat()
                }
        
        except Exception as e:
            return self._resultado_erro(str(e))

    def _resultado_erro(self, mensagem: str) -> dict:
        return {
            'status': 'erro',
            'mensagem': mensagem,
            'timestamp': datetime.now().isoformat()
        }

if __name__ == "__main__":
    analisador = AnalisadorContextual()
    
    if len(sys.argv) > 1:
        caminho = sys.argv[1]
    else:
        caminho = input("Digite o caminho do arquivo PHP: ")
    
    resultado = analisador.analisar_arquivo(caminho)
    print(json.dumps(resultado, indent=2, ensure_ascii=False))
