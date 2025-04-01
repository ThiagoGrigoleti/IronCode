# analisador_php.py
import os
import joblib
import numpy as np
from extrator import extrair_caracteristicas

class AnalisadorPHP:
    def __init__(self, modelo_path="modelos/ia_php_analisador_v1.pkl"):
        try:
            dados_modelo = joblib.load(modelo_path)
            self.modelo = dados_modelo['modelo']
            self.metricas = dados_modelo['metricas']
            self.metadata = {k: v for k, v in dados_modelo.items() if k != 'modelo'}
            self.carregado = True
        except Exception as e:
            self.erro = str(e)
            self.carregado = False

    def analisar(self, caminho_arquivo):
        if not self.carregado:
            return {"status": "erro", "mensagem": f"Falha ao carregar modelo: {self.erro}"}
        
        try:
            if not os.path.exists(caminho_arquivo):
                return {"status": "erro", "mensagem": "Arquivo não encontrado"}
            
            if not caminho_arquivo.lower().endswith('.php'):
                return {"status": "erro", "mensagem": "Formato de arquivo inválido"}
            
            with open(caminho_arquivo, "r", encoding="utf-8", errors="ignore") as f:
                codigo = f.read()
                features = extrair_caracteristicas(codigo)
                
                if features is None:
                    return {"status": "erro", "mensagem": "Falha na análise do código"}
                
                proba = self.modelo.predict_proba([features])[0]
                decisao = self.modelo.predict([features])[0]
                
                return {
                    "status": "sucesso",
                    "vulneravel": bool(decisao),
                    "confianca": float(np.max(proba)),
                    "probabilidades": {
                        "seguro": float(proba[0]),
                        "vulneravel": float(proba[1])
                    },
                    "metricas_modelo": self.metricas,
                    "metadata": self.metadata
                }
        
        except Exception as e:
            return {"status": "erro", "mensagem": f"Erro na análise: {str(e)}"}

if __name__ == "__main__":
    analisador = AnalisadorPHP()
    resultado = analisador.analisar("exemplo.php")
    print(resultado)